<?php
/**
 * framework/Media/MediaEditor.php — class MediaEditor
 *
 * Turns, crops, shrinks and converts images, with effects; the original stays.
 * For modules: optional.
 *
 * @package    WBCE\Media
 * @author     Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright  2026 Christian M. Stefan
 * @copyright  2026 WBCE CMS Project
 * @since      WBCE 1.7.0
 * @license    GNU/GPL v2 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

defined('WB_PATH') or die('No direct access');

/**
 * Light image editing for the media library: turn, mirror, crop, resize, a few
 * effects, and convert to another format.
 *
 * saveCopy() leaves the original alone. All steps together make one copy in the
 * same folder, named after its size: foto.jpg becomes foto-800x600.jpg.
 *
 *   $editor->saveCopy('bilder/foto.jpg', [4000, 3000], [
 *       ['turn', 90],                     // clockwise: 90, 180, 270
 *       ['flip', 'x'],                    // x = left and right, y = top and bottom
 *       ['crop', 0, 500, 3000, 2250],     // left, top, width, height
 *       ['size', 800],                    // new width, the height follows; or ['size', 800, 450]
 *       ['brighten', 20],                 // or darken: 1 to 100 percent
 *       ['contrast', 25],                 // -100 to 100, more than 0 = stronger
 *       ['blur', 5],                      // passes: 1 to 20
 *       ['sharpen', 50],                  // 1 to 90 percent
 *       ['sepia'],                        // or desaturate (black and white), sketch
 *   ]);
 *   $editor->saveCopy('bilder/foto.png', [4000, 3000], [], 'webp');   // foto.webp
 *
 * replace() takes the same steps and puts the result in the place of the image;
 * the old one goes into the trash.
 *
 * saveOver() is for images that have to keep their name: it does the steps with
 * foto__original.jpg and saves the result as foto.jpg.
 *
 * Every step counts in pixels of what the steps before it have left. The first
 * size is that of the image as the browser shows it (MediaLibrary::dimensions()).
 *
 * Not for SVG and animated images. A copy has no EXIF data, so no GPS position
 * either; the turn a camera noted there is applied.
 */
final class MediaEditor
{
    /** Quality of the copy for the formats that have one. */
    private const QUALITY = [
        // the default speed takes minutes for a large photo
        'image/avif' => ['quality' => 75, 'speed' => 8],
        'image/jpeg' => ['quality' => 88],
        'image/webp' => ['quality' => 88],
    ];

    /** What an image can be converted to: ending => type. */
    private const FORMATS = ['webp' => 'image/webp', 'avif' => 'image/avif', 'png' => 'image/png', 'jpg' => 'image/jpeg'];

    /** An editor needs a few steps, not thousands. */
    private const MAX_STEPS = 100;

    /** Passes of the blur: at most in one step, and in all steps together. */
    private const BLUR = [20, 60];

    /**
     * Larger images are blurred at this size and enlarged again. A pass reaches one
     * pixel far: on a large photo nobody would see it, and it would take seconds.
     * The same in media-edit.js, so the preview shows what is saved.
     */
    private const BLUR_SIDE = 1200;

    /** Enlarging only blurs: up to this times the image's longest side, and up to this many pixels. */
    private const ENLARGE = 2;
    private const PIXELS  = 24000000;

    /** Memory per pixel while turning: the image, its turned copy, reserve. */
    private const BYTES = 10;

    /** If more is needed than the server's memory_limit, ask for up to this. */
    private const MEMORY = 536870912;

    public function __construct(private MediaLibrary $library)
    {
    }

    /**
     * The formats this server can convert to. Tries them out: some servers have
     * the function for AVIF, but nothing comes out of it.
     *
     * @return list<string> of webp, avif, png, jpg
     */
    public static function formats(): array
    {
        $can = [];
        foreach (self::FORMATS as $format => $type) {
            $write = 'image' . substr($type, 6);
            if (!function_exists($write)) {
                continue;
            }
            ob_start();
            $ok = @$write(imagecreatetruecolor(8, 8));
            if (ob_get_clean() !== '' && $ok) {
                $can[] = $format;
            }
        }
        return $can;
    }

    /** Whether this file (an entry of MediaLibrary) can be edited by this user. */
    public function canEdit(array $entry): bool
    {
        $folder = str_contains($entry['path'], '/') ? dirname($entry['path']) : '';
        return $entry['kind'] === 'image'
            && MediaThumbs::canRead($entry['ext'])
            && $this->library->may('upload', $folder)
            && !self::isAnimated((string) $this->library->absolute($entry['path']), $entry['ext']);
    }

