<?php
/**
 * framework/Media/MediaTrash.php — class MediaTrash
 *
 * The trash of the media library, and what is needed to undo a step.
 * For modules: optional — to delete something the user may want back.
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
 * Keeps deleted files and folders until they are restored, deleted for good or
 * too old.
 *
 *   $trash = new MediaTrash($library, session_id());
 *   $id    = $trash->put('bilder/foto.jpg');
 *   $path  = $trash->restore($id);
 *   $id    = $trash->replace('bilder/foto.jpg', $file);   // the old foto.jpg is kept
 *   $path  = $trash->revert($id);                         // and is foto.jpg again
 *
 * One folder per item in var/media_trash/, which the web server does not hand
 * out: "item" (the file or folder, without its name) and "info.json" (where it
 * came from). No table: what is in the folder is in the trash.
 *
 * Who sees what is decided by MediaLibrary: an item is there for everyone who
 * may delete in the folder it came from.
 *
 * Settings (MediaConfig): "trash" (off: files are deleted at once, and no step
 * can be undone) and "trash_days" (0: until someone empties the trash).
 */
final class MediaTrash
{
    /** Seconds a step can be undone, and an unfinished item is left alone. */
    private const STALE = 86400;

    private string $dir;

    /**
     * @param string  $owner whose steps they are; nobody else can undo them
     * @param ?string $dir   another place (tests)
     */
    public function __construct(
        private MediaLibrary $library,
        private string $owner = '',
        ?string $dir = null
    ) {
        $this->dir = $dir ?? WB_PATH . '/var/media_trash';
    }

    /** Whether deleted files go into the trash, and steps can be undone. */
    public static function enabled(): bool
    {
        return MediaConfig::get('trash');
    }

    /** Days until something is deleted for good, 0 = never. */
    public static function days(): int
    {
        return MediaConfig::get('trash_days');
    }

    /**
     * Move a file or folder into the trash. Does not look for uses.
     *
     * @param bool $copy leave it where it is, and put only a copy into the trash
     * @return string its key
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function put(string $path, bool $copy = false): string
    {
        $entry = $this->library->file($path);
        $sum   = $entry === null ? $this->library->summary($path) : null;
        if ($entry === null && $sum === null) {
            throw new DomainException('ERR_GONE');
        }
        $this->sweep();
        $key  = bin2hex(random_bytes(16));
        $home = $this->dir . '/' . $key;
        $info = [
            'path'  => $entry['path'] ?? $this->library->folder($path),
            'kind'  => $entry['kind'] ?? 'folder',
            'files' => $sum['files'] ?? 1,
            'size'  => $entry['size'] ?? $sum['size'] ?? 0,
            'time'  => time(),
            'hidden' => $this->library->hiddenBy($path) !== null,
        ];
        $json = json_encode($info);
        if ($json === false || !$this->makeDir($home) || @file_put_contents($home . '/info.json', $json) === false) {
            self::erase($home);
            throw new DomainException('ERR_TRASH');
        }
        try {
            $this->library->release($path, $home . '/item', $copy);
        } catch (DomainException $e) {
            if (!file_exists($home . '/item')) {
                self::erase($home);
            }
            throw $e->getMessage() === 'ERR_WRITE' ? new DomainException('ERR_TRASH') : $e;
        }
        return $key;
    }

    /**
     * Put an item back where it was and return its path. Missing folders are
     * created again; if the name is taken by now it gets a number.
     *
     * @throws DomainException
     */
    public function restore(string $key): string
    {
        $info = $this->info($key);
        if ($info === null) {
            throw new DomainException('ERR_GONE');
        }
        $path = $this->library->admit($this->dir . '/' . $key . '/item', $info['path']);
        self::erase($this->dir . '/' . $key);
        return $path;
    }

    /**
     * Put a file in the place of another one and keep the old one, if the trash
     * is on. The path stays, so uses need not be looked for.
     *
     * @param string $source absolute path of the new file; it is moved
     * @return string the key of the old one, '' if it is lost
     * @throws DomainException
     */
    public function replace(string $path, string $source): string
    {
        if (!$this->library->mayReplace($path)) {
            throw new DomainException('ERR_RIGHTS');
        }
        $key = self::enabled() ? $this->put($path, true) : '';
        try {
            $this->library->replaceFile($path, $source);
        } catch (DomainException $e) {
            $key === '' || self::erase($this->dir . '/' . $key);
            throw $e;
        }
        return $key;
    }

