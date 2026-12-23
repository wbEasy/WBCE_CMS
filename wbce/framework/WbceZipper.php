<?php
/**
 * framework/WbceZipper.php — class WbceZipper
 *
 * ZIP files on every server, with or without the PHP extension "zip".
 *
 * @package    WBCE\Framework
 * @author     Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright  2026 Christian M. Stefan
 * @copyright  2026 WBCE CMS Project
 * @since      WBCE 1.7.0
 * @license    GNU/GPL v2 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

defined('WB_PATH') or die('No direct access');

/**
 * PHP's ZipArchive is an optional extension and missing on some servers. Ask
 * for a tool instead of creating a ZipArchive:
 *
 *   $zip = WbceZipper::tool();                        // instead of new ZipArchive()
 *   if ($zip->open($file, WbceZipper::RDONLY) === true) {
 *       for ($i = 0; $i < $zip->numFiles; $i++) {
 *           $name = $zip->getNameIndex($i);
 *           $data = $zip->getFromIndex($i);
 *       }
 *       $zip->close();
 *   }
 *
 *   $zip = WbceZipper::tool();
 *   $zip->open($file, WbceZipper::CREATE | WbceZipper::OVERWRITE);
 *   $zip->addFile($path, 'folder/photo.jpg');
 *   $zip->close();                                    // false if it failed
 *
 * Often one call is enough:
 *
 *   WbceZipper::pack($file, WbceZipper::filesIn($folder));   // a whole folder
 *   WbceZipper::unpack($file, $folder);
 *   WbceZipper::names($file);                                // what is in it
 *
 * tool() is the ZipArchive where there is one, else this class. This class has the
 * methods below, with the same names and answers, and needs the extension
 * "zlib" alone. Use only these, and the constants of this class.
 *
 * NAMES IN AN ARCHIVE ARE INPUT FROM OUTSIDE, with both tools: "../../x.php" is
 * possible. unpack() refuses that, so prefer it to a loop of your own. It takes
 * files of every type, PHP too: right for add-ons, wrong for files of users.
 * Those go through MediaArchive, which checks types, rights and size as well.
 *
 * Can: stored and deflated files. Cannot: ZIP64 (over 4 GB or 65,535 files),
 * passwords, rarer kinds of compression.
 */
final class WbceZipper
{
    // Same values as in ZipArchive, which may not exist
    public const CREATE       = 1;
    public const OVERWRITE    = 8;
    public const RDONLY       = 16;
    public const CM_STORE     = 0;
    public const CM_DEFLATE   = 8;
    public const FL_ENC_UTF_8 = 2048;
    public const OPSYS_UNIX   = 3;

    /** False: do without the extension even if it is there (tests). */
    public static bool $useExtension = true;

    private const PIECE = 262144;

    private const ENTRY = 'vmade/vneeded/vflags/vmethod/vtime/vdate/Vcrc/Vcomp_size/Vsize/vname/vextra/vcomment/vdisk/vinternal/Vattributes/Voffset';

    public int $numFiles = 0;

    /** @var resource|null */
    private $file = null;

    /** @var list<array> of an archive that is read */
    private array $entries = [];

    /** @var list<array{file: string, name: string, method: int}> of one that is written */
    private array $added = [];

    private bool $writing = false;

    public static function tool(): ZipArchive|self
    {
        return self::$useExtension && class_exists('ZipArchive') ? new ZipArchive() : new self();
    }

    /** Whether this server can handle ZIP files at all. */
    public static function available(): bool
    {
        return (self::$useExtension && class_exists('ZipArchive')) || self::works();
    }

    // ── Whole archives, with either tool ────────────────────────────────────