    /**
     * Do the steps with a copy of the image and return the path of the copy.
     *
     * @param array{0: int, 1: int} $size  width and height the steps were made for;
     *                                     another image by now: refused
     * @param list<array>           $steps see above; may be empty when converting
     * @param string|null           $format webp, avif, png or jpg; null keeps the format.
     *                                     As JPG transparent parts become white.
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function saveCopy(string $path, array $size, array $steps, ?string $format = null): string
    {
        return $this->render($path, $size, $steps, $format, function (array $entry, int $w, int $h, string $ext, string $part) use ($size, $steps): string {
            // foto-800x600.jpg shrunk again is foto-400x300.jpg
            $stem = (string) preg_replace('/(?<=.)-' . $size[0] . 'x' . $size[1] . '$/', '', $entry['stem']);
            $name = ($steps ? $stem . '-' . $w . 'x' . $h : $entry['stem']) . '.' . $ext;
            return $this->library->addFile(self::folderOf($entry), $name, $part);
        });
    }

    /**
     * Do the steps with the image and put the result in its place. Name and
     * format stay, so nothing that uses it has to change.
     *
     * @param array{0: int, 1: int} $size as with saveCopy()
     * @param MediaTrash $trash where the image goes as it was
     * @return string its key there, '' while the trash is off: then it is lost
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function replace(string $path, array $size, array $steps, MediaTrash $trash): string
    {
        if (!$this->library->mayReplace($path)) {
            throw new DomainException($this->library->file($path) === null ? 'ERR_GONE' : 'ERR_RIGHTS');
        }
        return $this->render($path, $size, $steps, null, static fn (array $entry, int $w, int $h, string $ext, string $part): string
            => $trash->replace($entry['path'], $part));
    }

    /**
     * Do the steps, and let $save put the file away.
     *
     * @param callable(array, int, int, string, string): string $save gets the entry of
     *        the image, width, height and ending of the result, and its file, to be moved
     */
    private function render(string $path, array $size, array $steps, ?string $format, callable $save): string
    {
        $entry = $this->library->file($path);
        if ($entry === null) {
            throw new DomainException('ERR_GONE');
        }
        if ($format !== null && !isset(self::FORMATS[$format])) {
            throw new DomainException('ERR_FORMAT');
        }
        if ($format === strtr($entry['ext'], ['jpeg' => 'jpg'])) {
            $format = null;
        }
        $ext = $format ?? $entry['ext'];
        $this->library->checkUpload(self::folderOf($entry), $entry['stem'] . '.' . $ext);
        if (!$this->canEdit($entry) || $this->library->dimensions($entry) !== $size) {
            throw new DomainException('ERR_EDIT');
        }
        [$width, $height, $most] = $format !== null && $steps === [] ? [...$size, 0] : self::measure($size, $steps);

        $source = (string) $this->library->absolute($entry['path']);
        if (!self::makeRoom($source, $most)) {
            throw new DomainException('ERR_TOO_LARGE');
        }

        require_once WB_PATH . '/include/claviska/SimpleImage.php';
        $part = self::partFile();
        try {
            $image = (new \claviska\SimpleImage())->fromFile($source)->autoOrient();
            self::apply($image, $steps);
            $type = $format === null ? $image->getMimeType() : self::FORMATS[$format];
            if (!self::write($image, $part, $type) && ($format !== null || !is_file($part))) {
                throw new DomainException($format !== null ? 'ERR_FORMAT' : 'ERR_EDIT');
            }
            return $save($entry, $width, $height, $ext, $part);
        } catch (DomainException $e) {
            throw $e;
        } catch (Throwable) {
            throw new DomainException('ERR_EDIT');
        } finally {
            if (is_file($part)) {
                @unlink($part);
            }
        }
    }

    private static function folderOf(array $entry): string
    {
        return str_contains($entry['path'], '/') ? dirname($entry['path']) : '';
    }

    /**
     * What saveOver() works with: the original of an image, or the image itself
     * as long as it has none.
     *
     * @param array $entry an entry of MediaLibrary
     * @return array an entry, too
     */
    public function source(array $entry): array
    {
        return $this->library->file(MediaLibrary::originalPath($entry['path'])) ?? $entry;
    }