    /**
     * Undo replace(): the old file gets its place again, the one that is there
     * now goes into the trash.
     *
     * @throws DomainException
     */
    public function revert(string $key): string
    {
        $info = $this->info($key);
        if ($info === null || $info['kind'] === 'folder') {
            throw new DomainException('ERR_GONE');
        }
        if ($this->library->file($info['path']) !== null) {
            $this->put($info['path']);
        }
        return $this->restore($key);
    }

    /**
     * Delete an item for good.
     *
     * @throws DomainException
     */
    public function remove(string $key): void
    {
        if ($this->info($key) === null) {
            throw new DomainException('ERR_GONE');
        }
        if (!self::erase($this->dir . '/' . $key)) {
            throw new DomainException('ERR_DELETE');
        }
    }

    /**
     * What this user may restore, the latest first.
     *
     * @return list<array{key: string, path: string, kind: string, files: int, size: int, time: int}>
     */
    public function items(): array
    {
        $this->sweep();
        $items = [];
        foreach ($this->keys() as $key) {
            $info = $this->info($key);
            if ($info !== null) {
                $items[] = ['key' => $key] + $info;
            }
        }
        usort($items, static fn (array $a, array $b): int => $b['time'] <=> $a['time'] ?: strcmp($a['path'], $b['path']));
        return $items;
    }

    // ── Undoing a move or a new name ────────────────────────────────────────

    /**
     * Note where files were before they were moved or renamed. The former
     * names never come from the browser: they need not be names one could
     * choose today.
     *
     * @param array<string, string> $moves path now => path before
     * @return string key for moves()
     */
    public function note(array $moves): string
    {
        $key = bin2hex(random_bytes(16));
        return $this->makeDir($this->dir) && @file_put_contents($this->noteFile($key), (string) json_encode($moves)) !== false ? $key : '';
    }

    /**
     * What note() has kept for this owner, the last one first.
     *
     * @return array<string, string>
     */
    public function moves(string $key): array
    {
        $file  = $this->noteFile($key);
        $moves = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
        return is_array($moves) ? array_reverse($moves, true) : [];
    }

    public function forget(string $key): void
    {
        @unlink($this->noteFile($key));
    }

    private function noteFile(string $key): string
    {
        return $this->dir . '/' . hash('sha256', $this->owner . '|' . $key) . '.step';
    }

    // ── Internals ───────────────────────────────────────────────────────────

    /** An item, null if there is none for this user. */
    private function info(string $key): ?array
    {
        if (!preg_match('/^[0-9a-f]{32}$/', $key) || !file_exists($this->dir . '/' . $key . '/item')) {
            return null;
        }
        $info = json_decode((string) @file_get_contents($this->dir . '/' . $key . '/info.json'), true);
        return is_array($info) && is_string($info['path'] ?? null) && $this->library->mayRestore($info['path'])
            && (empty($info['hidden']) || $this->library->isSuperAdmin())     // came from a hidden folder
            ? $info + ['kind' => 'file', 'files' => 1, 'size' => 0, 'time' => 0]
            : null;
    }

    /** @return list<string> */
    private function keys(): array
    {
        return array_values(preg_grep('/^[0-9a-f]{32}$/', @scandir($this->dir) ?: []) ?: []);
    }

    /** Delete what is too old, whoever it belongs to. */
    private function sweep(): void
    {
        $days = self::days();
        foreach ($this->keys() as $key) {
            $home = $this->dir . '/' . $key;
            $info = json_decode((string) @file_get_contents($home . '/info.json'), true);
            $time = (int) ($info['time'] ?? 0) ?: (int) @filemtime($home);
            $left = !file_exists($home . '/item') && $time < time() - self::STALE;
            if ($left || ($days > 0 && $time < time() - $days * 86400)) {
                self::erase($home);
            }
        }
        foreach (glob($this->dir . '/*.step') ?: [] as $file) {
            if ((int) @filemtime($file) < time() - self::STALE) {
                @unlink($file);
            }
        }
    }

    private function makeDir(string $dir): bool
    {
        return is_dir($dir) || @mkdir($dir, defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755, true) || is_dir($dir);
    }

    private static function erase(string $dir): bool
    {
        return !file_exists($dir) || MediaLibrary::eraseTree($dir);
    }
}
