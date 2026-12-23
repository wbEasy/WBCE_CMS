<?php
/**
 * framework/Media/MediaArchive.php — class MediaArchive
 *
 * Packs media files and folders into a ZIP and unpacks one safely.
 * For modules: optional, the media library uses it itself.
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
 * ZIP archives of the media library.
 *
 *   $archive = new MediaArchive($library, session_id());
 *   $archive->unpack('fotos.zip');                    // into the new folder "fotos"
 *   $archive->create(['bilder/team'], 'bilder');      // bilder/team.zip
 *
 * An archive is input from outside, so nothing in it is taken at its word:
 *
 * - It is read completely before the first file is written. Paths that lead
 *   elsewhere, passwords and too much content refuse the whole archive.
 * - ZipArchive never writes into the media directory (no extractTo). Every file
 *   goes through MediaLibrary::addFile(), exactly as if it was uploaded alone:
 *   same rights, names and blocked types, and nothing is overwritten.
 * - Links are never created. No more is read than was announced, and the
 *   checksum has to fit.
 * - If anything fails, all that was unpacked is removed again.
 *
 * Works without PHP's extension "zip" too, see WbceZipper.
 */
final class MediaArchive
{
    public const MAX_FILES = 10000;
    public const MAX_BYTES = 2147483648;

    /** Folders inside each other. */
    private const MAX_DEPTH = 20;

    /**
     * Above BOMB_BYTES, content may be at most BOMB_RATIO times the size of
     * the archive: a small file that swells to gigabytes is no photo album.
     */
    private const BOMB_BYTES = 104857600;
    private const BOMB_RATIO = 100;

    /** Bytes that stay free on the disk. */
    private const RESERVE = 52428800;

    /** Seconds until an archive nobody has fetched is thrown away. */
    private const STALE = 3600;

    /** Left behind by operating systems; dropped without a word. */
    private const LITTER = '#(^|/)(__MACOSX(/|$)|\._[^/]*$|\.DS_Store$|Thumbs\.db$|desktop\.ini$)#i';

    /** Compressed already: packing them again only takes time. */
    private const DENSE = [
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'mp4', 'webm', 'mov', 'm4v', 'mkv', 'mp3', 'm4a', 'ogg', 'aac', 'flac',
        'zip', 'rar', '7z', 'gz', 'tgz', 'docx', 'xlsx', 'pptx', 'odt', 'ods', 'odp',
    ];

    private string $dir;

    /** @var list<string> what unpack() has written so far, absolute, folders before their content */
    private array $made = [];

    /**
     * @param string  $owner whose archives they are; nobody else can fetch them
     * @param ?string $dir   another place for unfinished files (tests)
     */
    public function __construct(
        private MediaLibrary $library,
        private string $owner = '',
        ?string $dir = null
    ) {
        $this->dir = $dir ?? WB_PATH . '/var/media_archives';
    }

    /** Whether this server can handle ZIP archives. */
    public static function available(): bool
    {
        return WbceZipper::available();
    }

    /** Whether the user may unpack this file where it is. */
    public function mayUnpack(array $entry): bool
    {
        $folder = self::parentOf($entry['path']);
        return $entry['ext'] === 'zip' && self::available()
            && $this->library->may('upload', $folder) && $this->library->may('create', $folder);
    }

    // ── Unpacking ───────────────────────────────────────────────────────────

