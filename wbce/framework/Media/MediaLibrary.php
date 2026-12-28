<?php
/**
 * framework/Media/MediaLibrary.php — class MediaLibrary
 *
 * Files and folders below media/, with rights, home folders and module folders.
 * For modules: yes — moduleFolder() creates and marks a module's own folder.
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
 * The files below the media directory, as one user may see them.
 *
 * The file system is the only source: nothing is stored in the database, a file
 * uploaded by FTP is simply there. Everything that shows or changes media files
 * goes through this class, so rights, the home folder and the protection of
 * module folders are decided in one place.
 *
 *   $lib = MediaLibrary::forUser($admin);
 *   $lib->browse('bilder/team', ['sort' => 'new']);
 *   $lib->may('delete', 'bilder/team');
 *
 * Paths are relative to the media directory, with "/" and without a leading
 * slash; '' is the media directory itself. A path that leaves the media
 * directory or the user's home folder does not exist for this class.
 *
 * Module folders: a file named .dirinfo marks a folder (and everything below
 * it) as belonging to a module. It can only take rights away, and it does so
 * for administrators too, unless it says otherwise — the module manages these
 * files itself:
 *
 *   owner = "my_module"       ; directory of the module
 *   allow = "view"            ; view, upload, rename, delete, create
 *   label = "My Pictures"     ; optional, else the name of the module
 *   full_access = "admin"     ; optional: "superadmin" or "admin", see FULL_ACCESS
 *
 * Hidden folders: any folder may have these lines, with or without the above.
 * It is then there for the SuperAdmin (user 1) only, with everything in it. This
 * keeps the lists tidy, it protects nothing: the files still have their addresses.
 *
 *   hidden = "true"
 *   note = "Old photos"       ; optional: why
 *
 * The SuperAdmin sets this with setUp(). "changed" lists the lines of a module's
 * marker that were changed there; claimFolder() leaves them alone.
 *
 * A module gets its folders with moduleFolder(), which creates and marks them.
 */
final class MediaLibrary
{
    /** The file that marks a module folder. */
    public const MARKER = '.dirinfo';

    /** What the name of an image's original ends with, see originalPath(). */
    public const ORIGINAL = '__original';

    public const RIGHTS = ['view', 'upload', 'rename', 'delete', 'create'];

    /**
     * Who a marker does not bind if it names them in "full_access": user 1, or
     * everyone in the administrators group (and user 1).
     */
    public const FULL_ACCESS = ['superadmin', 'admin'];

    public const SORTS = ['name', 'za', 'new', 'old', 'big', 'small', 'type'];

    /** Extensions the browser can show as an image. */
    private const IMAGES = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp', 'svg'];

    /** Files the core itself puts into the media directory. */
    private const OWN_FILES = ['index.php', 'wbce_access_check.xml'];

    /** Unlisted files that may vanish together with their folder. */
    private const LITTER = ['index.php', '.htaccess', '.gitkeep', '.ds_store', 'thumbs.db', 'desktop.ini'];

    /**
     * Never stored, whatever the setting "rename_files_on_upload" says: files a
     * web server may run or read as its configuration.
     */
    private const NEVER = 'ph(p\d*|tml?|ps|ar|t)|cgi|fcgi|pl|py|rb|sh|jsp|jspx|asp|aspx|ashx|asmx|cer|cfm|shtml|stm|config|htaccess|htpasswd';

    /** For createFolders(): folders inside each other, folders at once. */
    private const MAX_DEPTH = 20;
    private const MAX_FOLDERS = 5000;

    /** The media directory, canonical; '' if it does not exist. */
    private string $media;

    /** The user's root (media directory or home folder); null = no access. */
    private ?string $root = null;

    /** Module that works in its own folder; its marker does not bind it. */
    private string $module = '';

    /** That folder's first part if it starts with a dot (".my_module"), else ''. */
    private string $hidden = '';

    /** @var array<string, array> folder => what the marker in exactly this folder says, see infoIn() */
    private array $markers = [];

    /**
     * @param string       $homeFolder  as stored in {TP}users, '' = the whole media directory
     * @param list<string> $rights      subset of RIGHTS
     * @param string|null  $mediaDir    another media directory (tests)
     * @param string       $role        one of FULL_ACCESS if the user is one, else ''
     */
    public function __construct(
        string $homeFolder = '',
        private array $rights = self::RIGHTS,
        ?string $mediaDir = null,
        private string $role = ''
    ) {
        $real        = realpath($mediaDir ?? WB_PATH . MEDIA_DIRECTORY);
        $this->media = $real === false ? '' : rtrim(str_replace('\\', '/', $real), '/');
        if ($this->media === '') {
            return;
        }
        if (trim($homeFolder, '/\\') === '') {
            $this->root = $this->media;
            return;
        }
        // A home folder that is gone or leads elsewhere: no access at all,
        // never the wider media directory instead.
        $home = $this->locate($homeFolder, $this->media);
        if ($home !== null && $home !== $this->media && is_dir($home)) {
            $this->root = $home;
        }
    }

    /** The library with the rights and the home folder of the logged-in user. */
    public static function forUser(Admin $admin): self
    {
        $rights = array_values(array_filter(
            self::RIGHTS,
            static fn (string $right): bool => $admin->get_permission('media_' . $right)
        ));
        $role = $admin->isSuperAdmin() ? 'superadmin' : ($admin->isAdmin() ? 'admin' : '');
        return new self((string) $admin->get_home_folder(), $rights, null, $role);
    }

    /** Whether the user is an administrator. */
    public function isAdmin(): bool
    {
        return $this->role !== '';
    }

    /** Whether the user is the SuperAdmin (user 1), the only one who sees hidden folders. */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * The library for a module at work in its own folder, which is created and
     * marked if needed (moduleFolder()). No access outside of it; the rights of
     * the user are not asked, that is up to the caller. Null if there is no
     * such folder and it cannot be created.
     *
     * @param string $fullAccess for a new marker, see moduleFolder()
     */
    public static function forModule(string $folder, string $owner, ?string $mediaDir = null, string $fullAccess = ''): ?self
    {
        if ($owner === '' || self::moduleFolder($folder, $owner, [], $mediaDir, $fullAccess) === null) {
            return null;
        }
        $library = new self('', self::RIGHTS, $mediaDir);
        $first   = self::ownPath($folder, $mediaDir)[1][0] ?? '';
        $library->hidden = str_starts_with($first, '.') ? $first : '';
        $library->module = $owner;
        $library->root   = $library->locate($folder, $library->media);
        return $library->root === null || $library->root === $library->media ? null : $library;
    }

    /**
     * Whether the media page still belongs to elFinder. While the module's
     * folder is there it does; remove or rename the folder, and the media
     * library takes over.
     */
    public static function elfinderInstalled(): bool
    {
        return is_dir(WB_PATH . '/modules/elfinder');
    }

    // ── Paths ───────────────────────────────────────────────────────────────

    /** The user's top folder as a path, null if there is none to show. */
    public function home(): ?string
    {
        return $this->root === null ? null : $this->relative($this->root);
    }