    /**
     * The names of the files in an archive.
     *
     * @return list<string>|null null if it is no ZIP archive, or damaged
     */
    public static function names(string $file): ?array
    {
        $zip = self::tool();
        if (!is_file($file) || !filesize($file) || $zip->open($file, self::RDONLY) !== true) {
            return null;
        }
        $names = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = (string) $zip->getNameIndex($i);
            if (!preg_match('#[/\\\\]$#', $name)) {
                $names[] = $name;
            }
        }
        $zip->close();
        return $names;
    }

    /**
     * Unpack everything into a folder, which is created if needed. Files of the
     * same name are overwritten. Nothing is written if a path in the archive
     * leads out of the folder. If it fails halfway, clear the folder yourself.
     *
     * @return bool false if it is no ZIP archive, damaged, unsafe, or if a file
     *              cannot be written
     */
    public static function unpack(string $file, string $folder): bool
    {
        $names = self::names($file);
        if ($names === null) {
            return false;
        }
        foreach ($names as $name) {
            if (preg_match('#^[/\\\\]|^[a-z]:|(^|[/\\\\])\.\.([/\\\\]|$)|\x00#i', $name)) {
                return false;
            }
        }
        $folder = rtrim($folder, '/\\');
        $mode   = defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755;
        $zip    = self::tool();
        $ok     = (is_dir($folder) || @mkdir($folder, $mode, true)) && $zip->open($file, self::RDONLY) === true;
        for ($i = 0; $ok && $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', (string) $zip->getNameIndex($i));
            $path = $folder . '/' . $name;
            $dir  = str_ends_with($name, '/') ? $path : dirname($path);
            $ok   = is_dir($dir) || @mkdir($dir, $mode, true);
            if ($ok && !str_ends_with($name, '/')) {
                try {
                    $ok = self::extract($zip, $i, $path);
                } catch (RuntimeException) {
                    $ok = false;
                }
                $ok && change_mode($path);
            }
        }
        return $ok;
    }

    /**
     * Write one file of an opened archive to $path. No more is read than the
     * archive has announced, and the checksum has to fit.
     *
     * @return bool false if the archive is damaged
     * @throws RuntimeException if $path cannot be written
     */
    public static function extract(ZipArchive|self $zip, int $index, string $path): bool
    {
        $stat = $zip->statIndex($index);
        // PHP 8.1 finds entries by name only; should two have the same, the checksum tells
        $in = $stat === false ? false : (method_exists($zip, 'getStreamIndex')
            ? @$zip->getStreamIndex($index)
            : @$zip->getStream((string) $zip->getNameIndex($index)));
        if (!$in) {
            return false;
        }
        $out = @fopen($path, 'wb');
        try {
            if (!$out) {
                throw new RuntimeException('cannot write ' . basename($path));
            }
            $hash = hash_init('crc32b');
            $size = 0;
            while ($size < $stat['size']) {
                $data = @fread($in, min(self::PIECE, $stat['size'] - $size));
                if ($data === false || $data === '') {
                    break;
                }
                $size += strlen($data);
                if (@fwrite($out, $data) !== strlen($data)) {
                    throw new RuntimeException('cannot write ' . basename($path));
                }
                hash_update($hash, $data);
            }
            return $size === $stat['size'] && hexdec(hash_final($hash)) === ($stat['crc'] & 0xFFFFFFFF);
        } finally {
            fclose($in);
            $out && fclose($out);
        }
    }

    /**
     * Create an archive; an existing one is replaced.
     *
     * @param array<string, string> $files name in the archive => path on the server
     * @return bool false if it failed; then there is no archive
     */
    public static function pack(string $file, array $files): bool
    {
        $zip = self::tool();
        $ok  = $files && $zip->open($file, self::CREATE | self::OVERWRITE) === true;
        foreach ($ok ? $files : [] as $name => $path) {
            $ok = $ok && $zip->addFile($path, (string) $name, 0, 0, self::FL_ENC_UTF_8);
        }
        $ok = $files && @$zip->close() && $ok;
        if (!$ok && is_file($file)) {
            @unlink($file);
        }
        return $ok;
    }

    /**
     * All files below a folder, for pack(). Hidden ones too, links not.
     *
     * @return array<string, string> path inside the folder => path on the server
     */
    public static function filesIn(string $folder): array
    {
        $files = [];
        foreach (@scandir($folder) ?: [] as $name) {
            $path = rtrim($folder, '/\\') . '/' . $name;
            if ($name === '.' || $name === '..' || is_link($path)) {
                continue;
            }
            if (is_dir($path)) {
                foreach (self::filesIn($path) as $below => $full) {
                    $files[$name . '/' . $below] = $full;
                }
            } else {
                $files[$name] = $path;
            }
        }
        return $files;
    }

    private static function works(): bool
    {
        return function_exists('deflate_init') && in_array('zlib.*', stream_get_filters(), true);
    }

    /** @return bool|int true or, as with ZipArchive, something else */
    public function open(string $path, int $flags = 0): bool|int
    {
        if (!self::works()) {
            return false;
        }
        $this->writing = ($flags & self::CREATE) !== 0;
        $this->file    = @fopen($path, $this->writing ? 'w+b' : 'rb') ?: null;
        return $this->file !== null && ($this->writing || $this->readDirectory());
    }

    // ── Reading ─────────────────────────────────────────────────────────────

    /** The list of contents at the end of the archive. */
    private function readDirectory(): bool
    {
        $size = (int) fstat($this->file)['size'];
        $tail = min($size, 65557);                   // the end record and its longest comment
        fseek($this->file, $size - $tail);
        $data = $tail < 22 ? '' : (string) stream_get_contents($this->file, $tail);
        $at   = strrpos($data, "PK\x05\x06");
        if ($at === false || strlen($data) - $at < 22) {
            return false;
        }
        $end = unpack('vdisk/vstart/vhere/vcount/Vsize/Voffset', substr($data, $at + 4, 16));
        if ($end['count'] === 0xFFFF || $end['offset'] === 0xFFFFFFFF || fseek($this->file, $end['offset']) !== 0) {
            return false;
        }
        for ($i = 0; $i < $end['count']; $i++) {
            $head = (string) fread($this->file, 46);
            if (strlen($head) !== 46 || !str_starts_with($head, "PK\x01\x02")) {
                return false;
            }
            $entry = unpack(self::ENTRY, substr($head, 4));
            $name  = $entry['name'] ? (string) fread($this->file, $entry['name']) : '';
            fseek($this->file, $entry['extra'] + $entry['comment'], SEEK_CUR);
            if (!mb_check_encoding($name, 'UTF-8')) {        // old Windows programs
                $name = mb_convert_encoding($name, 'UTF-8', 'CP850');
            }
            $this->entries[] = ['name' => $name] + $entry;
        }
        $this->numFiles = count($this->entries);
        return true;
    }

    public function getNameIndex(int $index): string|false
    {
        return $this->entries[$index]['name'] ?? false;
    }

    /** The whole content of one file; false if it is damaged. For small files. */
    public function getFromIndex(int $index): string|false
    {
        $in = $this->getStreamIndex($index);
        if (!$in) {
            return false;
        }
        $size = $this->entries[$index]['size'];
        $data = $size > 0 ? (string) @stream_get_contents($in, $size) : '';
        fclose($in);
        return strlen($data) === $size && crc32($data) === $this->entries[$index]['crc'] ? $data : false;
    }

    /** @return array{name: string, index: int, crc: int, size: int, comp_size: int, comp_method: int, encryption_method: int}|false */
    public function statIndex(int $index): array|false
    {
        $entry = $this->entries[$index] ?? null;
        return $entry === null ? false : [
            'name'              => $entry['name'],
            'index'             => $index,
            'crc'               => $entry['crc'],
            'size'              => $entry['size'],
            'comp_size'         => $entry['comp_size'],
            'comp_method'       => $entry['method'],
            'encryption_method' => $entry['flags'] & 1,
        ];
    }

    public function getExternalAttributesIndex(int $index, ?int &$system, ?int &$attributes): bool
    {
        $entry      = $this->entries[$index] ?? null;
        $system     = $entry === null ? null : $entry['made'] >> 8;
        $attributes = $entry['attributes'] ?? null;
        return $entry !== null;
    }

    /**
     * The content of one file. Unlike ZipArchive's, the stream does not end
     * with the file: read no more than its size.
     *
     * @return resource|false
     */
    public function getStreamIndex(int $index)
    {
        $entry = $this->entries[$index] ?? null;
        if ($entry === null || !in_array($entry['method'], [self::CM_STORE, self::CM_DEFLATE], true)) {
            return false;
        }
        $in = @fopen(stream_get_meta_data($this->file)['uri'], 'rb');
        if (!$in) {
            return false;
        }
        fseek($in, $entry['offset']);
        $head = (string) fread($in, 30);
        if (strlen($head) !== 30 || !str_starts_with($head, "PK\x03\x04")) {
            fclose($in);
            return false;
        }
        $length = unpack('vname/vextra', substr($head, 26));
        fseek($in, $length['name'] + $length['extra'], SEEK_CUR);
        if ($entry['method'] === self::CM_DEFLATE && !stream_filter_append($in, 'zlib.inflate', STREAM_FILTER_READ)) {
            fclose($in);
            return false;
        }
        return $in;
    }

    // ── Writing ─────────────────────────────────────────────────────────────

    /** The file is read in close(), as with ZipArchive. */
    public function addFile(string $file, string $name, int $start = 0, int $length = 0, int $flags = 0): bool
    {
        $this->added[]  = ['file' => $file, 'name' => $name, 'method' => self::CM_DEFLATE];
        $this->numFiles = count($this->added);
        return is_file($file);
    }

    public function setCompressionIndex(int $index, int $method): bool
    {
        $this->added[$index]['method'] = $method;
        return true;
    }

    /** Write what was added. False if a file cannot be read or the disk is full. */
    public function close(): bool
    {
        if ($this->file === null) {
            return false;
        }
        $ok = true;
        if ($this->writing) {
            $directory = '';
            foreach ($this->added as $add) {
                $entry = $this->write($add);
                if ($entry === null) {
                    $ok = false;
                    break;
                }
                $directory .= $entry;
            }
            $count = count($this->added);
            $ok    = $ok && $this->put($directory . "PK\x05\x06" . pack('vvvvVVv', 0, 0, $count, $count, strlen($directory), ftell($this->file), 0));
        }
        $ok = fclose($this->file) && $ok;
        $this->file = null;
        return $ok;
    }

    /** One file; returns its entry for the directory. */
    private function write(array $add): ?string
    {
        $in = @fopen($add['file'], 'rb');
        if (!$in) {
            return null;
        }
        $offset = (int) ftell($this->file);
        $time   = getdate((int) filemtime($add['file']));
        $head   = fn (int $crc, int $packed, int $size): string => pack(
            'vvvvvVVVvv',
            20,
            self::FL_ENC_UTF_8,
            $add['method'],
            $time['hours'] << 11 | $time['minutes'] << 5 | $time['seconds'] >> 1,
            max(0, $time['year'] - 1980) << 9 | $time['mon'] << 5 | $time['mday'],
            $crc,
            $packed,
            $size,
            strlen($add['name']),
            0
        );
        $ok     = $this->put("PK\x03\x04" . $head(0, 0, 0) . $add['name']);
        $begin  = (int) ftell($this->file);
        $size   = 0;
        $hash   = hash_init('crc32b');
        $packer = $add['method'] === self::CM_DEFLATE ? deflate_init(ZLIB_ENCODING_RAW) : null;
        while ($ok && !feof($in)) {
            $data = fread($in, self::PIECE);
            if ($data === false) {
                $ok = false;
                break;
            }
            $size += strlen($data);
            hash_update($hash, $data);
            $ok = $this->put($packer ? (string) deflate_add($packer, $data, ZLIB_NO_FLUSH) : $data);
        }
        fclose($in);
        $ok   = $ok && (!$packer || $this->put((string) deflate_add($packer, '', ZLIB_FINISH)));
        $end  = (int) ftell($this->file);
        // now that checksum and size are known, complete the header
        $head = $head((int) hexdec(hash_final($hash)), $end - $begin, $size);
        fseek($this->file, $offset);
        $ok   = $ok && $this->put("PK\x03\x04" . $head);
        fseek($this->file, $end);
        return $ok ? "PK\x01\x02" . pack('v', 20) . $head . pack('vvvVV', 0, 0, 0, 0, $offset) . $add['name'] : null;
    }

    private function put(string $data): bool
    {
        return @fwrite($this->file, $data) === strlen($data);
    }
}