    /**
     * Do the steps with the original of an image and save the result in the
     * image's place, so every edit starts from the original. An image without an
     * original becomes its own one first. No steps: the original again.
     *
     * @param array{0: int, 1: int} $size as with saveCopy(), of source()
     * @param int  $width   as with fit(), like $height, $quality and $crop
     * @param ?string $of   the image whose original is used, if $path is a preview
     *                      of it; both of the same format
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function saveOver(string $path, array $size, array $steps, int $width = 0, int $height = 0, int $quality = 0, bool $crop = false, ?string $of = null): void
    {
        $entry = $this->library->file($path);
        $image = $of === null ? $entry : $this->library->file($of);
        if ($entry === null || $image === null) {
            throw new DomainException('ERR_GONE');
        }
        $source = $this->source($image);
        if (!$this->canEdit($entry) || !$this->canEdit($source) || $this->library->dimensions($source) !== $size
            || ($of !== null && $source['ext'] !== $entry['ext'])) {
            throw new DomainException('ERR_EDIT');
        }
        $own = $source['path'] === $entry['path'];
        if ($steps === [] && $own) {
            return;
        }
        [$w, $h, $most] = $steps === [] ? [...$size, 0] : self::measure($size, $steps);
        $file = (string) $this->library->absolute($source['path']);
        if (!self::makeRoom($file, $most)) {
            throw new DomainException('ERR_TOO_LARGE');
        }

        require_once WB_PATH . '/include/claviska/SimpleImage.php';
        $part = self::partFile();
        $copy = self::partFile();
        try {
            $image = (new \claviska\SimpleImage())->fromFile($file)->autoOrient();
            self::apply($image, [...$steps, ...self::fitting($w, $h, $width, $height, $crop)]);
            if (!self::write($image, $part, $image->getMimeType(), $quality)) {
                throw new DomainException('ERR_EDIT');
            }
            if ($own) {
                if (!@copy($file, $copy)) {
                    throw new DomainException('ERR_WRITE');
                }
                $this->library->keepOriginal($entry['path'], $copy);
            }
            $this->library->replaceFile($entry['path'], $part);
        } catch (DomainException $e) {
            throw $e;
        } catch (Throwable) {
            throw new DomainException('ERR_EDIT');
        } finally {
            foreach ([$part, $copy] as $rest) {
                if (is_file($rest)) {
                    @unlink($rest);
                }
            }
        }
    }

    /**
     * Make a received image ready before it is saved: upright, not larger than
     * wanted, in the wanted format. The file is replaced; one that fits already
     * stays as it is, and so do SVG and animated images.
     *
     * @param string $name    name of the file; its ending changes with the format
     * @param int    $width   largest width and height, 0 = any
     * @param string $format  webp, avif, png or jpg; '' keeps the format
     * @param int    $quality 1–100 for JPG, WebP and AVIF, 0 = default
     * @param bool   $crop    fill $width × $height and cut off the rest, left and
     *                        right alike and at the bottom; needs both
     * @return array{name: string, ok: bool} the name to save it under; not ok:
     *                        something could not be done, the image is usable
     * @throws DomainException ERR_NO_IMAGE
     */
    public static function fit(string $file, string $name, int $width = 0, int $height = 0, string $format = '', int $quality = 0, bool $crop = false): array
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            if (stripos((string) @file_get_contents($file, false, null, 0, 65536), '<svg') === false) {
                throw new DomainException('ERR_NO_IMAGE');
            }
            return ['name' => $name, 'ok' => true];
        }
        $info = @getimagesize($file);
        $type = strtr((string) ($info['mime'] ?? ''), ['x-ms-bmp' => 'bmp']);
        $kind = substr($type, 6);                    // the content decides, not the name
        if (!str_starts_with($type, 'image/') || !in_array($kind, ['jpeg', 'png', 'gif', 'webp', 'avif', 'bmp'], true)) {
            throw new DomainException('ERR_NO_IMAGE');
        }
        if (self::isAnimated($file, $kind)) {
            return ['name' => $name, 'ok' => true];
        }
        $wanted = self::FORMATS[$format] ?? $type;
        $turn   = $kind === 'jpeg' && function_exists('exif_read_data') ? (int) (@exif_read_data($file)['Orientation'] ?? 1) : 1;
        [$w, $h] = $turn >= 5 ? [$info[1], $info[0]] : [$info[0], $info[1]];
        $large = $w && $h && (($width && $w > $width) || ($height && $h > $height));
        if ($wanted === $type && !$large && $turn <= 1) {
            return ['name' => $name, 'ok' => true];
        }
        if (!self::makeRoom($file)) {
            return ['name' => $name, 'ok' => false];
        }

        require_once WB_PATH . '/include/claviska/SimpleImage.php';
        $part = $file . '.new';
        try {
            $image = (new \claviska\SimpleImage())->fromFile($file)->autoOrient();
            self::apply($image, self::fitting($w, $h, $width, $height, $crop));
            // if the server cannot write the wanted format, at least shrink
            foreach (array_unique([$wanted, $type]) as $to) {
                if ($to === $type && !$large && $turn <= 1) {
                    break;
                }
                if (self::write($image, $part, $to, $quality) && @rename($part, $file)) {
                    if ($to !== $type) {
                        $name = pathinfo($name, PATHINFO_FILENAME) . '.' . $format;
                    }
                    return ['name' => $name, 'ok' => $to === $wanted];
                }
            }
        } catch (Throwable) {
            // a damaged image, or one GD does not know: stays as it is
        } finally {
            if (is_file($part)) {
                @unlink($part);
            }
        }
        return ['name' => $name, 'ok' => false];
    }

    /**
     * The steps that make an image of $w × $h fit, see fit(); none if it does.
     *
     * @return list<array> "size" has the height as well, so it is met exactly
     */
    private static function fitting(int $w, int $h, int $width, int $height, bool $crop): array
    {
        if (!$w || !$h || !(($width && $w > $width) || ($height && $h > $height))) {
            return [];
        }
        $crop  = $crop && $width && $height;
        $k     = $crop
            ? min(1, max($width / $w, $height / $h))
            : min(1, $width ? $width / $w : 1, $height ? $height / $h : 1);
        [$w, $h] = [max(1, (int) round($w * $k)), max(1, (int) round($h * $k))];
        $steps = [['size', $w, $h]];
        if ($crop && ($w > $width || $h > $height)) {
            $steps[] = ['crop', intdiv(max(0, $w - $width), 2), 0, min($w, $width), min($h, $height)];
        }
        return $steps;
    }

    /** Do the steps; those of a request have to be checked by measure() before. */
    private static function apply(\claviska\SimpleImage $image, array $steps): void
    {
        foreach ($steps as $step) {
            match ($step[0]) {
                'turn' => $image->rotate($step[1]),
                'flip' => $image->flip($step[1]),
                'crop' => $image->crop($step[1], $step[2], $step[1] + $step[3], $step[2] + $step[4]),
                'size' => $image->resize($step[1], $step[2] ?? self::follow($step[1], [$image->getWidth(), $image->getHeight()])),
                // @: SimpleImage hands GD a fraction, which PHP 8.1 and later report
                'brighten', 'darken' => @$image->{$step[0]}($step[1]),
                'contrast' => $image->contrast(-$step[1]),      // GD counts the other way round
                'sharpen' => $image->sharpen($step[1]),
                'blur' => self::blur($image, $step[1]),
                'sketch', 'sepia', 'desaturate' => $image->{$step[0]}(),
            };
        }
    }

    /** Where a result is written before it goes into the media directory. */
    private static function partFile(): string
    {
        return WB_PATH . '/temp/media_edit_' . bin2hex(random_bytes(8)) . '.part';
    }

    /** Blur; a large image at a smaller size, see BLUR_SIDE. */
    private static function blur(\claviska\SimpleImage $image, int $passes): void
    {
        [$w, $h] = [$image->getWidth(), $image->getHeight()];
        $k = self::BLUR_SIDE / max($w, $h);
        if ($k < 1) {
            $image->resize(max(1, (int) round($w * $k)), max(1, (int) round($h * $k)));
        }
        @set_time_limit(120);
        // GD rounds down in every pass, which darkens the image; in the negative it
        // brightens it, so half of the passes there make up for the other half
        $image->blur('gaussian', intdiv($passes, 2))->invert()->blur('gaussian', $passes - intdiv($passes, 2))->invert();
        if ($k < 1) {
            $image->resize($w, $h);
        }
    }

    /** Save as $type; false if this server cannot. JPG has no transparency: white. */
    private static function write(\claviska\SimpleImage $image, string $file, string $type, int $quality = 0): bool
    {
        if ($type === 'image/jpeg' && $image->getMimeType() !== $type) {
            $image = (new \claviska\SimpleImage())->fromNew($image->getWidth(), $image->getHeight(), 'white')->overlay($image);
        }
        $options = self::QUALITY[$type] ?? [];
        if ($options && $quality > 0) {
            $options['quality'] = min(100, $quality);
        }
        try {
            $image->toFile($file, $type, $options ?: 100);
        } catch (Throwable) {
            return false;
        }
        clearstatcache(true, $file);
        return (@getimagesize($file)['mime'] ?? '') === $type;
    }

    /** Whether the image can be worked with, asking for more memory if needed; $pixels: as large as it gets. */
    private static function makeRoom(string $file, int $pixels = 0): bool
    {
        if (MediaThumbs::fitsInMemory($file, self::BYTES, $pixels)) {
            return true;
        }
        @ini_set('memory_limit', (string) self::MEMORY);
        return MediaThumbs::fitsInMemory($file, self::BYTES, $pixels);
    }

    /**
     * Check the steps, which come from the browser, and return the final size.
     *
     * @return array{0: int, 1: int, 2: int} width, height, and the most pixels it has on the way
     * @throws DomainException
     */
    private static function measure(array $size, array $steps): array
    {
        [$w, $h] = $size;
        $most = $w * $h;
        $ok = array_is_list($steps) && $steps && count($steps) <= self::MAX_STEPS;
        $passes = 0;
        foreach ($ok ? $steps : [] as $step) {
            $numbers = is_array($step) && array_is_list($step) ? array_slice($step, 1) : [];
            $ints    = $numbers && $numbers === array_filter($numbers, 'is_int');
            switch (is_array($step) ? $step[0] ?? '' : '') {
                case 'turn':
                    $ok = count($numbers) === 1 && in_array($numbers[0], [90, 180, 270], true);
                    if ($ok && $numbers[0] !== 180) {
                        [$w, $h] = [$h, $w];
                    }
                    break;
                case 'flip':
                    $ok = in_array($numbers, [['x'], ['y']], true);
                    break;
                case 'crop':
                    $ok = $ints && count($numbers) === 4;
                    if ($ok) {
                        [$x, $y, $cw, $ch] = $numbers;
                        $ok = $x >= 0 && $y >= 0 && $cw > 0 && $ch > 0 && $cw <= $w - $x && $ch <= $h - $y;
                        [$w, $h] = [$cw, $ch];
                    }
                    break;
                case 'size':
                    $ok = $ints && count($numbers) <= 2 && min($numbers) > 0
                        && max($numbers) <= max($w, $h, self::ENLARGE * max($size));
                    if ($ok) {
                        [$nw, $nh] = [$numbers[0], $numbers[1] ?? self::follow($numbers[0], [$w, $h])];
                        $ok = ($nw <= $w && $nh <= $h) || ($nh <= self::ENLARGE * max($size) && $nw * $nh <= self::PIXELS);
                        [$w, $h] = [$nw, $nh];
                        $most = max($most, $w * $h);
                    }
                    break;
                case 'brighten':
                case 'darken':
                    $ok = $ints && count($numbers) === 1 && $numbers[0] >= 1 && $numbers[0] <= 100;
                    break;
                case 'contrast':
                    $ok = $ints && count($numbers) === 1 && abs($numbers[0]) <= 100;
                    break;
                case 'blur':
                    $ok = $ints && count($numbers) === 1 && $numbers[0] >= 1 && $numbers[0] <= self::BLUR[0]
                        && ($passes += $numbers[0]) <= self::BLUR[1];
                    break;
                case 'sharpen':                      // SimpleImage divides by zero at 100
                    $ok = $ints && count($numbers) === 1 && $numbers[0] >= 1 && $numbers[0] <= 90;
                    break;
                case 'sketch':
                case 'sepia':
                case 'desaturate':
                    $ok = $numbers === [];
                    break;
                default:
                    $ok = false;
            }
            if (!$ok) {
                break;
            }
        }
        if (!$ok) {
            throw new DomainException('ERR_EDIT');
        }
        return [$w, $h, $most];
    }

    /** The height that belongs to a new width; media-edit.js rounds the same way. */
    private static function follow(int $width, array $size): int
    {
        return max(1, (int) round($width * $size[1] / $size[0]));
    }

    /**
     * GD reads only the first picture of an animation: the copy would stand still.
     *
     * @param string $ext what the file is: gif, png, webp, …
     */
    public static function isAnimated(string $file, string $ext): bool
    {
        if (!in_array($ext, ['gif', 'png', 'webp'], true)) {
            return false;
        }
        $head = (string) @file_get_contents($file, false, null, 0, $ext === 'webp' ? 32 : 65536);
        return match ($ext) {
            'gif'  => str_contains($head, 'NETSCAPE2.0') || preg_match_all('/\x00\x21\xF9\x04.{4}\x00[\x2C\x21]/s', $head) > 1,
            'png'  => str_contains((string) strstr($head, 'IDAT', true), 'acTL'),
            'webp' => substr($head, 12, 4) === 'VP8X' && (ord($head[20] ?? "\0") & 2) > 0,
        };
    }
}