    /** The canonical path of an existing folder, null if this user has none there. */
    public function folder(string $path): ?string
    {
        $full = $this->resolve($path);
        return $full !== null && is_dir($full) ? $this->relative($full) : null;
    }

    /** One file as an entry (see browse()), null if this user has none there. */
    public function file(string $path): ?array
    {
        $full = $this->resolve($path);
        if ($full === null || !is_file($full) || !self::isListed(basename($full), false)) {
            return null;
        }
        return $this->entry($full, false);
    }

    /** Absolute path of a folder or file, null if this user has none there. */
    public function absolute(string $path): ?string
    {
        $full = $this->resolve($path);
        return $full !== null && ($full === $this->root || self::isListed(basename($full), is_dir($full)))
            ? $full
            : null;
    }

    /** Address of a file or folder for the browser. */
    public static function url(string $path): string
    {
        return WB_URL . MEDIA_DIRECTORY . '/' . implode('/', array_map('rawurlencode', explode('/', $path)));
    }

    /**
     * The path that belongs to an address of a media file, whatever the host:
     * the opposite of url(). Null for an address outside the media directory.
     * Says nothing about whether the file exists or the user may see it.
     */
    public static function pathOf(string $url): ?string
    {
        $path = rawurldecode((string) parse_url(trim($url), PHP_URL_PATH));
        foreach ([(string) parse_url(WB_URL, PHP_URL_PATH) . MEDIA_DIRECTORY . '/', ltrim(MEDIA_DIRECTORY, '/') . '/'] as $base) {
            if (str_starts_with($path, $base)) {
                return trim(substr($path, strlen($base)), '/');
            }
        }
        return null;
    }

    /**
     * Where the original of an image is kept, if it is: foto.webp has
     * foto__original.webp beside it. See MediaUploadArea, option "original".
     */
    public static function originalPath(string $path): string
    {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        return $ext === ''
            ? $path . self::ORIGINAL
            : substr($path, 0, -strlen($ext) - 1) . self::ORIGINAL . '.' . $ext;
    }

    /** The image this file is the original of, null if there is none. */
    public function originalOf(string $path): ?string
    {
        $image = preg_replace('/(?<=[^\/])' . self::ORIGINAL . '(?=\.[^.\/]+$)/', '', $path, 1, $found);
        return $found ? $this->file((string) $image)['path'] ?? null : null;
    }

    // ── Rights and module folders ───────────────────────────────────────────

    /** Whether the user may do $right in this folder (or to a file in it). */
    public function may(string $right, string $path = ''): bool
    {
        if ($this->root === null || !in_array($right, $this->rights, true)) {
            return false;
        }
        $module = $this->moduleOf($path);
        return $module === null || $right === 'view' || $module['full'] || in_array($right, $module['allow'], true)
            || ($this->module !== '' && $module['owner'] === $this->module);
    }

    /**
     * The module a folder or file belongs to: the nearest .dirinfo at or above
     * it, null if there is none.
     *
     * @return array{owner: string, label: string, allow: list<string>, full: bool, folder: string}|null
     *         full: this user may do everything there, whatever "allow" says
     */
    public function moduleOf(string $path): ?array
    {
        $path = trim(str_replace('\\', '/', $path), '/');
        while (true) {
            $marker = $this->markerIn($path);
            if ($marker !== null) {
                return $marker;
            }
            if ($path === '') {
                return null;
            }
            $path = str_contains($path, '/') ? substr($path, 0, (int) strrpos($path, '/')) : '';
        }
    }

    /**
     * The absolute path of a module's own folder, without a slash at the end;
     * null if it cannot be created. Use it instead of mkdir(), whenever the
     * module needs the folder: on install, for a new section, before an upload.
     *
     *   $dir = MediaLibrary::moduleFolder("my_module/$sectionId", 'my_module');
     *
     * What is missing is created, and the first folder of the path is marked as
     * the module's (.dirinfo). A marker that is there already stays as it is, so
     * an administrator may change "allow" in it.
     *
     * If the first folder starts with a dot (".my_module/$sectionId"), users never
     * see it: not in the media library and not in the picker.
     *
     * Only for folders whose files the module manages itself. A folder the user
     * chooses, or one with files the user picks from, must not be marked.
     *
     * @param string       $folder  below the media directory
     * @param string       $owner   directory name of the module
     * @param list<string> $allow   what users may still do besides viewing
     * @param string       $fullAccess who may do everything on and in the folder:
     *                              'superadmin' (user 1), 'admin' (administrators
     *                              group, user 1 included), '' = nobody
     * @throws InvalidArgumentException another value for $fullAccess
     */
    public static function moduleFolder(
        string $folder,
        string $owner,
        array $allow = [],
        ?string $mediaDir = null,
        string $fullAccess = ''
    ): ?string {
        self::checkFullAccess($fullAccess);
        $path = self::ownPath($folder, $mediaDir);
        if ($path === null) {
            return null;
        }
        [$media, $parts] = $path;
        $marker = $media . '/' . $parts[0] . '/' . self::MARKER;
        if ((!is_file($marker) || !self::isModules(self::readMarker($marker)))
            && !self::claimFolder($parts[0], $owner, '', $allow, $mediaDir, $fullAccess)) {
            return null;
        }
        $dir = $media . '/' . implode('/', $parts);
        return self::makeDir($dir) ? $dir : null;
    }

    /**
     * Mark a folder as belonging to a module, or change its marker; creates the
     * folder if needed. For the upgrade of a module that has folders already.
     * Like moduleFolder() it does not ask for the user's rights. What was set
     * with setUp() stays.
     *
     * @param string       $folder  below the media directory, e.g. 'my_module'
     * @param string       $owner   directory name of the module
     * @param string       $label   shown to the user instead of the module's name
     * @param list<string> $allow   what users may still do besides viewing
     * @param string       $fullAccess as with moduleFolder()
     * @throws InvalidArgumentException another value for $fullAccess
     */
    public static function claimFolder(
        string $folder,
        string $owner,
        string $label = '',
        array $allow = [],
        ?string $mediaDir = null,
        string $fullAccess = ''
    ): bool {
        self::checkFullAccess($fullAccess);
        $path = self::ownPath($folder, $mediaDir);
        if ($path === null) {
            return false;
        }
        $dir = $path[0] . '/' . implode('/', $path[1]);
        if (!self::makeDir($dir)) {
            return false;
        }
        $ini = ['owner' => $owner, 'allow' => self::allowed($allow)]
             + ($label !== '' ? ['label' => $label] : [])
             + ($fullAccess !== '' ? ['full_access' => $fullAccess] : []);
        $old = is_file($dir . '/' . self::MARKER) ? self::readMarker($dir . '/' . self::MARKER) : [];
        foreach (array_intersect(self::words($old['changed'] ?? ''), ['allow', 'label']) as $key) {
            unset($ini[$key]);
            $ini += array_intersect_key($old, [$key => 1]);
        }
        return self::writeMarker($dir, $ini + array_intersect_key($old, ['hidden' => 1, 'note' => 1, 'changed' => 1]));
    }

    // ── The marker file ─────────────────────────────────────────────────────

