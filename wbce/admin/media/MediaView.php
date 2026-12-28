<?php
declare(strict_types=1);
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

defined('WB_PATH') or die('No direct access');

/**
 * What the media library shows: reads the request, asks MediaLibrary and
 * prepares the values for the Twig templates (media*.twig).
 *
 * Folder, search and period are in the address of the page. How the user likes
 * to look at it (tiles or list, order, tile size, panel) is a cookie, written
 * by media.js — so the page arrives as it was left, without a flicker.
 *
 * @since 1.7.0
 */
final class MediaView
{
    /** Files per request; more follow while scrolling. */
    private const PAGE = 120;

    /** Tile width in px: smallest, largest, default. */
    private const TILE = [96, 260, 142];

    /** The same for the previews in the list. */
    private const ROW = [28, 160, 38];

    /**
     * What the browser can show by itself, besides images: extension => how.
     * Text opens in a new tab; the rest (avi, zip, docx) can only be downloaded.
     */
    private const SHOWS = [
        'mp4' => 'video', 'webm' => 'video', 'm4v' => 'video', 'mov' => 'video', 'ogv' => 'video',
        'mp3' => 'audio', 'wav' => 'audio', 'ogg' => 'audio', 'm4a' => 'audio', 'flac' => 'audio', 'aac' => 'audio',
        'pdf' => 'pdf',
    ];

    private const COOKIE = 'wbce_media';

    /** The folder shown last, for the picker; until the browser is closed. */
    private const LAST = 'wbce_media_dir';

    /** File types to show, "jpg,png"; "." stands for files without an ending. */
    private const TYPES = 'wbce_media_types';

    /** The groups of the type filter: language key => kinds of files. */
    private const GROUPS = [
        'KIND_IMAGES'   => ['image'],
        'KIND_VIDEO'    => ['video'],
        'KIND_AUDIO'    => ['audio'],
        'KIND_DOCS'     => ['pdf', 'word', 'excel', 'powerpoint', 'text'],
        'KIND_ARCHIVES' => ['archive'],
        'KIND_OTHER'    => ['file'],
    ];

    /** Files: Font Awesome; folders: media-icons.css */
    private const ICONS = [
        'folder' => 'folder', 'image' => 'file-image-o', 'video' => 'file-video-o', 'audio' => 'file-audio-o',
        'archive' => 'file-archive-o', 'pdf' => 'file-pdf-o', 'word' => 'file-word-o', 'excel' => 'file-excel-o',
        'powerpoint' => 'file-powerpoint-o', 'text' => 'file-text-o', 'file' => 'file-o',
    ];

    private MediaThumbs $thumbs;
    private MediaEditor $editor;
    private MediaArchive $archive;

    /**
     * @param array<string, list<string>> $homes home folders and whose they are
     *                                    (UserManager::homeFolderOwners())
     * @param bool                        $names whether the user may read the names
     */
    public function __construct(private MediaLibrary $library, private array $homes = [], private bool $names = false)
    {
        Lang::loadLanguage(__DIR__);
        $this->thumbs = new MediaThumbs($library);
        $this->editor = new MediaEditor($library);
        $this->archive = new MediaArchive($library);
    }

    /** For the logged-in user. Whose a home folder is, only those see who may see the users. */
    public static function forUser(Admin $admin): self
    {
        return new self(
            MediaLibrary::forUser($admin),
            (new UserManager())->homeFolderOwners(),
            $admin->isAdmin() || $admin->get_permission('users_view')
        );
    }

