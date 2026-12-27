<?php
/**
 * framework/Media/MediaThumbs.php — class MediaThumbs
 *
 * Preview images for the backend, in temp/media_thumbs/.
 * For modules: optional, backend only.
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
 * Preview images for the media library, in temp/media_thumbs/.
 *
 * url() says where the browser gets the preview of a file: the file itself
 * (SVG, small images), a preview that exists, or admin/media/thumb.php, which
 * makes it on the first request. The name of a preview holds the modification
 * time of its image, so a changed file gets a new one.
 *
 * AVIF where the server can write it, else WebP, else the image is shown
 * itself. The folder can be emptied at any time.
 */
final class MediaThumbs
{
    /** Longest side in px: the largest tile on a high-density screen. */
    private const SIZE = 520;

    /**
     * What a preview is saved as, best first. Both look the same, AVIF is a
     * quarter smaller. Its speed (0–10) matters: the default takes six times
     * as long for hardly smaller files.
     */
    private const FORMATS = [
        'avif' => ['quality' => 55, 'speed' => 8],
        'webp' => ['quality' => 80],
    ];

    /** Up to this size (bytes) an image is its own preview. */
    private const SMALL = 40960;

    /** What GD can read. */
    private const READABLE = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp'];

    private string $dir;

    /** @var list<string> keys of FORMATS */
    private array $formats;

    /** @param list<string>|null $formats only for tests; else what this server can write */
    public function __construct(private MediaLibrary $library, ?string $dir = null, ?array $formats = null)
    {
        $this->dir     = $dir ?? WB_PATH . '/temp/media_thumbs';
        $this->formats = $formats ?? array_values(array_filter(
            array_keys(self::FORMATS),
            static fn (string $format): bool => function_exists('image' . $format)
        ));
    }

    /** Address of the preview, '' for files that have none (show an icon). */
    public function url(array $entry): string
    {
        if ($entry['kind'] !== 'image') {
            return '';
        }
        if (!$this->formats || $entry['ext'] === 'svg' || $entry['size'] <= self::SMALL || !self::canRead($entry['ext'])) {
            return $this->original($entry);
        }
        return $this->existing($entry)
            ?? ADMIN_URL . '/media/thumb.php?f=' . rawurlencode($entry['path']) . '&t=' . $entry['mtime'];
    }

    /**
     * Make the preview if it is not there yet.
     *
     * @return string|null its address; that of the image itself where no
     *                     preview can be made (damaged, too large for the
     *                     memory of this server); null if it is no image
     */
    public function make(array $entry): ?string
    {
        if ($entry['kind'] !== 'image') {
            return null;
        }
        if (!$this->formats || $entry['ext'] === 'svg' || !self::canRead($entry['ext'])) {
            return $this->original($entry);
        }
        $url = $this->existing($entry);
        if ($url !== null) {
            return $url;
        }
        $source = $this->library->absolute($entry['path']);
        if ($source === null || !self::fitsInMemory($source) || !$this->prepareDir()) {
            return $this->original($entry);
        }

        require_once WB_PATH . '/include/claviska/SimpleImage.php';
        try {
            // turned after shrinking: rotating the small image is cheap
            $image = (new \claviska\SimpleImage())->fromFile($source);
            $image->bestFit(self::SIZE, self::SIZE)->autoOrient();
        } catch (Throwable) {
            return $this->original($entry);
        }
        foreach ($this->formats as $format) {
            $target = $this->dir . '/' . $this->name($entry, $format);
            $part   = $target . '.' . bin2hex(random_bytes(4)) . '.part';
            if (!$this->write($image, $part, $format)) {
                @unlink($part);
                continue;
            }
            $this->remove($entry['path']);      // the preview of an older version
            if (!@rename($part, $target)) {     // a parallel request may have been faster
                @unlink($part);
            }
            break;
        }
        return $this->existing($entry) ?? $this->original($entry);
    }

    /** GD may have the function for a format but not the encoder; then there is no image in the file. */
    private function write(\claviska\SimpleImage $image, string $file, string $format): bool
    {
        try {
            $image->toFile($file, 'image/' . $format, self::FORMATS[$format]);
        } catch (Throwable) {
            return false;
        }
        return (@getimagesize($file)['mime'] ?? '') === 'image/' . $format;
    }

    /** Address of the preview if it was made already, in any format. */
    private function existing(array $entry): ?string
    {
        foreach (array_keys(self::FORMATS) as $format) {
            $name = $this->name($entry, $format);
            if (is_file($this->dir . '/' . $name)) {
                return WB_URL . '/temp/media_thumbs/' . $name;
            }
        }
        return null;
    }

    private function original(array $entry): string
    {
        return MediaLibrary::url($entry['path']) . '?t=' . $entry['mtime'];
    }

    /** Delete the preview of a file that changed, moved or is gone. */
    public function remove(string $path): void
    {
        foreach (glob($this->dir . '/' . $this->key($path) . '-*') ?: [] as $file) {
            if (!str_ends_with($file, '.part')) {
                @unlink($file);
            }
        }
    }

    private function key(string $path): string
    {
        return substr(hash('sha256', $path), 0, 24);
    }

    private function name(array $entry, string $format): string
    {
        return $this->key($entry['path']) . '-' . $entry['mtime'] . '.' . $format;
    }

    /** Whether GD on this server reads files of this ending. */
    public static function canRead(string $ext): bool
    {
        return in_array($ext, self::READABLE, true)
            && function_exists('imagecreatefrom' . ($ext === 'jpg' ? 'jpeg' : $ext));
    }

    private function prepareDir(): bool
    {
        if (is_dir($this->dir)) {
            return true;
        }
        @mkdir($this->dir, defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755, true);
        return is_dir($this->dir);
    }

    /**
     * GD holds an image uncompressed; an overrun would be a fatal error.
     *
     * @param int $bytesPerPixel 4 for the image itself, more for what is done with it
     * @param int $pixels        if the image gets larger than it is: its pixels then
     */
    public static function fitsInMemory(string $file, int $bytesPerPixel = 6, int $pixels = 0): bool
    {
        $info  = @getimagesize($file);
        if (!$info || !$info[0] || !$info[1]) {
            return false;
        }
        $limit = trim((string) ini_get('memory_limit'));
        if ($limit === '' || (int) $limit <= 0) {
            return true;
        }
        $bytes = (int) $limit * match (strtolower(substr($limit, -1))) {
            'g' => 1 << 30, 'm' => 1 << 20, 'k' => 1 << 10, default => 1,
        };
        return max($info[0] * $info[1], $pixels) * $bytesPerPixel + (8 << 20) < $bytes - memory_get_usage(true);
    }
}