    /**
     * Unpack a ZIP into a new folder next to it. The folder is named after the
     * archive, or after the only folder in it.
     *
     * @return array{path: ?string, files: list<array{from: string, to: string}>, skipped: list<array{name: string, why: string}>}
     *         path: the new folder, null if nothing in the archive is allowed here;
     *         files: name in the archive and new path; skipped: "why" is SKIP_TYPE,
     *         SKIP_HIDDEN or SKIP_LINK, a key of MEDIA_LIBRARY
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function unpack(string $path): array
    {
        $entry = $this->library->file($path);
        if ($entry === null) {
            throw new DomainException('ERR_GONE');
        }
        $zip = $this->open((string) $this->library->absolute($path), $entry);
        if (!$this->mayUnpack($entry)) {
            $zip->close();
            throw new DomainException('ERR_RIGHTS');
        }

        self::takeTime();
        // a fatal error (time, memory) must not leave half an archive either
        register_shutdown_function($this->undo(...));
        $tmp = null;
        try {
            [$files, $skipped] = $this->plan($zip, $entry['size']);
            if (!$files) {
                return ['path' => null, 'files' => [], 'skipped' => $skipped];
            }
            $name = $entry['stem'];
            $tops = array_unique(array_map(static fn (array $f): string => strtolower($f['dirs'][0] ?? ''), $files));
            if (count($tops) === 1 && reset($tops) !== '') {
                $name  = $files[0]['dirs'][0];
                $files = array_map(static fn (array $f): array => ['dirs' => array_slice($f['dirs'], 1)] + $f, $files);
            }

            $top     = $this->newFolder(self::parentOf($entry['path']), $name);
            $folders = ['' => $top];
            // all folders first: a file of the same name then gets a number
            foreach ($files as $i => $file) {
                $files[$i]['folder'] = $this->folderFor($file['dirs'], $folders);
            }
            $tmp  = $this->tempFile();
            $list = [];
            foreach ($files as $file) {
                $this->extract($zip, $file, $tmp);
                $added        = $this->library->addFile($file['folder'], $file['name'], $tmp);
                $this->made[] = (string) $this->library->absolute($added);
                $list[]       = ['from' => $file['path'], 'to' => $added];
            }
            $this->made = [];
            return ['path' => $top, 'files' => $list, 'skipped' => $skipped];
        } finally {
            $zip->close();
            $this->undo();                           // nothing left to do if it worked
            if ($tmp !== null && is_file($tmp)) {
                @unlink($tmp);
            }
        }
    }

    private function open(string $file, array $entry): ZipArchive|WbceZipper
    {
        if (!self::available()) {
            throw new DomainException('ERR_ZIP_NONE');
        }
        $zip = WbceZipper::tool();
        if ($entry['ext'] !== 'zip' || $zip->open($file, WbceZipper::RDONLY) !== true) {
            throw new DomainException('ERR_ZIP_OPEN');
        }
        return $zip;
    }

    /**
     * Look at every entry before anything is written.
     *
     * @return array{list<array>, list<array>} the files to unpack (index, path,
     *               dirs, name, size, crc), and those left out (name, why)
     */
    private function plan(ZipArchive|WbceZipper $zip, int $packed): array
    {
        if ($zip->numFiles > self::MAX_FILES) {
            throw new DomainException('ERR_ZIP_BIG');
        }
        $files = $skipped = $folders = [];
        $total = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if ($stat === false) {
                throw new DomainException('ERR_ZIP_OPEN');
            }
            $path  = str_replace('\\', '/', $stat['name']);
            $parts = array_values(array_filter(explode('/', $path), static fn (string $part): bool => $part !== '' && $part !== '.'));
            // No honest program writes such paths, so the rest is not trusted either
            if (str_starts_with($path, '/') || preg_match('/^[a-z]:/i', $path) || str_contains($path, "\0") || in_array('..', $parts, true)) {
                throw new DomainException('ERR_ZIP_UNSAFE');
            }
            if (count($parts) > self::MAX_DEPTH) {
                throw new DomainException('ERR_ZIP_BIG');
            }
            if (!$parts || str_ends_with($path, '/') || preg_match(self::LITTER, $path)) {
                continue;                            // folders come with their files
            }
            if (($stat['encryption_method'] ?? 0) !== 0) {
                throw new DomainException('ERR_ZIP_LOCKED');
            }
            $name = array_pop($parts);
            $clean = '';
            $why   = match (true) {
                self::isLink($zip, $i)                         => 'SKIP_LINK',
                (bool) preg_grep('/^\s*\./', [...$parts, $name]) => 'SKIP_HIDDEN',
                default                                        => null,
            };
            try {
                $clean = $why === null ? MediaLibrary::cleanName($name) : '';
            } catch (DomainException) {              // the same list as for uploads
                $why = 'SKIP_TYPE';
            }
            if ($why !== null) {
                $skipped[] = ['name' => $path, 'why' => $why];
                continue;
            }
            $total += $stat['size'];
            if ($stat['size'] < 0 || $total > self::MAX_BYTES || ($total > self::BOMB_BYTES && $total > $packed * self::BOMB_RATIO)) {
                throw new DomainException('ERR_ZIP_BIG');
            }
            $dirs = array_map(self::folderName(...), $parts);
            for ($d = count($dirs); $d > 0; $d--) {
                $folders[strtolower(implode('/', array_slice($dirs, 0, $d)))] = true;
            }
            if (count($folders) > self::MAX_FILES) {
                throw new DomainException('ERR_ZIP_BIG');
            }
            $files[] = ['index' => $i, 'path' => $path, 'dirs' => $dirs, 'name' => $clean, 'size' => $stat['size'], 'crc' => $stat['crc']];
        }
        if (!$files && !$skipped) {
            throw new DomainException('ERR_ZIP_EMPTY');
        }
        $this->needSpace($total);
        return [$files, $skipped];
    }

    /** A symbolic link, stored as a file with its target as content. */
    private static function isLink(ZipArchive|WbceZipper $zip, int $index): bool
    {
        return $zip->getExternalAttributesIndex($index, $system, $attributes)
            && $system === WbceZipper::OPSYS_UNIX
            && (($attributes >> 16) & 0170000) === 0120000;
    }

    /** Write one file to $tmp: as much as was announced, and the checksum has to fit. */
    private function extract(ZipArchive|WbceZipper $zip, array $file, string $tmp): void
    {
        // PHP 8.1 finds entries by name only; should two have the same, the checksum tells
        $in = method_exists($zip, 'getStreamIndex')
            ? @$zip->getStreamIndex($file['index'])
            : @$zip->getStream((string) $zip->getNameIndex($file['index']));
        if (!$in) {
            throw new DomainException('ERR_ZIP_OPEN');
        }
        $out = @fopen($tmp, 'wb');
        try {
            if (!$out) {
                throw new DomainException('ERR_WRITE');
            }
            $hash = hash_init('crc32b');
            $size = 0;
            while ($size < $file['size']) {
                $data = @fread($in, min(262144, $file['size'] - $size));
                if ($data === false || $data === '') {
                    break;
                }
                $size += strlen($data);
                if (@fwrite($out, $data) !== strlen($data)) {
                    throw new DomainException('ERR_WRITE');
                }
                hash_update($hash, $data);
            }
            if ($size !== $file['size'] || hexdec(hash_final($hash)) !== ($file['crc'] & 0xFFFFFFFF)) {
                throw new DomainException('ERR_ZIP_OPEN');
            }
        } finally {
            fclose($in);
            $out && fclose($out);
        }
    }

    /**
     * The folder for a path inside the archive, created if needed. Names that
     * differ only in case are one folder, on every system.
     *
     * @param array<string, string> $folders path in the archive => path in the library
     */
    private function folderFor(array $dirs, array &$folders): string
    {
        $key = '';
        foreach ($dirs as $dir) {
            $parent = $folders[$key];
            $key   .= '/' . strtolower($dir);
            if (!isset($folders[$key])) {
                $folders[$key] = $this->library->createFolder($parent, $dir);
                $this->made[]  = (string) $this->library->absolute($folders[$key]);
            }
        }
        return $folders[$key];
    }

    /** Create a folder; if the name is taken it gets a number. */
    private function newFolder(string $parent, string $name): string
    {
        $name = substr(self::folderName($name), 0, 90);
        for ($i = 0; ; $i++) {
            try {
                $path = $this->library->createFolder($parent, $name . ($i ? '-' . $i : ''));
                $this->made[] = (string) $this->library->absolute($path);
                return $path;
            } catch (DomainException $e) {
                if ($e->getMessage() !== 'ERR_EXISTS' || $i > 9999) {
                    throw $e;
                }
            }
        }
    }

    /** Remove what an unfinished unpack() has written, and only that. */
    private function undo(): void
    {
        foreach (array_reverse($this->made) as $path) {
            is_dir($path) ? @rmdir($path) : @unlink($path);
        }
        $this->made = [];
    }

    // ── Packing ─────────────────────────────────────────────────────────────

    /**
     * Pack files and folders and save the ZIP in a folder of the library.
     *
     * @param list<string> $items
     * @return string its path; if the name is taken it gets a number
     * @throws DomainException
     */
    public function create(array $items, string $folder): string
    {
        $name = $this->nameFor($items, $folder);
        $this->library->checkUpload($folder, $name);
        $tmp = $this->tempFile();
        try {
            $this->pack($items, $tmp);
            return $this->library->addFile($folder, $name, $tmp);
        } finally {
            if (is_file($tmp)) {
                @unlink($tmp);
            }
        }
    }

    /**
     * Pack files and folders for a download, outside the media directory.
     *
     * @param list<string> $items
     * @return string key for collect()
     * @throws DomainException
     */
    public function offer(array $items): string
    {
        $key  = bin2hex(random_bytes(16));
        $file = $this->tempFile($key);
        try {
            $this->pack($items, $file);
        } catch (DomainException $e) {
            @unlink($file);
            throw $e;
        }
        return $key;
    }

    /** The file that belongs to a key of offer(), null if there is none for this owner. */
    public function collect(string $key): ?string
    {
        $file = preg_match('/^[0-9a-f]{32}$/', $key) ? $this->fileOf($key) : '';
        return is_file($file) ? $file : null;
    }

    /** Name of a ZIP with these items: the only item, else the folder they are in. */
    public function nameFor(array $items, string $folder = ''): string
    {
        $only = count($items) === 1 ? (string) reset($items) : $folder;
        $name = $this->library->file($only)['stem'] ?? basename($only);
        return ($name === '' ? 'media' : self::folderName($name)) . '.zip';
    }

    /** Only what the user sees in the library: no hidden or blocked files, no links to elsewhere. */
    private function pack(array $items, string $target): void
    {
        if (!self::available()) {
            throw new DomainException('ERR_ZIP_NONE');
        }
        self::takeTime();
        $files = $tops = [];
        $total = 0;
        foreach ($items as $item) {
            $item = trim(str_replace('\\', '/', $item), '/');
            $from = strlen($item);
            $top  = basename($item);
            for ($i = 1; $top !== '' && isset($tops[strtolower($top)]); $i++) {   // same name, other folder
                $top = pathinfo($item, PATHINFO_FILENAME) . '-' . $i;
                $end = pathinfo($item, PATHINFO_EXTENSION);
                $top .= $end === '' ? '' : '.' . $end;
            }
            $tops[strtolower($top)] = true;
            foreach ($this->library->contents($item) as $path) {
                $entry = $this->library->file($path);
                if ($entry === null) {
                    continue;                        // a folder
                }
                $total  += $entry['size'];
                $files[] = [(string) $this->library->absolute($path), ltrim($top . substr($path, $from), '/'), $entry['ext']];
                if (count($files) > self::MAX_FILES || $total > self::MAX_BYTES) {
                    throw new DomainException('ERR_ZIP_BIG');
                }
            }
        }
        if (!$files) {
            throw new DomainException('ERR_ZIP_EMPTY');
        }
        $this->needSpace($total);

        $zip = WbceZipper::tool();
        if ($zip->open($target, WbceZipper::CREATE | WbceZipper::OVERWRITE) !== true) {
            throw new DomainException('ERR_WRITE');
        }
        $ok = true;
        foreach ($files as $i => [$file, $name, $ext]) {
            $ok = $ok && $zip->addFile($file, $name, 0, 0, WbceZipper::FL_ENC_UTF_8);
            if ($ok && in_array($ext, self::DENSE, true)) {
                $zip->setCompressionIndex($i, WbceZipper::CM_STORE);
            }
        }
        if (!@$zip->close() || !$ok) {               // the work is done in close()
            throw new DomainException('ERR_WRITE');
        }
    }

    // ── Internals ───────────────────────────────────────────────────────────

    private static function parentOf(string $path): string
    {
        return str_contains($path, '/') ? dirname($path) : '';
    }

    /** A folder name without a usable character (日本) is called "folder". */
    private static function folderName(string $name): string
    {
        try {
            return MediaLibrary::cleanName($name, true);
        } catch (DomainException) {
            return 'folder';
        }
    }

    /** An empty file in var/, which the web server does not hand out. */
    private function tempFile(string $key = ''): string
    {
        if (!is_dir($this->dir) && !@mkdir($this->dir, defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755, true) && !is_dir($this->dir)) {
            throw new DomainException('ERR_WRITE');
        }
        foreach (glob($this->dir . '/*.zip') ?: [] as $old) {
            if ((int) @filemtime($old) < time() - self::STALE) {
                @unlink($old);
            }
        }
        $file = $this->fileOf($key === '' ? bin2hex(random_bytes(16)) : $key);
        if (@file_put_contents($file, '') === false) {
            throw new DomainException('ERR_WRITE');
        }
        return $file;
    }

    private function fileOf(string $key): string
    {
        return $this->dir . '/' . hash('sha256', $this->owner . '|' . $key) . '.zip';
    }

    private function needSpace(int $bytes): void
    {
        foreach ([dirname($this->dir), (string) $this->library->absolute((string) $this->library->home())] as $disk) {
            $free = function_exists('disk_free_space') ? @disk_free_space($disk) : false;
            if ($free !== false && $free < $bytes + self::RESERVE) {
                throw new DomainException('ERR_ZIP_SPACE');
            }
        }
    }

    /** Large archives take a while; a closed browser window must not cut them off. */
    private static function takeTime(): void
    {
        ignore_user_abort(true);
        if (function_exists('set_time_limit')) {
            @set_time_limit(900);
        }
    }
}