    /**
     * The whole page.
     *
     * @param bool $pick as the file picker: opens the folder of the file whose
     *                   address is in "select", else the folder shown last;
     *                   with "multiple" several files can be taken at once
     */
    public function page(array $get, bool $pick = false): array
    {
        $prefs = $this->prefs();
        $many  = $pick && !empty($get['multiple']);
        DateTimeFormat::relative(time());       // loads its script; the details arrive later, without one
        if ($pick) {
            $path = MediaLibrary::pathOf(is_string($get['select'] ?? null) ? $get['select'] : '');
            $file = $path === null ? null : $this->library->file($path);
            $last = is_string($_COOKIE[self::LAST] ?? null) ? $_COOKIE[self::LAST] : '';
            $get  = $file !== null
                ? ['dir' => str_contains($file['path'], '/') ? dirname($file['path']) : '', 'file' => $file['path'], 'show' => $file['path']]
                : ['dir' => $this->library->folder($last) ?? ''];
        }
        return $this->view($get) + [
            'pick'     => $pick,
            'many'     => $many,
            'typed'    => (bool) $this->types(),
            'tree'     => $this->tree()['node'],
            'sorts'    => MediaLibrary::SORTS,
            'formats'  => MediaEditor::formats(),
            'zip'      => $this->zips(),
            'trash'    => MediaTrash::enabled(),
            'fetch'    => $this->fetches(),
            'config'   => MediaConfig::all(),
            'can_fetch' => MediaFetch::available(),
            'can_zip'  => MediaArchive::available(),
            'crop_sizes' => MediaConfig::cropSizes(),
            'panel'    => $prefs['panel'],
            'folders_open' => $prefs['tree'],
            'tile'     => $prefs['tile'],
            'tile_min' => self::TILE[0],
            'tile_max' => self::TILE[1],
            'row'      => $prefs['row'],
            'row_min'  => self::ROW[0],
            'row_max'  => self::ROW[1],
            'admin'    => $this->library->isAdmin(),
            'js'       => [
                'browse'   => ADMIN_URL . '/media/browse.php',
                'page'     => ADMIN_URL . '/media/index.php',
                'action'   => ADMIN_URL . '/media/action.php',
                'chunk'    => MediaUpload::chunkSize(),
                'zip'      => $this->zips() ? ADMIN_URL . '/media/zip.php' : '',
                'fetch'    => L_('MEDIA_LIBRARY:DOWNLOAD_ZIP'),
                'packing'  => L_('MEDIA_LIBRARY:ZIP_PACKING'),
                'unpacking' => L_('MEDIA_LIBRARY:ZIP_UNPACKING'),
                'unzip'    => [
                    'menu'  => L_('MEDIA_LIBRARY:UNZIP'),
                    'title' => L_('MEDIA_LIBRARY:UNZIP_X'),
                    'none'  => L_('MEDIA_LIBRARY:UNZIP_NONE'),
                    'more'  => Ln_('MEDIA_LIBRARY:MORE_USES', 2),
                    'why'   => [
                        'SKIP_TYPE'    => L_('MEDIA_LIBRARY:SKIP_TYPE'),
                        'SKIP_HIDDEN'  => L_('MEDIA_LIBRARY:SKIP_HIDDEN'),
                        'SKIP_LINK'    => L_('MEDIA_LIBRARY:SKIP_LINK'),
                        'SKIP_DAMAGED' => L_('MEDIA_LIBRARY:SKIP_DAMAGED'),
                    ],
                ],
                'zipFailed' => L_('MEDIA_LIBRARY:ERR_ZIP_FAILED'),
                'cookie'   => self::COOKIE,
                'last'     => self::LAST,
                'types'    => self::TYPES,
                'pick'     => $pick,
                'many'     => $many,
                'select'   => $get['file'] ?? '',
                'take'     => L_('MEDIA_LIBRARY:' . ($many ? 'TAKE_MANY' : 'TAKE')),
                'path'     => (string) parse_url(ADMIN_URL . '/', PHP_URL_PATH),
                'media'    => MEDIA_DIRECTORY,
                'selected' => L_('MEDIA_LIBRARY:N_SELECTED'),
                'copied'   => L_('MEDIA_LIBRARY:PATH_COPIED'),
                'copiedUrl' => L_('MEDIA_LIBRARY:URL_COPIED'),
                'noPart'   => L_('MEDIA_LIBRARY:NOT_LOADED'),
                'open'     => L_('MEDIA_LIBRARY:OPEN'),
                'newTab'   => L_('MEDIA_LIBRARY:OPEN_ORIGINAL'),
                'copy'     => L_('MEDIA_LIBRARY:COPY_PATH'),
                'copyUrl'  => L_('MEDIA_LIBRARY:COPY_URL'),
                'download' => L_('MEDIA_LIBRARY:DOWNLOAD'),
                'all'      => L_('MEDIA_LIBRARY:SELECT_ALL'),
                'now'      => L_('MEDIA_LIBRARY:TODAY'),
                'start'    => L_('MEDIA_LIBRARY:START'),
                'upload'   => L_('MEDIA_LIBRARY:UPLOAD'),
                'create'   => L_('MEDIA_LIBRARY:NEW_FOLDER'),
                'created'  => L_('MEDIA_LIBRARY:FOLDER_CREATED'),
                'drop'     => L_('MEDIA_LIBRARY:DROP_HERE'),
                'dropNo'   => L_('MEDIA_LIBRARY:DROP_NOT_HERE'),
                'sending'  => L_('MEDIA_LIBRARY:UPLOADING'),
                'sent'     => L_('MEDIA_LIBRARY:UPLOAD_DONE'),
                'ready'    => L_('MEDIA_LIBRARY:DONE'),
                'stopped'  => L_('MEDIA_LIBRARY:CANCELLED'),
                'failed'   => L_('MEDIA_LIBRARY:ERR_UPLOAD'),
                'files'    => L_('MEDIA_LIBRARY:UPLOAD_FILES'),
                'folder'   => L_('MEDIA_LIBRARY:UPLOAD_FOLDER'),
                'url'      => $this->fetches() ? L_('MEDIA_LIBRARY:FETCH_URL') : '',
                'fetching' => L_('MEDIA_LIBRARY:FETCHING'),
                'reading'  => L_('MEDIA_LIBRARY:READING_FOLDERS'),
                'hidden'   => L_('MEDIA_LIBRARY:SKIP_HIDDEN'),
                'badUrl'   => L_('MEDIA_LIBRARY:ERR_URL'),
                'trash'    => MediaTrash::enabled(),
                'configFailed' => L_('MEDIA_LIBRARY:ERR_CONFIG'),
                'configSaved' => L_('MEDIA_LIBRARY:CONFIG_SAVED'),
                'undo'     => L_('MEDIA_LIBRARY:UNDO'),
                'undone'   => L_('MEDIA_LIBRARY:UNDONE'),
                'undoAsk'  => L_('MEDIA_LIBRARY:UNDO_ASK'),
                'undoNote' => L_('MEDIA_LIBRARY:UNDO_NOTE'),
                'uploaded' => L_('MEDIA_LIBRARY:UPLOADED'),
                'restored' => L_('MEDIA_LIBRARY:RESTORED'),
                'purge'    => L_('MEDIA_LIBRARY:PURGE'),
                'purged'   => L_('MEDIA_LIBRARY:PURGED'),
                'purgeAsk' => L_('MEDIA_LIBRARY:PURGE_ASK'),
                'empty'    => L_('MEDIA_LIBRARY:TRASH_EMPTY'),
                'show'     => L_('MEDIA_LIBRARY:SHOW'),
                'usage'    => L_('MEDIA_LIBRARY:FIND_USES'),
                'items'    => L_('MEDIA_LIBRARY:N_ITEMS'),
                'quoted'   => L_('MEDIA_LIBRARY:QUOTED'),
                'locked'   => L_('MEDIA_LIBRARY:LOCKED'),
                'breaks'   => L_('MEDIA_LIBRARY:BREAKS'),
                'noUndo'   => L_('MEDIA_LIBRARY:' . (MediaTrash::enabled() ? 'DELETE_TRASH' : 'DELETE_NOTE')),
                'withAll'  => L_('MEDIA_LIBRARY:DELETE_FOLDERS'),
                'keyDel'   => L_('MEDIA_LIBRARY:KEY_DEL'),
                'cancel'   => L_('TEXT:CANCEL'),
                'close'    => L_('TEXT:CLOSE'),
                'freeOnly' => L_('MEDIA_LIBRARY:DELETE_FREE'),
                'edit'     => L_('MEDIA_LIBRARY:EDIT'),
                'editing'  => L_('MEDIA_LIBRARY:EDIT_X'),
                'noChange' => L_('MEDIA_LIBRARY:NO_CHANGE'),
                'saved'    => L_('MEDIA_LIBRARY:COPY_SAVED'),
                'askReplace' => MediaConfig::get('ask_replace'),
                'replaced' => L_('MEDIA_LIBRARY:REPLACED'),
                'replaceIt' => L_('MEDIA_LIBRARY:' . (MediaTrash::enabled() ? 'EDIT_TRASH' : 'EDIT_LOST')),
                'replaceAsk' => MediaTrash::enabled() ? '' : L_('MEDIA_LIBRARY:EDIT_ASK'),
                'setup'    => L_('MEDIA_LIBRARY:FOLDER_CFG'),
                'setupSaved' => L_('MEDIA_LIBRARY:FOLDER_CFG_SAVED'),
                'copyName' => L_('MEDIA_LIBRARY:COPY_NAME'),
                'noImage'  => L_('MEDIA_LIBRARY:ERR_EDIT'),
                'noAlpha'  => L_('MEDIA_LIBRARY:NO_ALPHA'),
                'verbs'    => array_map(static fn (string $do): array => [
                    'menu'  => L_('MEDIA_LIBRARY:' . $do),
                    'title' => L_('MEDIA_LIBRARY:' . $do . '_X'),
                    'force' => L_('MEDIA_LIBRARY:' . $do . '_FORCE'),
                    'done'  => L_('MEDIA_LIBRARY:' . $do . '_DONE'),
                ], ['rename' => 'RENAME', 'move' => 'MOVE', 'copy' => 'COPY', 'delete' => 'DELETE', 'zip' => 'ZIP']),
            ],
        ];
    }