    /** @return array<string, string> its lines; [] if it is damaged */
    private static function readMarker(string $file): array
    {
        $ini = @parse_ini_string((string) @file_get_contents($file), false, INI_SCANNER_RAW) ?: [];
        return array_map('trim', array_filter($ini, 'is_string'));
    }

    /** @param array<string, string> $ini nothing left: no marker */
    private static function writeMarker(string $dir, array $ini): bool
    {
        $file = $dir . '/' . self::MARKER;
        if (!$ini) {
            return !is_file($file) || @unlink($file);
        }
        $text = '';
        foreach ($ini as $key => $value) {
            $value = trim((string) preg_replace('/[\x00-\x1F"\\\\]+/', ' ', $value));
            $text .= $key . ' = "' . $value . "\"\n";
        }
        return @file_put_contents($file, $text, LOCK_EX) !== false;
    }

    /**
     * Whether a marker makes the folder a module's. A damaged one does: it still
     * has to protect the files. One that only hides the folder does not.
     */
    private static function isModules(array $ini): bool
    {
        return isset($ini['owner']) || isset($ini['allow']) || !(isset($ini['hidden']) || isset($ini['note']));
    }

    /** @return list<string> */
    private static function words(string $list): array
    {
        return preg_split('/[\s,\/|]+/', strtolower($list), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    private static function allowed(array $rights): string
    {
        return implode(', ', array_unique(['view', ...array_intersect($rights, self::RIGHTS)]));
    }

    private static function checkFullAccess(string $value): void
    {
        if ($value !== '' && !in_array($value, self::FULL_ACCESS, true)) {
            throw new InvalidArgumentException('MediaLibrary: full access may be ' . implode(' or ', self::FULL_ACCESS) . ', not "' . $value . '"');
        }
    }

    /** @return array{string, list<string>}|null media directory and the folders of the path */
    private static function ownPath(string $folder, ?string $mediaDir): ?array
    {
        $media = realpath($mediaDir ?? WB_PATH . MEDIA_DIRECTORY);
        $parts = array_values(array_filter(
            explode('/', str_replace('\\', '/', $folder)),
            static fn (string $p): bool => $p !== '' && $p !== '.'
        ));
        // never the media directory itself, never outside of it; a dot only in
        // front of the first folder, which hides it from the users
        return $media === false || $parts === [] || preg_grep('/^\./', array_slice($parts, 1))
            || preg_match('/^\.(\W|$)/', $parts[0])
            ? null
            : [str_replace('\\', '/', $media), $parts];
    }

    private static function makeDir(string $dir): bool
    {
        // the second is_dir(): another request may have been faster
        return is_dir($dir) || @mkdir($dir, defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755, true) || is_dir($dir);
    }

    /** The name of an installed module, '' if there is none. */
    private static function moduleName(string $directory): string
    {
        $db = $GLOBALS['database'] ?? null;
        return $db instanceof Database && $directory !== ''
            ? (string) $db->fetchValue('SELECT `name` FROM `{TP}addons` WHERE `type` = ? AND `directory` = ?', ['module', $directory])
            : '';
    }

    /** The module marked in exactly this folder, see moduleOf(). */
    private function markerIn(string $path): ?array
    {
        return $this->infoIn($path)['module'];
    }

    /** @return array{module: ?array, hidden: bool, note: string} what the marker in exactly this folder says */
    private function infoIn(string $path): array
    {
        if (isset($this->markers[$path])) {
            return $this->markers[$path];
        }
        $file = $this->media . ($path === '' ? '' : '/' . $path) . '/' . self::MARKER;
        if ($this->media === '' || $path === '' || !is_file($file)) {
            return $this->markers[$path] = ['module' => null, 'hidden' => false, 'note' => ''];
        }
        $ini   = self::readMarker($file);
        $text  = static fn (string $key): string => $ini[$key] ?? '';
        $owner = $text('owner');

        return $this->markers[$path] = [
            'hidden' => filter_var($text('hidden'), FILTER_VALIDATE_BOOLEAN),
            'note'   => $text('note'),
            'module' => !self::isModules($ini) ? null : [
                'owner'  => $owner,
                'label'  => $text('label') ?: (self::moduleName($owner) ?: ($owner ?: basename($path))),
                'allow'  => self::words(self::allowed(self::words($text('allow')))),
                'full'   => match (strtolower($text('full_access'))) {
                    'superadmin' => $this->role === 'superadmin',
                    'admin'      => $this->role !== '',
                    default      => false,
                },
                'folder' => $path,
            ],
        ];
    }

    // ── Hidden folders and other settings of a folder ───────────────────────

    /**
     * The hidden folder a file or folder is in, or is itself; null if there is
     * none. Only the SuperAdmin gets to such a path at all.
     *
     * @return array{folder: string, note: string}|null
     */
    public function hiddenBy(string $path): ?array
    {
        $top = $this->root === null ? '' : $this->relative($this->root);
        for ($dir = trim($path, '/'); $dir !== '' && $dir !== $top; $dir = self::parentOf($dir)) {
            if ($this->infoIn($dir)['hidden']) {
                return ['folder' => $dir, 'note' => $this->infoIn($dir)['note']];
            }
        }
        return null;
    }

    /** Whether hidden folders are none for this user; a module sees all of its own. */
    private function overlooks(): bool
    {
        return !$this->isSuperAdmin() && $this->module === '';
    }

    /** Whether the user may use setUp() with this folder; only the SuperAdmin may. */
    public function maySetUp(string $path): bool
    {
        $full = $this->absolute($path);
        return $this->isSuperAdmin() && $full !== null && is_dir($full) && $full !== $this->root && $full !== $this->media;
    }

    /**
     * What setUp() can change, for its dialog; null if the user may not.
     *
     * @return array{path: string, hidden: bool, note: string, module: ?array}|null
     *         module: owner, label ('' = its own name) and allow, null if the folder
     *         is not marked as a module's
     */
    public function setupOf(string $path): ?array
    {
        if (!$this->maySetUp($path)) {
            return null;
        }
        $path   = (string) $this->folder($path);
        $info   = $this->infoIn($path);
        $module = $info['module'];
        return ['path' => $path, 'hidden' => $info['hidden'], 'note' => $info['note'], 'module' => $module === null ? null : [
            'owner' => $module['owner'],
            'label' => self::readMarker($this->media . '/' . $path . '/' . self::MARKER)['label'] ?? '',
            'allow' => $module['allow'],
        ]];
    }

    /**
     * Hide a folder or show it again; only for the SuperAdmin. In a module's
     * folder this also sets the label and what users may do.
     *
     * @param string            $note  why it is hidden; goes when it is shown again
     * @param list<string>|null $allow null = leave it
     * @param string|null       $label null = leave it, '' = the name of the module
     * @throws DomainException
     */
    public function setUp(string $path, bool $hidden, string $note = '', ?array $allow = null, ?string $label = null): void
    {
        $was = $this->setupOf($path) ?? throw new DomainException('ERR_RIGHTS');
        $dir = $this->media . '/' . $was['path'];
        $ini = is_file($dir . '/' . self::MARKER) ? self::readMarker($dir . '/' . self::MARKER) : [];
        if ($this->markerIn($was['path']) !== null) {
            $ini += ['owner' => '', 'allow' => 'view'];      // damaged: must go on protecting
        }
        if ($was['module'] !== null) {
            $changed = self::words($ini['changed'] ?? '');
            $label   = $label === null ? null : mb_substr(trim($label), 0, 100);
            if ($label !== null && $label !== $was['module']['label']) {
                $ini['label'] = $label;
                $changed[]    = 'label';
            }
            if ($allow !== null && self::allowed($allow) !== self::allowed($was['module']['allow'])) {
                $ini['allow'] = self::allowed($allow);
                $changed[]    = 'allow';
            }
            $ini['changed'] = implode(', ', array_unique($changed));
        }
        $ini['hidden'] = $hidden ? 'true' : '';
        $ini['note']   = $hidden ? mb_substr(trim(strtr($note, '"', "'")), 0, 300) : '';
        foreach (['label', 'changed', 'hidden', 'note'] as $key) {
            if (($ini[$key] ?? '') === '') {
                unset($ini[$key]);
            }
        }
        if (!self::writeMarker($dir, $ini)) {
            throw new DomainException('ERR_WRITE');
        }
        $this->markers = [];
    }

    // ── Reading ─────────────────────────────────────────────────────────────

    /**
     * The folder tree from the user's top folder down.
     *
     * @param list<string> $types only count files with these extensions, and
     *                            then subfolders included; [] = all files
     * @return array{path: string, name: string, count: int, module: ?array, children: list<array>}|null
     */
    public function tree(array $types = []): ?array
    {
        return $this->root === null ? null : $this->branch($this->root, $types);
    }

    /**
     * The types of all files the user can see.
     *
     * @return array<string, array{count: int, kind: string}> extension
     *         ('' = none) => how many files and what they are
     */
    public function types(): array
    {
        $types = [];
        foreach ($this->root === null ? [] : $this->filesBelow($this->root) as $file => $_) {
            $ext = self::extOf($file);
            $types[$ext] ??= ['count' => 0, 'kind' => self::kindOf($ext)];
            $types[$ext]['count']++;
        }
        ksort($types, SORT_STRING);
        return $types;
    }

    /**
     * The content of a folder. With a filter (q, from, until) the files of all
     * folders below it instead, and no folders.
     *
     * With types (extensions) the folders stay, but count the matching files
     * at any depth; files listed in "show" are there whatever their type.
     *
     * @param array{q?: string, from?: ?int, until?: ?int, sort?: string, types?: list<string>, show?: list<string>} $filter
     *        from/until: modification time, from included, until excluded
     * @return array{folders: list<array>, files: list<array>, size: int}|null
     *         null if this user has no such folder
     */
    public function browse(string $path, array $filter = []): ?array
    {
        $full = $this->resolve($path);
        if ($full === null || !is_dir($full)) {
            return null;
        }
        $q     = mb_strtolower(trim($filter['q'] ?? ''));
        $from  = $filter['from'] ?? null;
        $until = $filter['until'] ?? null;
        $deep  = $q !== '' || $from !== null || $until !== null;
        $types = $filter['types'] ?? [];
        $show  = $filter['show'] ?? [];

        $folders = $files = [];
        foreach ($deep ? $this->filesBelow($full) : $this->scan($full) as $item => $isDir) {
            if ($deep && $q !== '' && !str_contains(mb_strtolower(basename($item)), $q)) {
                continue;
            }
            if ($types && !$isDir && !in_array(self::extOf($item), $types, true) && !in_array($this->relative($item), $show, true)) {
                continue;
            }
            $entry = $this->entry($item, $isDir);
            if ($deep && (($from !== null && $entry['mtime'] < $from) || ($until !== null && $entry['mtime'] >= $until))) {
                continue;
            }
            if ($isDir) {
                $folders[] = $entry + [
                    'count'  => $types ? $this->countTypes($item, $types) : iterator_count($this->scan($item)),
                    'module' => $this->moduleOf($entry['path']),
                    'marked' => $this->markerIn($entry['path']) !== null,
                    'hidden' => $this->infoIn($entry['path'])['hidden'],
                    'note'   => $this->infoIn($entry['path'])['note'],
                ];
            } else {
                $files[] = $entry;
            }
        }

        $byName = self::nameOrder();
        $fromZ  = static fn ($a, $b) => $byName($b, $a);
        $sort   = $filter['sort'] ?? 'name';
        usort($folders, $sort === 'za' ? $fromZ : $byName);
        usort($files, match ($sort) {
            'za'    => $fromZ,
            'new'   => static fn ($a, $b) => $b['mtime'] <=> $a['mtime'] ?: $byName($a, $b),
            'old'   => static fn ($a, $b) => $a['mtime'] <=> $b['mtime'] ?: $byName($a, $b),
            'big'   => static fn ($a, $b) => $b['size'] <=> $a['size'] ?: $byName($a, $b),
            'small' => static fn ($a, $b) => $a['size'] <=> $b['size'] ?: $byName($a, $b),
            'type'  => static fn ($a, $b) => $a['ext'] <=> $b['ext'] ?: $byName($a, $b),
            default => $byName,
        });

        return ['folders' => $folders, 'files' => $files, 'size' => array_sum(array_column($files, 'size'))];
    }

    /**
     * What a folder holds in total, subfolders included.
     *
     * @param list<string> $types only files with these extensions; [] = all
     * @return array{files: int, size: int, latest: int, times: list<int>}|null
     */
    public function summary(string $path, array $types = []): ?array
    {
        $full = $this->resolve($path);
        if ($full === null || !is_dir($full)) {
            return null;
        }
        $size  = 0;
        $times = [];
        foreach ($this->filesBelow($full) as $file => $_) {
            if ($types && !in_array(self::extOf($file), $types, true)) {
                continue;
            }
            $size   += (int) @filesize($file);
            $times[] = (int) @filemtime($file);
        }
        return ['files' => count($times), 'size' => $size, 'latest' => $times ? max($times) : 0, 'times' => $times];
    }

    /**
     * Width and height as the browser shows the image (photos are turned as
     * their EXIF data says), null for anything else and for an SVG without a size.
     *
     * @return array{0: int, 1: int}|null
     */
    public function dimensions(array $entry): ?array
    {
        if ($entry['kind'] !== 'image') {
            return null;
        }
        $full = $this->media . '/' . $entry['path'];
        if ($entry['ext'] === 'svg') {
            return MediaSvg::size($full);
        }
        $info = @getimagesize($full);
        if (!$info || !$info[0] || !$info[1]) {
            return null;
        }
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($full);
            if (in_array((int) ($exif['Orientation'] ?? 1), [5, 6, 7, 8], true)) {
                return [$info[1], $info[0]];
            }
        }
        return [$info[0], $info[1]];
    }

    // ── Writing ─────────────────────────────────────────────────────────────
    // Errors are DomainExceptions; the message is a key of MEDIA_LIBRARY.

    /**
     * Create a folder and return its path.
     *
     * @throws DomainException
     */
    public function createFolder(string $parent, string $name): string
    {
        $dir = $this->writable('create', $parent);
        $new = $dir . '/' . self::cleanName($name, true);
        if (file_exists($new)) {
            throw new DomainException('ERR_EXISTS');
        }
        if (!@mkdir($new)) {
            throw new DomainException('ERR_WRITE');
        }
        change_mode($new);
        return $this->relative($new);
    }

    /**
     * The same, but if the name is taken the folder gets a number.
     *
     * @throws DomainException
     */
    public function createFreeFolder(string $parent, string $name): string
    {
        $name = substr(self::folderName($name), 0, 90);
        for ($i = 0; ; $i++) {
            try {
                return $this->createFolder($parent, $name . ($i ? '-' . $i : ''));
            } catch (DomainException $e) {
                if ($e->getMessage() !== 'ERR_EXISTS' || $i > 9999) {
                    throw $e;
                }
            }
        }
    }

    /**
     * Create a whole tree, for folders that are uploaded. The top folders are
     * always new ones; below them, names that differ only in case are one folder.
     *
     * @param list<string> $paths "Urlaub", "Urlaub/Strand"; what is above need not be named
     * @return array<string, string> path as given => path in the library
     * @throws DomainException
     */
    public function createFolders(string $parent, array $paths): array
    {
        $this->writable('create', $parent);
        $plan = [];
        foreach ($paths as $path) {
            $parts = explode('/', $path);
            if (count($parts) > self::MAX_DEPTH || count($plan) > self::MAX_FOLDERS) {
                throw new DomainException('ERR_FOLDERS');
            }
            // "..", hidden folders, empty names
            if (preg_match('#(^|/)\s*(\.|/|$)#', $path)) {
                throw new DomainException('ERR_NAME');
            }
            for ($i = 1; $i <= count($parts); $i++) {
                $plan[implode('/', array_slice($parts, 0, $i))] = true;
            }
        }
        $made = $known = [];
        foreach (array_keys($plan) as $path) {
            $path = (string) $path;                  // "2026" would be a number
            $up   = strrpos($path, '/');
            if ($up === false) {
                $made[$path] = $this->createFreeFolder($parent, $path);
                continue;
            }
            $dir = $made[substr($path, 0, $up)];
            $key = strtolower($dir . '/' . self::folderName(substr($path, $up + 1)));
            $made[$path] = $known[$key] ??= $this->createFolder($dir, self::folderName(substr($path, $up + 1)));
        }
        return $made;
    }

    /** A clean folder name; one without a usable character (日本) becomes "folder". */
    public static function folderName(string $name): string
    {
        try {
            return self::cleanName($name, true);
        } catch (DomainException) {
            return 'folder';
        }
    }

    /**
     * Move a received file into a folder and return its path. Never overwrites:
     * if the name is taken, the file becomes name-1, name-2, … An SVG is
     * cleaned of script first, see MediaSvg::prepare().
     *
     * @param string $source absolute path of the received file; it is moved
     * @throws DomainException
     */
    public function addFile(string $folder, string $name, string $source): string
    {
        $dir    = $this->writable('upload', $folder);
        $name   = self::cleanName($name);
        if (self::extOf($name) === 'svg') {
            MediaSvg::prepare($source);
        }
        $target = $this->reserve($dir, $name);
        if (!@rename($source, $target)) {
            @unlink($target);
            throw new DomainException('ERR_WRITE');
        }
        change_mode($target);
        clearstatcache(true, $target);
        return $this->relative($target);
    }

    /**
     * Whether the user may put another file in the place of this one: as with
     * deleting and uploading it again. Not if the file has an original beside it
     * (originalPath()), which would no longer belong to it.
     */
    public function mayReplace(string $path): bool
    {
        $entry = $this->file($path);
        return $entry !== null
            && $this->mayChange('delete', $entry['path'])
            && $this->may('upload', self::parentOf($entry['path']))
            && $this->absolute(self::originalPath($entry['path'])) === null;
    }

    /**
     * The file that has the name an upload would get, null if it is free.
     *
     * @throws DomainException as with checkUpload()
     */
    public function namesake(string $folder, string $name): ?array
    {
        $dir = $this->relative($this->writable('upload', $folder));
        return $this->file(ltrim($dir . '/' . self::cleanName($name), '/'));
    }

    /**
     * Put a file in the place of another one, which is lost (with a way back:
     * MediaTrash::replace()). The path stays, so nothing that uses the file has
     * to change.
     *
     * @param string $source absolute path of the new file; it is moved
     * @throws DomainException
     */
    public function replaceFile(string $path, string $source): void
    {
        $full = $this->changeable('delete', $path);
        $this->writable('upload', self::parentOf($this->relative($full)));
        if (self::extOf($full) === 'svg') {
            MediaSvg::prepare($source);
        }
        if (is_dir($full) || !@rename($source, $full)) {
            throw new DomainException('ERR_WRITE');
        }
        change_mode($full);
        clearstatcache(true, $full);
    }

    /**
     * Keep a file as the original of an image, see originalPath(). One that is
     * there already is replaced.
     *
     * @param string $source absolute path of the original; it is moved
     * @throws DomainException
     */
    public function keepOriginal(string $path, string $source): void
    {
        $full = $this->absolute($path);
        if ($full === null || is_dir($full)) {
            throw new DomainException('ERR_GONE');
        }
        $this->writable('upload', self::parentOf($this->relative($full)));
        $target = self::originalPath($full);
        if (!@rename($source, $target)) {
            throw new DomainException('ERR_WRITE');
        }
        change_mode($target);
        @touch($target, (int) @filemtime($full));    // same time: the image was not edited yet
        clearstatcache(true, $target);
    }

    /**
     * Whether a file of this name may be uploaded there; same errors as
     * addFile(), but before anything has been sent.
     *
     * @throws DomainException
     */
    public function checkUpload(string $folder, string $name): void
    {
        $this->writable('upload', $folder);
        self::cleanName($name);
    }

    /**
     * A name that is safe in the file system and in addresses: ä becomes ae,
     * spaces and brackets become -, the ending becomes lower case. A file whose
     * name has no usable character (日本.jpg) is called "file".
     *
     * @throws DomainException if nothing is left of it or the type is blocked
     */
    public static function cleanName(string $name, bool $isDir = false): string
    {
        $name = (string) preg_replace('/[\x00-\x1F\x7F]+/', '', $name);
        if (class_exists('Normalizer')) {            // macOS sends a + ¨ for ä
            $name = Normalizer::normalize($name) ?: $name;
        }
        // hidden files stay out; asked before the dot is gone
        if (!$isDir && str_starts_with(trim($name), '.')) {
            throw new DomainException('ERR_TYPE');
        }
        $clean = static fn (string $s): string => trim((string) preg_replace('/-{2,}/', '-', media_filename($s)), '-. ');
        if ($isDir) {
            $name = substr($clean($name), 0, 100);
            if ($name === '') {
                throw new DomainException('ERR_NAME');
            }
            return $name;
        }

        $name  = rtrim($name, '. ');
        $dot   = strrpos($name, '.');
        $ext   = $dot === false ? '' : strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '', substr($name, $dot + 1)));
        $parts = explode('.', $clean($dot === false ? $name : substr($name, 0, $dot)));
        // "x.php.jpg": some servers look at every ending, so inner ones go
        $stem  = $parts[0];
        foreach (array_slice($parts, 1) as $part) {
            $stem .= (preg_match('/^(' . self::NEVER . ')$/i', $part) ? '_' : '.') . $part;
        }
        $stem = substr(trim($stem, '-. '), 0, 120);
        if ($stem === '') {
            $stem = 'file';
        }
        $name = $stem . ($ext === '' ? '' : '.' . $ext);
        if (preg_match('/^(' . self::NEVER . ')$/i', $ext) || !self::isListed($name, false)) {
            throw new DomainException('ERR_TYPE');
        }
        return $name;
    }

    /**
     * Whether the user may change (rename, delete) this file or folder itself;
     * their own top folder and the media directory never.
     */
    public function mayChange(string $right, string $path): bool
    {
        $full = $this->absolute($path);
        return $full !== null && $full !== $this->root && $full !== $this->media
            && $this->may($right, $this->relative($full));
    }

    /**
     * A file or folder with everything in it: what a usage search has to look for.
     *
     * @return list<string>
     * @throws DomainException
     */
    public function contents(string $path): array
    {
        $full = $this->absolute($path);
        if ($full === null) {
            throw new DomainException('ERR_GONE');
        }
        $all = [$this->relative($full)];
        foreach (is_dir($full) ? $this->scan($full) : [] as $item => $isDir) {
            array_push($all, ...($isDir ? $this->contents($this->relative($item)) : [$this->relative($item)]));
        }
        return $all;
    }

    /**
     * Give a file or folder a new name and return its new path. A file keeps
     * its ending. Does not look for uses: ask MediaUsage first.
     *
     * In a module's folder the original of an image (originalPath()) goes along.
     *
     * @throws DomainException
     */
    public function rename(string $path, string $name): string
    {
        $full = $this->changeable('rename', $path);
        $dir  = is_dir($full);
        $ext  = $dir ? '' : pathinfo($full, PATHINFO_EXTENSION);
        if (trim($name) === '') {
            throw new DomainException('ERR_NAME');
        }
        $name = self::cleanName($ext === '' ? $name : $name . '.' . $ext, $dir);
        if ($ext !== '') {                           // .JPG stays .JPG
            $name = substr($name, 0, -strlen($ext)) . $ext;
        }
        $target = dirname($full) . '/' . $name;
        if ($target === $full) {
            return $this->relative($full);
        }
        // Foto → foto: "exists" on Windows and macOS, but it is the same file
        if (file_exists($target) && strcasecmp($target, $full) !== 0) {
            throw new DomainException('ERR_EXISTS');
        }
        $original = self::originalPath($full);
        $renamed  = self::originalPath($target);
        if ($dir || $this->moduleOf($this->relative($full)) === null) {
            $original = '';
        } elseif (file_exists($renamed) && strcasecmp($renamed, $original) !== 0) {
            throw new DomainException('ERR_EXISTS');     // the image would get a foreign original
        }
        $this->relocate($full, $target);
        if ($original !== '' && is_file($original)) {
            try {
                $this->relocate($original, $renamed);
            } catch (DomainException $e) {
                $this->relocate($target, $full);
                throw $e;
            }
        }
        return $this->relative($target);
    }

    /**
     * Move a file or folder into another folder and return its new path. If the
     * name is taken there it gets a number. Does not look for uses.
     *
     * @throws DomainException
     */
    public function move(string $path, string $folder): string
    {
        $full = $this->changeable('rename', $path);
        $dir  = $this->writable(is_dir($full) ? 'create' : 'upload', $folder);
        if ($dir === dirname($full)) {
            return $this->relative($full);
        }
        $this->refuseInside($full, $dir);
        $target = $this->freeName($dir, basename($full), is_dir($full));
        $this->relocate($full, $target);
        return $this->relative($target);
    }

    /**
     * Copy a file or folder into a folder and return the path of the copy.
     *
     * @throws DomainException
     */
    public function copy(string $path, string $folder): string
    {
        $full = $this->absolute($path);
        if ($full === null) {
            throw new DomainException('ERR_GONE');
        }
        $isDir = is_dir($full);
        $dir   = $this->writable('upload', $folder);
        if ($isDir) {
            $this->writable('create', $folder);
            $this->refuseInside($full, $dir);
        }
        $target = $this->freeName($dir, basename($full), $isDir);
        $this->duplicate($full, $target);
        return $this->relative($target);
    }

    /**
     * Delete a file, or a folder with everything in it, for good (with a way
     * back: MediaTrash). Does not look for uses.
     *
     * @throws DomainException
     */
    public function delete(string $path): void
    {
        $full = $this->changeable('delete', $path);
        if (!self::eraseTree($full)) {
            throw new DomainException('ERR_DELETE');
        }
        $this->markers = [];
    }

    // ── Trash and undo (MediaTrash) ─────────────────────────────────────────

    /**
     * Move a file or folder out of the media directory.
     *
     * @internal for MediaTrash
     * @param string $target absolute path that does not exist yet
     * @param bool   $copy   leave it where it is, too
     * @throws DomainException
     */
    public function release(string $path, string $target, bool $copy = false): void
    {
        $full = $this->changeable('delete', $path);
        if (!$copy) {
            $this->transfer($full, $target);
        } elseif (!self::copyTree($full, $target)) {
            self::eraseTree($target);
            throw new DomainException('ERR_WRITE');
        }
    }

    /**
     * The opposite: put it back under its former path and return the new one.
     * Missing folders are created again, a name that is taken gets a number.
     *
     * @internal for MediaTrash; $former must come from there, not from the browser
     * @throws DomainException
     */
    public function admit(string $source, string $former): string
    {
        $dir   = $this->nearest($former);
        $isDir = is_dir($source);
        if (!$this->mayRestore($former) || $dir === null) {
            throw new DomainException('ERR_RIGHTS');
        }
        if (!self::isListed(basename($former), $isDir)) {
            throw new DomainException('ERR_TYPE');   // blocked in the meantime
        }
        $missing = trim(substr(self::parentOf($former), strlen($this->relative($dir))), '/');
        foreach ($missing === '' ? [] : explode('/', $missing) as $name) {
            $dir .= '/' . $name;
            if (!@mkdir($dir)) {
                throw new DomainException('ERR_WRITE');
            }
            change_mode($dir);
        }
        $target = $this->freeName($dir, basename($former), $isDir);
        $this->transfer($source, $target);
        return $this->relative($target);
    }

    /**
     * Whether the user may put something back there: who may delete in the
     * folder. If the folder is gone too, the nearest one that is left counts.
     */
    public function mayRestore(string $former): bool
    {
        $dir = $this->nearest($former);
        return $dir !== null && $this->may('delete', $this->relative($dir));
    }

    /**
     * Undo rename() or move(): give an item back its former path.
     *
     * @internal $former must come from MediaTrash::moves(), not from the browser
     * @throws DomainException
     */
    public function moveBack(string $path, string $former): string
    {
        $full = $this->changeable('rename', $path);
        $dir  = $this->resolve(self::parentOf($former));
        if ($dir === null || !is_dir($dir)) {
            throw new DomainException('FOLDER_GONE');
        }
        if ($dir !== dirname($full)) {
            $this->writable(is_dir($full) ? 'create' : 'upload', self::parentOf($former));
            $this->refuseInside($full, $dir);
        }
        if (!self::isListed(basename($former), is_dir($full))) {
            throw new DomainException('ERR_TYPE');
        }
        $target = $dir . '/' . basename($former);
        if (file_exists($target) && strcasecmp($target, $full) !== 0) {
            throw new DomainException('ERR_EXISTS');
        }
        $this->relocate($full, $target);
        return $this->relative($target);
    }

    /** The folder a path was in, or the nearest one above it that still exists; absolute, null outside of the user's top folder. */
    private function nearest(string $path): ?string
    {
        if ($this->root === null || preg_match('#(^|/)\.#', $path)) {
            return null;
        }
        if ($this->overlooks() && $this->hiddenBy($path) !== null) {
            return null;                             // not the folder above it instead
        }
        do {
            $path = self::parentOf($path);
            $dir  = $this->resolve($path);
        } while (($dir === null || !is_dir($dir)) && $path !== '');
        return $dir !== null && is_dir($dir) ? $dir : null;
    }

    /** rename(), also between two disks, where PHP can only do it with files. */
    private function transfer(string $from, string $to): void
    {
        $there = @stat(dirname($to))['dev'] ?? null;
        if (!is_dir($from) || (@stat($from)['dev'] ?? null) === $there) {
            $this->relocate($from, $to);
            return;
        }
        if (!self::copyTree($from, $to)) {
            self::eraseTree($to);
            throw new DomainException('ERR_WRITE');
        }
        clearstatcache();
        $this->markers = [];
        if (!self::eraseTree($from)) {
            throw new DomainException('ERR_DELETE');
        }
    }

    /** Everything, markers and hidden files too. */
    private static function copyTree(string $from, string $to): bool
    {
        if (!is_dir($from)) {
            $ok = @copy($from, $to);
            $ok && @touch($to, (int) @filemtime($from));
            return $ok;
        }
        $ok = @mkdir($to);
        $ok && change_mode($to);
        foreach ($ok ? array_diff(@scandir($from) ?: [], ['.', '..']) : [] as $name) {
            $ok = $ok && self::copyTree($from . '/' . $name, $to . '/' . $name);
        }
        return $ok;
    }

    private static function parentOf(string $path): string
    {
        return str_contains($path, '/') ? substr($path, 0, (int) strrpos($path, '/')) : '';
    }

    /** The absolute path if the user may change it, and everything in it. */
    private function changeable(string $right, string $path): string
    {
        $full = $this->absolute($path);
        if ($full === null) {
            throw new DomainException('ERR_GONE');
        }
        if (!$this->mayChange($right, $path)) {
            throw new DomainException('ERR_RIGHTS');
        }
        if (is_dir($full)) {
            $this->refuseHidden($full);
        }
        return $full;
    }

    /**
     * A folder that holds a module's folder, or files the user cannot see here,
     * is not deleted, renamed or moved: nobody would know what is lost. Not so
     * a module's folder that is open to this user ("full_access").
     */
    private function refuseHidden(string $dir): void
    {
        foreach (@scandir($dir) ?: [] as $name) {
            if ($name === '.' || $name === '..') {
                continue;
            }
            $full = $dir . '/' . $name;
            if ($name === self::MARKER) {
                $here = $this->infoIn($this->relative($dir));
                if ($here['hidden'] && $this->overlooks()) {
                    throw new DomainException($this->isAdmin() ? 'ERR_HIDDEN_FOLDER' : 'ERR_HIDDEN');
                }
                if ($here['module'] === null) {
                    continue;
                }
                if ($this->moduleOf($this->relative($dir))['full'] ?? false) {
                    continue;
                }
                throw new DomainException('ERR_MODULE_INSIDE');
            }
            if (is_link($full)) {
                throw new DomainException('ERR_HIDDEN');
            }
            if (is_dir($full) && self::isListed($name, true)) {
                $this->refuseHidden($full);
            } elseif (is_dir($full) || (!self::isListed($name, false) && !in_array(strtolower($name), self::LITTER, true))) {
                throw new DomainException('ERR_HIDDEN');
            }
        }
    }

    private function refuseInside(string $what, string $dir): void
    {
        if ($dir === $what || str_starts_with($dir, $what . '/')) {
            throw new DomainException('ERR_INSIDE');
        }
    }

    private function freeName(string $dir, string $name, bool $isDir): string
    {
        if (!$isDir) {
            return $this->reserve($dir, $name);
        }
        for ($i = 0; file_exists($dir . '/' . $name . ($i ? '-' . $i : '')); $i++);
        return $dir . '/' . $name . ($i ? '-' . $i : '');
    }

    private function relocate(string $from, string $to): void
    {
        if (!@rename($from, $to)) {
            if (is_file($to) && filesize($to) === 0 && is_file($from)) {
                @unlink($to);                        // the reserved name
            }
            throw new DomainException('ERR_WRITE');
        }
        clearstatcache();
        $this->markers = [];
    }

    private function duplicate(string $from, string $to): void
    {
        if (!is_dir($from)) {
            if (!@copy($from, $to)) {
                @unlink($to);
                throw new DomainException('ERR_WRITE');
            }
            change_mode($to);
            return;
        }
        if (!@mkdir($to)) {
            throw new DomainException('ERR_WRITE');
        }
        change_mode($to);
        $info = $this->infoIn($this->relative($from));   // hidden stays hidden, but a copy is no module's
        if ($info['hidden']) {
            self::writeMarker($to, array_filter(['hidden' => 'true', 'note' => $info['note']]));
        }
        foreach ($this->scan($from) as $item => $_) {    // only what is listed: no marker
            $this->duplicate($item, $to . '/' . basename($item));
        }
        $this->markers = [];
    }

    /** @internal a file, or a folder with everything in it; follows no links */
    public static function eraseTree(string $full): bool
    {
        if (is_link($full) || !is_dir($full)) {
            return @unlink($full);
        }
        $ok = true;
        foreach (@scandir($full) ?: [] as $name) {
            if ($name !== '.' && $name !== '..') {
                $ok = self::eraseTree($full . '/' . $name) && $ok;
            }
        }
        return $ok && @rmdir($full);
    }

    /** The absolute folder if the user may do $right in it. */
    private function writable(string $right, string $folder): string
    {
        $dir = $this->resolve($folder);
        if ($dir === null || !is_dir($dir)) {
            throw new DomainException('FOLDER_GONE');
        }
        if (!$this->may($right, $this->relative($dir))) {
            throw new DomainException('ERR_RIGHTS');
        }
        return $dir;
    }

    /**
     * Create an empty file under the first free name. Creating it (mode x) is
     * what makes two uploads of the same name at the same time safe.
     */
    private function reserve(string $dir, string $name): string
    {
        $ext  = pathinfo($name, PATHINFO_EXTENSION);
        $stem = $ext === '' ? $name : substr($name, 0, -strlen($ext) - 1);
        for ($i = 0; $i < 10000; $i++) {
            $path   = $dir . '/' . $stem . ($i ? '-' . $i : '') . ($ext === '' ? '' : '.' . $ext);
            $handle = file_exists($path) ? false : @fopen($path, 'x');
            if ($handle) {
                fclose($handle);
                return $path;
            }
            if (!file_exists($path)) {               // not taken: not writable
                break;
            }
        }
        throw new DomainException('ERR_WRITE');
    }

    // ── Internals ───────────────────────────────────────────────────────────

    /** Whether a name shows up at all: no dot files, no blocked types. */
    private static function isListed(string $name, bool $isDir): bool
    {
        if ($name === '' || $name[0] === '.') {
            return false;
        }
        if ($isDir) {
            return true;
        }
        if (in_array(strtolower($name), self::OWN_FILES, true)) {
            return false;
        }
        // The setting is a list whose entries may be regex fragments ("ph.*?")
        $blocked = defined('RENAME_FILES_ON_UPLOAD') ? trim((string) RENAME_FILES_ON_UPLOAD, ', ') : '';
        return $blocked === ''
            || !preg_match('/\.(' . str_replace([',', ' ', '/'], ['|', '', '\/'], $blocked) . ')$/i', $name);
    }

    /** Resolve a requested path below the user's root. */
    private function resolve(string $path): ?string
    {
        if ($this->root === null) {
            return null;
        }
        $full = $this->locate($path, $this->media);
        if ($full === null || ($full !== $this->root && !str_starts_with($full, $this->root . '/'))) {
            return null;
        }
        return $this->overlooks() && $this->hiddenBy($this->relative($full)) !== null ? null : $full;
    }

    /** Canonical absolute path below $base; null for "..", dot names and missing paths. */
    private function locate(string $path, string $base): ?string
    {
        $path = trim(str_replace('\\', '/', $path), '/');
        if ($path === '') {
            return $base;
        }
        // "..", and nothing hidden can be reached by its name either; only a
        // module gets into its own hidden folder
        $visible = $this->hidden !== '' && str_starts_with($path . '/', $this->hidden . '/')
            ? substr($path, strlen($this->hidden) + 1)
            : $path;
        if (preg_match('#(^|/)\.|[\x00-\x1F]#', $visible)) {
            return null;
        }
        $full = wbceSafeRelativePath($base, $path);
        return $full === null ? null : str_replace('\\', '/', $full);
    }

    private function relative(string $full): string
    {
        return ltrim(substr($full, strlen($this->media)), '/');
    }

    /** @return Generator<string, bool> absolute path => is it a folder */
    private function scan(string $dir): Generator
    {
        foreach (@scandir($dir, SCANDIR_SORT_NONE) ?: [] as $name) {
            $full  = $dir . '/' . $name;
            $isDir = is_dir($full);
            // linked folders could lead out of the media directory or in circles
            if (!self::isListed($name, $isDir) || ($isDir && is_link($full))
                || ($isDir && $this->overlooks() && $this->infoIn($this->relative($full))['hidden'])) {
                continue;
            }
            yield $full => $isDir;
        }
    }

    /** @return Generator<string, bool> every file at any depth */
    private function filesBelow(string $dir): Generator
    {
        foreach ($this->scan($dir) as $full => $isDir) {
            if ($isDir) {
                yield from $this->filesBelow($full);
            } else {
                yield $full => false;
            }
        }
    }

    private function countTypes(string $dir, array $types): int
    {
        $count = 0;
        foreach ($this->filesBelow($dir) as $file => $_) {
            $count += (int) in_array(self::extOf($file), $types, true);
        }
        return $count;
    }

    private function branch(string $dir, array $types): array
    {
        $path     = $this->relative($dir);
        $count    = 0;
        $children = [];
        foreach ($this->scan($dir) as $full => $isDir) {
            if ($isDir) {
                $children[] = $child = $this->branch($full, $types);
                $count     += $types ? $child['count'] : 0;
            } elseif (!$types || in_array(self::extOf($full), $types, true)) {
                $count++;
            }
        }
        usort($children, self::nameOrder());

        return [
            'path'     => $path,
            'name'     => basename($dir),
            'count'    => $count,
            'module'   => $this->moduleOf($path),
            'marked'   => $this->markerIn($path) !== null,
            'hidden'   => $dir !== $this->root && $this->infoIn($path)['hidden'],
            'note'     => $this->infoIn($path)['note'],
            'upload'   => $this->may('upload', $path),
            'create'   => $this->may('create', $path),
            'children' => $children,
        ];
    }

    /** @return array{path: string, name: string, stem: string, ext: string, kind: string, size: int, mtime: int} */
    private function entry(string $full, bool $isDir): array
    {
        $name = basename($full);
        $ext  = $isDir ? '' : self::extOf($name);
        return [
            'path'  => $this->relative($full),
            'name'  => $name,
            'stem'  => $ext === '' ? $name : substr($name, 0, -strlen($ext) - 1),
            'ext'   => $ext,
            'kind'  => $isDir ? 'folder' : self::kindOf($ext),
            'size'  => $isDir ? 0 : (int) @filesize($full),
            'mtime' => (int) @filemtime($full),
        ];
    }

    private static function extOf(string $file): string
    {
        return strtolower(pathinfo($file, PATHINFO_EXTENSION));
    }

    private static function kindOf(string $ext): string
    {
        return match (true) {
            in_array($ext, self::IMAGES, true)                                           => 'image',
            in_array($ext, ['mp4', 'webm', 'mov', 'avi', 'mkv', 'm4v', 'ogv'], true)     => 'video',
            in_array($ext, ['mp3', 'wav', 'ogg', 'm4a', 'flac', 'aac'], true)            => 'audio',
            in_array($ext, ['zip', 'rar', '7z', 'gz', 'tar', 'tgz'], true)               => 'archive',
            $ext === 'pdf'                                                              => 'pdf',
            in_array($ext, ['doc', 'docx', 'odt', 'rtf'], true)                          => 'word',
            in_array($ext, ['xls', 'xlsx', 'ods', 'csv'], true)                          => 'excel',
            in_array($ext, ['ppt', 'pptx', 'odp'], true)                                 => 'powerpoint',
            in_array($ext, ['txt', 'md', 'log', 'ini'], true)                            => 'text',
            default                                                                     => 'file',
        };
    }

    /** Sort by name like a person would: foto-2 before foto-10, ä next to a. */
    private static function nameOrder(): Closure
    {
        static $order = null;
        if ($order === null) {
            $collator = class_exists('Collator') ? Collator::create(defined('LANGUAGE') ? strtolower(LANGUAGE) : 'en') : null;
            $collator?->setAttribute(Collator::NUMERIC_COLLATION, Collator::ON);
            $order = $collator
                ? static fn (array $a, array $b): int => (int) $collator->compare($a['name'], $b['name'])
                : static fn (array $a, array $b): int => strnatcasecmp($a['name'], $b['name']);
        }
        return $order;
    }
}
