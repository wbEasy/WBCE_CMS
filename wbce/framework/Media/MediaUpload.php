<?php
/**
 * framework/Media/MediaUpload.php — class MediaUpload
 *
 * Receives files in pieces, whatever the server's upload limit.
 * For modules: only for an upload form of your own.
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
 * Receives files in pieces, so the server's upload limits do not matter and an
 * interrupted upload goes on where it stopped.
 *
 *   $upload = new MediaUpload($library, session_id());
 *   $upload->receive($id, $folder, $name, $offset, $total, $_FILES['chunk']);
 *
 * Pieces are collected in var/, which the web server does not hand out. Only
 * the complete file is moved into the media directory, by MediaLibrary.
 */
final class MediaUpload
{
    /** Largest piece; the server's limits may ask for smaller ones. */
    private const CHUNK = 4194304;

    /** Seconds until an abandoned upload is thrown away. */
    private const STALE = 86400;

    private string $dir;

    /** @param string $owner whose upload it is; nobody else can add to it */
    public function __construct(
        private MediaLibrary $library,
        private string $owner,
        ?string $dir = null
    ) {
        $this->dir = $dir ?? WB_PATH . '/var/media_uploads';
    }

    /** Size of the pieces the browser should send. */
    public static function chunkSize(): int
    {
        $limits = [self::CHUNK];
        foreach (['upload_max_filesize' => 0, 'post_max_size' => 65536] as $key => $reserve) {
            $bytes = self::bytes((string) ini_get($key));
            if ($bytes > 0) {
                $limits[] = max(65536, $bytes - $reserve);
            }
        }
        return min($limits);
    }

    /**
     * Take one piece.
     *
     * @param string $id     chosen by the browser, one per file
     * @param array  $piece  entry of $_FILES
     * @param (callable(string): string)|null $prepare gets the complete file before
     *               it goes into the media directory, may change it and returns
     *               the name to save it under
     * @param ?MediaTrash $replace put the file in the place of one with the same
     *               name, if the user may do that; the old one goes into this trash.
     *               Without it the new file gets a number.
     * @return array{path: ?string, offset: int, replaced?: true, trash?: string}
     *               path once the file is complete, before that the position the next
     *               piece has to start at; trash: key of the file that was replaced
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function receive(string $id, string $folder, string $name, int $offset, int $total, array $piece, ?callable $prepare = null, ?MediaTrash $replace = null): array
    {
        $this->library->checkUpload($folder, $name);
        $tmp = $piece['tmp_name'] ?? null;
        if (!is_string($tmp) || ($piece['error'] ?? null) !== UPLOAD_ERR_OK || !$this->isUpload($tmp)
            || $offset < 0 || $total < 0 || !preg_match('/^[\w-]{8,64}$/', $id)) {
            throw new DomainException('ERR_UPLOAD');
        }
        if (!is_dir($this->dir) && !@mkdir($this->dir, defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755, true) && !is_dir($this->dir)) {
            throw new DomainException('ERR_WRITE');
        }

        $part = $this->dir . '/' . hash('sha256', $this->owner . '|' . $id) . '.part';
        if ($offset === 0) {
            $this->sweep();
        }
        $file = @fopen($part, 'c');
        if (!$file) {
            throw new DomainException('ERR_WRITE');
        }
        try {
            flock($file, LOCK_EX);
            $have = (int) fstat($file)['size'];
            if ($offset === 0 && $have > 0) {
                ftruncate($file, 0);
                $have = 0;
            }
            if ($offset !== $have) {
                return ['path' => null, 'offset' => $have];   // go on from there
            }
            $size = (int) filesize($tmp);
            if ($have + $size > $total) {
                throw new DomainException('ERR_UPLOAD');
            }
            fseek($file, $have);
            $in   = fopen($tmp, 'rb');
            $done = $in ? stream_copy_to_stream($in, $file) : false;
            $in && fclose($in);
            if ($done !== $size || !fflush($file)) {          // disk full, quota
                ftruncate($file, 0);
                throw new DomainException('ERR_WRITE');
            }
            $have += $size;
        } finally {
            fclose($file);
        }

        if ($have < $total) {
            return ['path' => null, 'offset' => $have];
        }
        try {
            if ($prepare !== null) {
                $name = $prepare($part);
            }
            $old = $replace === null ? null : $this->library->namesake($folder, $name);
            if ($old !== null && $this->library->mayReplace($old['path'])) {
                return ['path' => $old['path'], 'offset' => $have, 'replaced' => true, 'trash' => $replace->replace($old['path'], $part)];
            }
            return ['path' => $this->library->addFile($folder, $name, $part), 'offset' => $have];
        } finally {
            if (is_file($part)) {
                @unlink($part);
            }
        }
    }

    /** Tests hand in ordinary files. */
    private function isUpload(string $tmp): bool
    {
        return is_uploaded_file($tmp) || (PHP_SAPI === 'cli' && is_file($tmp));
    }

    private function sweep(): void
    {
        foreach (glob($this->dir . '/*.part') ?: [] as $file) {
            if ((int) @filemtime($file) < time() - self::STALE) {
                @unlink($file);
            }
        }
    }

    private static function bytes(string $value): int
    {
        return (int) $value * match (strtolower(substr(trim($value), -1))) {
            'g' => 1 << 30, 'm' => 1 << 20, 'k' => 1 << 10, default => 1,
        };
    }
}