    /** The folder tree. */
    public function tree(): array
    {
        $node = $this->library->may('view') ? $this->library->tree($this->types()) : null;
        return ['node' => $node === null ? null : $this->withOwners($node), 'top' => true, 'typed' => (bool) $this->types()];
    }

    /** The middle: path, notice, files. */
    public function view(array $get): array
    {
        $prefs  = $this->prefs();
        $home   = $this->library->may('view') ? $this->library->home() : null;
        $text   = static fn (string $key): string => is_string($get[$key] ?? null) ? trim($get[$key]) : '';
        $wanted = $text('dir') !== '' ? $text('dir') : (string) $home;
        $dir    = $this->library->folder($wanted);

        $state = [
            'dir'  => $dir ?? $home ?? '',
            'q'    => mb_substr($text('q'), 0, 100),
            'from' => self::day($text('from')),
            'to'   => self::day($text('to')),
            'sort' => in_array($text('sort'), MediaLibrary::SORTS, true) ? $text('sort') : $prefs['sort'],
            'view' => in_array($text('view'), ['grid', 'list'], true) ? $text('view') : $prefs['view'],
            'show' => $text('show'),            // files to list whatever the type filter says, one per line
        ];
        $types = $this->types();
        $found = $home === null ? null : $this->library->browse($state['dir'], [
            'q'     => $state['q'],
            'from'  => $state['from'] === '' ? null : DateTimeFormat::fromInput($state['from']),
            'until' => $state['to'] === '' ? null : DateTimeFormat::fromInput(self::nextDay($state['to'])),
            'sort'  => $state['sort'],
            'types' => $types,
            'show'  => explode("\n", $state['show']),
        ]);

        $filtered = $state['q'] !== '' || $state['from'] !== '' || $state['to'] !== '';
        $page     = max(1, (int) $text('page'));
        $folders  = $found['folders'] ?? [];
        $files    = $found['files'] ?? [];
        $first    = $page;
        if ($text('file') !== '') {             // as many pages as it takes to show this one
            $page = intdiv((int) array_search($text('file'), array_column($files, 'path'), true), self::PAGE) + 1;
        }
        $slice    = array_slice($files, ($first - 1) * self::PAGE, ($page - $first + 1) * self::PAGE);

        return [
            'state'     => $state,
            'denied'    => $home === null,
            'missing'   => $home !== null && $dir === null,
            'filtered'  => $filtered || $types,
            'types'     => array_map(static fn (string $ext): string => $ext === '' ? L_('MEDIA_LIBRARY:NO_EXT') : $ext, $types),
            'crumbs'    => $home === null ? [] : $this->crumbs($state['dir'], $home),
            'module'    => $this->library->moduleOf($state['dir']),
            'private'   => $home === null ? null : $this->privateOf($state['dir']),
            'hidden'    => $this->hiddenOf($state['dir']),
            'can'       => array_values(array_filter(
                ['upload', 'create'],
                fn (string $right): bool => $this->library->may($right, $state['dir'])
            )),
            'folders'   => $first === 1 ? array_map($this->present(...), $folders) : [],
            'files'     => array_map(fn (array $f): array => $this->present($f, $filtered), $slice),
            'empty'     => !$folders && !$files,
            'count'     => $this->count(count($folders), $files, $found['size'] ?? 0, $filtered),
            'page'      => $first,
            'next'      => count($files) > $page * self::PAGE
                ? ADMIN_URL . '/media/browse.php?' . http_build_query($state + ['page' => $page + 1])
                : '',
            'from_text' => $state['from'] === '' ? '' : DateTimeFormat::format($state['from'], DateTimeFormat::numericDateFormat()),
            'to_text'   => $state['to'] === '' ? '' : DateTimeFormat::format($state['to'], DateTimeFormat::numericDateFormat()),
        ];
    }

    /** The panel for one file or folder. */
    public function details(string $path): array
    {
        $file = $this->library->file($path);
        if ($file !== null) {
            return ['file' => $this->present($file), 'folder' => null, 'module' => $this->library->moduleOf($path)];
        }
        $dir = $this->library->folder($path) ?? $this->library->home();
        $sum = $dir === null ? null : $this->library->summary($dir, $this->types());
        if ($sum === null) {
            return ['file' => null, 'folder' => null];
        }
        return ['file' => null, 'folder' => [
            'path'   => $dir,
            'name'   => $dir === '' ? L_('MENU:MEDIA') : basename($dir),
            'files'  => $sum['files'],
            'size'   => self::size($sum['size']),
            'latest' => $sum['latest'] ? DateTimeFormat::format($sum['latest'], 'date') : '–',
            'module' => $this->library->moduleOf($dir),
            'private' => $this->privateOf($dir),
            'hidden' => $this->hiddenOf($dir),
            'setup'  => $this->library->maySetUp($dir),
            'zip'    => $this->zips() && $sum['files'] > 0,
        ]];
    }

    /** What is in the trash, as far as this user may see it. */
    public function trash(): array
    {
        $days  = MediaTrash::days();
        $items = array_map(static fn (array $item): array => $item + [
            'name'      => basename($item['path']),
            'folder'    => str_contains($item['path'], '/') ? dirname($item['path']) : '',
            'icon'      => self::ICONS[$item['kind']] ?? 'file-o',
            'size_text' => self::size($item['size']),
            'ago'       => DateTimeFormat::relative($item['time'], 'datetime', PHP_INT_MAX),
            'date_time' => DateTimeFormat::format($item['time'], 'datetime'),
        ], (new MediaTrash($this->library))->items());
        return [
            'items' => $items,
            'size'  => self::size(array_sum(array_column($items, 'size'))),
            'note'  => $days > 0 ? Ln_('MEDIA_LIBRARY:TRASH_DAYS', $days) : L_('MEDIA_LIBRARY:TRASH_KEEPS'),
        ];
    }

    /**
     * The result of a usage search (MediaUsage::find()).
     *
     * @param int    $searched number of files and folders searched for
     * @param string $module   the module all of them belong to, if there is one
     */
    public static function usage(array $places, int $searched, string $module = ''): array
    {
        $icons = ['page' => 'file-text', 'module' => 'box', 'template' => 'code', 'user' => 'user', 'setting' => 'settings', 'intro' => 'home', 'table' => 'database'];
        $files = $maybe = $old = [];
        foreach ($places as $path => $list) {
            // a history also holds what is saved now: no news if the page uses the file anyway
            $pages = array_filter(array_map(static fn (array $p): int => $p['level'] === MediaUsage::USED ? $p['page_id'] : 0, $list));
            foreach ($list as $place) {
                if ($place['level'] === MediaUsage::OLD && in_array($place['page_id'], $pages, true)) {
                    continue;
                }
                $place['icon']  = $icons[$place['kind']];
                $place['label'] = match ($place['kind']) {
                    'page'     => $place['detail'],
                    'template' => L_('MEDIA_LIBRARY:PLACE_TEMPLATE') . ': ' . $place['detail'],
                    'user'     => L_('MEDIA_LIBRARY:PLACE_HOME'),
                    'setting'  => L_('MENU:SETTINGS'),
                    default    => $place['detail'],
                };
                if ($place['kind'] === 'intro') {
                    $place['title'] = L_('MEDIA_LIBRARY:PLACE_INTRO');
                }
                if ($place['level'] === MediaUsage::USED) {
                    $files[$path][] = $place;
                } elseif ($place['level'] === MediaUsage::OLD) {
                    $old[$path][] = $place;
                } else {
                    $maybe[$path][] = $place;
                }
            }
        }
        return ['files' => $files, 'maybe' => $maybe, 'old' => $old, 'single' => $searched === 1, 'module' => $module];
    }

    /** The calendar popover: files per month over the last two years. */
    public function months(string $path): array
    {
        $first  = DateTimeFormat::toUser(time())->modify('first day of this month')->setTime(0, 0);
        $months = [];
        for ($i = 23; $i >= 0; $i--) {
            $month = $first->modify("-{$i} months");
            $months[$month->format('Y-m')] = [
                'from'  => $month->format('Y-m-d'),
                'to'    => $month->format('Y-m-t'),
                'label' => DateTimeFormat::format($month, 'F Y'),
                'count' => 0,
            ];
        }
        foreach ($this->library->summary($path, $this->types())['times'] ?? [] as $time) {
            $key = DateTimeFormat::toUser($time)->format('Y-m');
            if (isset($months[$key])) {
                $months[$key]['count']++;
            }
        }
        return ['months' => array_values($months), 'most' => max(1, ...array_column($months, 'count'))];
    }

    /** The popover of the type filter: every type there is, in groups. */
    public function typeList(): array
    {
        $chosen = $this->types();
        // a chosen type may have lost its last file; it must still be there to be switched off
        $known  = $this->library->types() + array_fill_keys($chosen, ['count' => 0, 'kind' => 'file']);
        $groups = [];
        foreach (self::GROUPS as $key => $kinds) {
            $list = array_filter($known, static fn (array $type): bool => in_array($type['kind'], $kinds, true));
            if (!$list) {
                continue;
            }
            $types = [];
            foreach ($list as $ext => $type) {
                $ext     = (string) $ext;       // "7z" stays text, "123" would be a number
                $types[] = [
                    'ext'   => $ext === '' ? '.' : $ext,
                    'label' => $ext === '' ? L_('MEDIA_LIBRARY:NO_EXT') : $ext,
                    'count' => $type['count'],
                    'on'    => in_array($ext, $chosen, true),
                ];
            }
            $groups[] = [
                'label' => L_('MEDIA_LIBRARY:' . $key),
                'count' => array_sum(array_column($types, 'count')),
                'types' => $types,
            ];
        }
        return ['groups' => $groups, 'chosen' => (bool) $chosen];
    }

    // ── Values for the templates ────────────────────────────────────────────

    /** Whether this user may create archives here, to keep or to download. */
    private function zips(): bool
    {
        return MediaArchive::available() && MediaConfig::allows('zip_create', $this->library->isAdmin());
    }

    /** Whether this user may let the server fetch files from the internet. */
    private function fetches(): bool
    {
        return MediaFetch::available() && MediaConfig::allows('fetch_url', $this->library->isAdmin());
    }

    /**
     * The home folder a folder is or lies in, the nearest one. Not the user's
     * own top folder: there everything would be marked.
     *
     * @return array{top: bool, text: string, names: string}|null
     *         names: '' if the user may not read them; escape text and names
     */
    private function privateOf(string $path): ?array
    {
        $root = (string) $this->library->home();
        for ($dir = $path; $dir !== '' && $dir !== '.' && $dir !== $root; $dir = dirname($dir)) {
            if (isset($this->homes[$dir])) {
                $names = $this->names ? implode(', ', $this->homes[$dir]) : '';
                return [
                    'top'   => $dir === $path,
                    'text'  => $names === '' ? L_('MEDIA_LIBRARY:PRIVATE') : L_('MEDIA_LIBRARY:PRIVATE_OF', $names),
                    'names' => $names,
                ];
            }
        }
        return null;
    }

    /** @return array{text: string, note: string}|null escape both */
    private function hiddenOf(string $path): ?array
    {
        $by = $this->library->hiddenBy($path);
        return $by === null ? null : [
            'text' => $by['folder'] === $path ? L_('MEDIA_LIBRARY:HIDDEN') : L_('MEDIA_LIBRARY:HIDDEN_IN', basename($by['folder'])),
            'note' => $by['note'],
        ];
    }

    private function withOwners(array $node): array
    {
        $node['private']  = $this->privateOf($node['path']);
        $node['children'] = array_map($this->withOwners(...), $node['children']);
        return $node;
    }

    /** An entry of MediaLibrary with everything a template prints. */
    private function present(array $entry, bool $withFolder = false): array
    {
        $entry['icon'] = self::ICONS[$entry['kind']];
        $entry['can']  = implode(' ', array_filter(
            ['rename', 'delete'],
            fn (string $right): bool => $this->library->mayChange($right, $entry['path'])
        ));
        $entry['owned'] = $this->library->moduleOf($entry['path']) !== null;
        if ($entry['kind'] === 'folder') {
            $entry['private'] = $this->privateOf($entry['path']);
            if ($this->library->maySetUp($entry['path'])) {
                $entry['can'] = ltrim($entry['can'] . ' folder');
            }
            $entry['icon']    = $entry['marked'] ? 'box' : ($entry['private']['top'] ?? false ? 'folder-line' : 'folder');
            return $entry;
        }
        $size   = $this->library->dimensions($entry);
        if ($size && $this->editor->canEdit($entry)) {
            $entry['can'] = ltrim($entry['can'] . ' edit' . ($this->library->mayReplace($entry['path']) ? ' replace' : ''));
        }
        if (MediaConfig::allows('zip_unpack', $this->library->isAdmin()) && $this->archive->mayUnpack($entry)) {
            $entry['can'] = ltrim($entry['can'] . ' unzip');
        }
        $folder = str_contains($entry['path'], '/') ? dirname($entry['path']) : '';
        $show   = $entry['kind'] === 'image' ? 'image' : self::SHOWS[$entry['ext']] ?? '';
        return $entry + [
            'folder'     => $folder,
            'show_folder' => $withFolder,
            'show'       => $show,
            // browsers only download these, so there is nothing to open
            'opens'      => $show !== '' || !in_array($entry['kind'], ['archive', 'word', 'excel', 'powerpoint', 'video', 'audio'], true),
            'thumb'      => $this->thumbs->url($entry),
            'url'        => MediaLibrary::url($entry['path']),
            'public'     => MEDIA_DIRECTORY . '/' . $entry['path'],
            'dimensions' => $size ? $size[0] . ' × ' . $size[1] : '',
            'size_text'  => self::size($entry['size']),
            'date'       => DateTimeFormat::format($entry['mtime'], DateTimeFormat::numericDateFormat()),
            'ago'        => DateTimeFormat::relative($entry['mtime'], 'datetime', PHP_INT_MAX),
            'date_time'  => DateTimeFormat::format($entry['mtime'], 'datetime'),
        ];
    }

    /** @return list<array{path: string, name: string}> from the user's top folder down */
    private function crumbs(string $dir, string $home): array
    {
        $crumbs = [['path' => $home, 'name' => $home === '' ? L_('MENU:MEDIA') : basename($home)]];
        $below  = trim(substr($dir, strlen($home)), '/');
        $path   = $home;
        foreach ($below === '' ? [] : explode('/', $below) as $name) {
            $path     = ltrim($path . '/' . $name, '/');
            $crumbs[] = ['path' => $path, 'name' => $name];
        }
        return $crumbs;
    }

    private function count(int $folders, array $files, int $size, bool $filtered): string
    {
        $parts = [];
        if ($filtered) {
            $parts[] = Ln_('MEDIA_LIBRARY:N_FOUND', count($files));
        } else {
            if ($folders) $parts[] = Ln_('MEDIA_LIBRARY:N_FOLDERS', $folders);
            if ($files || !$folders) $parts[] = Ln_('MEDIA_LIBRARY:N_FILES', count($files));
        }
        return implode(', ', $parts) . ($files ? ' · ' . self::size($size) : '');
    }

    private static function size(int $bytes): string
    {
        if ($bytes < 1048576) {
            return ($bytes === 0 ? 0 : max(1, (int) round($bytes / 1024))) . ' KB';
        }
        [$value, $unit] = $bytes < 1073741824 ? [$bytes / 1048576, 'MB'] : [$bytes / 1073741824, 'GB'];
        $text = number_format($value, $value < 100 ? 1 : 0, L_('MEDIA_LIBRARY:DECIMAL_POINT'), '');
        return $text . ' ' . $unit;
    }

    private static function day(string $value): string
    {
        return preg_match('/^(\d{4})-(\d\d)-(\d\d)$/', $value, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])
            ? $value : '';
    }

    private static function nextDay(string $day): string
    {
        return (new DateTimeImmutable($day))->modify('+1 day')->format('Y-m-d');
    }

    /** @return list<string> the extensions to show, [] = all */
    private function types(): array
    {
        $raw = is_string($_COOKIE[self::TYPES] ?? null) ? mb_strtolower($_COOKIE[self::TYPES]) : '';
        $raw = $raw === '' ? [] : array_slice(array_unique(explode(',', $raw)), 0, 100);
        return array_values(array_map(
            static fn (string $ext): string => $ext === '.' ? '' : $ext,
            array_filter($raw, static fn (string $ext): bool => $ext !== '')
        ));
    }

    /** The user's way of looking at it: "grid.name.1.142.38.1" (view, order, panel, tile, preview in the list, tree). */
    private function prefs(): array
    {
        $raw = explode('.', is_string($_COOKIE[self::COOKIE] ?? null) ? $_COOKIE[self::COOKIE] : '');
        $size = static fn (int $part, array $range): int => ctype_digit($raw[$part] ?? '')
            ? max($range[0], min($range[1], (int) $raw[$part])) : $range[2];
        return [
            'view'  => ($raw[0] ?? '') === 'list' ? 'list' : 'grid',
            'sort'  => in_array($raw[1] ?? '', MediaLibrary::SORTS, true) ? $raw[1] : 'name',
            'panel' => ($raw[2] ?? '1') !== '0',
            'tile'  => $size(3, self::TILE),
            'row'   => $size(4, self::ROW),
            'tree'  => ($raw[5] ?? '1') !== '0',
        ];
    }
}
