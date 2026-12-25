<?php
/**
 * framework/Media/MediaUploadArea.php — class MediaUploadArea
 *
 * An upload field for images in a module's form.
 * For modules: yes — the ready-made field, see admin/media/README.md.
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
 * An upload field for images in the form of a module. The images go to the
 * module's own folder, shrunk and converted as the module wants it.
 *
 *   $area = new MediaUploadArea([
 *       'module'     => 'my_module',
 *       'section_id' => $section_id,
 *       'folder'     => "my_module/$section_id",
 *       'max_files'  => 10,
 *       'max_width'  => 1920,
 *       'format'     => 'webp',
 *   ]);
 *   echo $area->render('images', $saved);              // modify.php
 *   $paths = $area->paths($_POST['images'] ?? []);     // save.php
 *
 * With "captions" or "rename" save.php takes items($_POST, 'images') instead.
 *
 * The browser never learns the settings: render() keeps them in the session and
 * hands out a key. include/MediaUploader/upload.php reads them there, so nobody
 * can choose another folder, size or format.
 *
 * All options and an example: admin/media/README.md.
 */
final class MediaUploadArea
{
    private const DEFAULTS = [
        'module'     => '',      // directory of the module
        'section_id' => 0,       // for page modules
        'folder'     => '',      // below the media directory
        'max_files'  => 1,
        'max_width'  => 0,       // 0 = any
        'max_height' => 0,
        'crop'       => false,   // fill max_width × max_height and cut off the rest
        'max_size'   => 0,       // of a sent file, in bytes; 0 = any
        'format'     => '',      // webp, avif, png, jpg; '' keeps it
        'quality'    => 0,       // 0 = default
        'types'      => ['jpg', 'png', 'gif', 'webp', 'avif'],
        'captions'   => false,   // a text for each image
        'rename'     => false,   // the names of the files can be changed
        'preview'    => false,   // larger at the mouse pointer (include/litebox)
        'original'   => 0,       // keep the original for editing, its longest side in px at most; true = 2560
        'full_access' => '',     // superadmin, admin: who may change the folder in the media library
    ];

    /** What "types" may contain. */
    private const TYPES = ['jpg', 'png', 'gif', 'webp', 'avif', 'bmp', 'svg'];

    /** Where the session keeps the settings, and of how many areas. */
    private const SESSION = 'MEDIA_UPLOAD_AREAS';
    private const KEPT    = 100;

    /** "original" => true, and the quality it is saved with if it has to be changed. */
    private const ORIGINAL_SIDE    = 2560;
    private const ORIGINAL_QUALITY = ['avif' => 85, '' => 92];

    /** Characters of a caption: a VARCHAR(255) holds it. */
    private const CAPTION = 255;

    private array $settings;

    /**
     * @param array $settings see DEFAULTS; module and folder are required
     * @throws InvalidArgumentException a mistake in the module's code
     */
    public function __construct(array $settings, private ?string $mediaDir = null)
    {
        $unknown = array_diff_key($settings, self::DEFAULTS);
        if ($unknown) {
            throw new InvalidArgumentException('MediaUploadArea: unknown option ' . implode(', ', array_keys($unknown)));
        }
        $s = array_replace(self::DEFAULTS, $settings);
        if ($s['original'] === true) {
            $s['original'] = self::ORIGINAL_SIDE;
        }
        foreach (self::DEFAULTS as $key => $default) {
            if (is_int($default)) {
                $s[$key] = max(0, (int) $s[$key]);
            } elseif (is_bool($default)) {
                $s[$key] = (bool) $s[$key];
            }
        }
        $s['max_files'] = max(1, $s['max_files']);
        if ($s['original']) {                        // never smaller than the image made of it
            $s['original'] = max($s['original'], $s['max_width'], $s['max_height']);
        }
        $s['folder']    = trim(str_replace('\\', '/', (string) $s['folder']), '/');
        $s['format']    = strtr(strtolower((string) $s['format']), ['jpeg' => 'jpg']);
        $types          = is_array($s['types']) ? $s['types'] : explode(',', (string) $s['types']);
        $s['types']     = array_values(array_unique(array_map(
            static fn ($type): string => strtr(strtolower(trim((string) $type, " .\t\n")), ['jpeg' => 'jpg']),
            $types
        )));

        if (!is_string($s['module']) || $s['module'] === '' || $s['folder'] === '') {
            throw new InvalidArgumentException('MediaUploadArea: "module" and "folder" are required');
        }
        if (!in_array($s['format'], ['', 'webp', 'avif', 'png', 'jpg'], true)) {
            throw new InvalidArgumentException('MediaUploadArea: unknown format ' . $s['format']);
        }
        if (!$s['types'] || array_diff($s['types'], self::TYPES)) {
            throw new InvalidArgumentException('MediaUploadArea: "types" may contain ' . implode(', ', self::TYPES));
        }
        if (!in_array($s['full_access'], ['', ...MediaLibrary::FULL_ACCESS], true)) {
            throw new InvalidArgumentException('MediaUploadArea: "full_access" may be ' . implode(' or ', MediaLibrary::FULL_ACCESS));
        }
        $this->settings = $s;
    }

    // ── In the module's form ────────────────────────────────────────────────

    /**
     * The field. Without the right to upload it shows the images only.
     *
     * With max_files 1 it posts one path ('' = none), else a list: name[]. The
     * same way captions are in name_text and new names in name_name.
     *
     * @param string       $name  name of the form field
     * @param string|array $paths what is saved, as paths() or items() has returned
     *                            it: a path, or a list of paths or of
     *                            ['path' => …, 'text' => …]
     * @param string       $label shown above the field
     */
    public function render(string $name, string|array $paths = [], string $label = ''): string
    {
        global $admin;
        Lang::loadLanguage(WB_PATH . '/include/MediaUploader');
        $dir = INCLUDE_URL . '/MediaUploader';
        I::insertCssFile($dir . '/media-uploader.css', 'head_late', [], 'wbce-media-uploader-css');
        I::loadPlugin('include/litebox');
        I::insertJsFile($dir . '/MediaUploader.js', 'body_late', [], 'wbce-media-uploader-js');

        $s     = $this->settings;
        $may   = $admin instanceof Admin && $this->mayUpload($admin);
        if (($s['captions'] || $s['rename']) && str_contains($name, '[')) {
            throw new InvalidArgumentException('MediaUploadArea: with "captions" or "rename" the field needs a plain name');
        }
        $texts = [];
        foreach ((array) $paths as $saved) {
            if (is_array($saved)) {
                $texts[(string) ($saved['path'] ?? '')] = (string) ($saved['text'] ?? '');
            }
        }
        $edit  = $may && $s['original'];
        if ($edit) {
            I::insertCssFile([ADMIN_URL . '/media/media-edit.css', ADMIN_URL . '/media/media-icons.css'], 'head_late');
            I::loadPlugin('include/wbeSelect');
            I::insertJsFile(ADMIN_URL . '/media/media-edit.js', 'body_late');
        }
        $files = array_map(
            fn (string $path): array => ['path' => $path, 'url' => MediaLibrary::url($path) . self::version($path, $this->mediaDir), 'text' => $texts[$path] ?? '']
                + ($edit && $this->canEdit($path) ? ['edit' => true] : []),
            $this->paths(array_map(static fn ($saved) => is_array($saved) ? $saved['path'] ?? '' : $saved, (array) $paths))
        );
        $list  = $s['max_files'] > 1 ? '[]' : '';
        $text  = static fn (string $key): string => L_('MEDIA_UPLOADER:' . $key);
        $facts = [strtoupper(implode(', ', $s['types']))];
        if ($s['max_files'] > 1) {
            $facts[] = sprintf($text('UP_TO'), $s['max_files']);
        }
        $config = [
            'name'  => $name . $list,
            'max'   => $s['max_files'],
            'types' => $s['types'],
            'files' => $files,
        ] + ($s['captions'] ? ['texts' => $name . '_text' . $list, 'length' => self::CAPTION] : [])
          + ($s['rename'] ? ['names' => $name . '_name' . $list] : [])
          + ($s['preview'] ? ['preview' => true] : [])
          + ($may ? [
            'url'   => $dir . '/upload.php',
            'key'   => $this->remember(),
            'token' => $admin->getFTAN(false),
            'chunk' => MediaUpload::chunkSize(),
            'size'  => $s['max_size'],
            'text'  => array_combine(
                ['remove', 'full', 'type', 'failed', 'wait', 'changed', 'move', 'caption', 'rename'],
                array_map($text, ['REMOVE', 'FULL', 'TYPE', 'FAILED', 'WAIT', 'NOT_CONVERTED', 'MOVE', 'CAPTION', 'RENAME'])
            ) + ['size' => sprintf($text('SIZE'), round($s['max_size'] / 1048576, 1))]
              + ($edit ? ['edit' => $text('EDIT'), 'noEdit' => $text('EDIT_FAILED')] : []),
        ] + ($edit ? ['editor' => $dir . '/edit.php'] : []) : []);
        $accept = implode(',', array_map(static fn (string $t): string => $t === 'jpg' ? '.jpg,.jpeg' : '.' . $t, $s['types']));

        return '<div class="wmu" role="group"' . ($label !== '' ? ' aria-label="' . h($label) . '"' : '')
            . ' data-media-uploader="' . h((string) json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) . '">'
            . ($label !== '' ? '<div class="wmu-label">' . h($label) . '</div>' : '')
            // until the script draws the tiles, and without it: what is saved stays saved
            . '<ul class="wmu-list">' . implode('', array_map(
                static fn (array $file): string => '<li hidden><input type="hidden" name="' . h($name . $list) . '" value="' . h($file['path']) . '">'
                    . ($s['captions'] ? '<input type="hidden" name="' . h($name . '_text' . $list) . '" value="' . h($file['text']) . '">' : '') . '</li>',
                $files
            )) . '</ul>'
            . ($may ? '<label class="wmu-drop"><input type="file" accept="' . h($accept) . '"' . ($s['max_files'] > 1 ? ' multiple' : '') . '>'
                . '<span><b>' . h($text($s['max_files'] > 1 ? 'CHOOSE_MANY' : 'CHOOSE_ONE')) . '</b> ' . h($text('OR_DROP')) . '</span>'
                . '<small>' . h(implode(' · ', $facts)) . '</small></label>'
                . '<ul class="wmu-say" role="status"></ul>' : '')
            . '</div>';
    }

    /**
     * What the form has sent, checked: images that exist in this area's folder,
     * each once, no more than max_files, in the order of the form. Relative to
     * the media directory; MediaLibrary::url() makes an address of it.
     *
     * @param mixed $posted $_POST[$name], or saved paths
     * @return list<string>
     */
    public function paths(mixed $posted): array
    {
        $wanted = array_filter(is_array($posted) ? $posted : [$posted], static fn ($p): bool => is_string($p) && $p !== '');
        if (!$wanted) {
            return [];                               // creates no folder just for looking
        }
        $library = $this->library();
        $paths   = [];
        foreach ($library ? $wanted : [] as $path) {
            $file = $library->file($path);
            if ($file !== null && $file['kind'] === 'image' && !($this->settings['original'] && $library->originalOf($file['path']) !== null)) {
                $paths[] = $file['path'];
            }
        }
        return array_slice(array_values(array_unique($paths)), 0, $this->settings['max_files']);
    }

    /**
     * What the form has sent, with the captions, and with the images renamed as
     * the user wants it: the ending stays, a name that is taken gets a number.
     * The files have their new names when this returns, so save the result.
     *
     *   foreach ($area->items($_POST, 'images') as $image) { … }
     *
     * @param array  $post $_POST
     * @param string $name name of the form field, as for render()
     * @return list<array{path: string, text: string, from: string}>
     *         checked like paths(); from: the path before
     */
    public function items(array $post, string $name): array
    {
        $posted = static fn (string $key): array => array_values((array) ($post[$key] ?? []));
        $texts  = $posted($name . '_text');
        $names  = $posted($name . '_name');
        $items  = [];
        foreach ($posted($name) as $i => $path) {
            $from = $this->paths($path)[0] ?? null;
            if ($from === null || isset($items[$from]) || count($items) >= $this->settings['max_files']) {
                continue;
            }
            $text = $this->settings['captions'] && is_string($texts[$i] ?? null) ? $texts[$i] : '';
            $items[$from] = [
                'path' => $from,
                'text' => mb_substr(trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', $text)), 0, self::CAPTION),
                'from' => $from,
            ];
            if ($this->settings['rename'] && is_string($names[$i] ?? null) && trim($names[$i]) !== '') {
                $items[$from]['path'] = $this->renamed($from, trim($names[$i]));
            }
        }
        return array_values($items);
    }

    /** Rename an image; the new path, or the old one if it does not work. */
    private function renamed(string $path, string $name): string
    {
        $name = $this->plainName($name);
        if ($name === pathinfo($path, PATHINFO_FILENAME)) {
            return $path;
        }
        for ($i = 0; $i < 100; $i++) {
            try {
                return $this->library()?->rename($path, $name . ($i ? '-' . $i : '')) ?? $path;
            } catch (DomainException $e) {
                if ($e->getMessage() !== 'ERR_EXISTS') {
                    break;
                }
            }
        }
        return $path;
    }

    /**
     * Delete the images in the folder that are not in $keep. Only for an area
     * with a folder of its own: everything else in there counts as unused. Not
     * in subfolders, and nothing of the last 24 hours, which may belong to a
     * form that is still open. The original of an image goes with the image.
     *
     * @param list<string> $keep what was saved, from paths()
     * @return int number of deleted files
     */
    public function removeUnused(array $keep): int
    {
        $library = $this->library();
        $count   = 0;
        foreach ($library?->browse($this->settings['folder'])['files'] ?? [] as $file) {
            if ($file['kind'] === 'image' && $file['mtime'] < time() - 86400 && !in_array($file['path'], $keep, true)
                && $library->originalOf($file['path']) === null) {
                try {
                    $library->delete($file['path']);
                    $count++;
                    $original = $library->file(MediaLibrary::originalPath($file['path']))['path'] ?? null;
                    if ($original !== null && !in_array($original, $keep, true)) {
                        $library->delete($original);
                        $count++;
                    }
                } catch (DomainException) {
                    // stays until next time
                }
            }
        }
        return $count;
    }

    // ── In the endpoint ─────────────────────────────────────────────────────

    /** The area render() gave this key to in this session. */
    public static function fromKey(string $key): ?self
    {
        $settings = ((array) WbceSession::get(self::SESSION, []))[$key] ?? null;
        return is_array($settings) ? new self($settings) : null;
    }

    /**
     * Page modules (section_id is set): the user may edit the page and use the
     * module, like modules/admin.php. All others: the right media_upload.
     */
    public function mayUpload(Admin $admin): bool
    {
        if (!$admin->is_authenticated()) {
            return false;
        }
        if ($this->settings['section_id'] === 0) {
            return $admin->get_permission('media_upload');
        }
        $section = $GLOBALS['database']->fetchRow(
            'SELECT `page_id`, `module` FROM `{TP}sections` WHERE `section_id` = ?',
            [$this->settings['section_id']]
        );
        return $section
            && $section['module'] === $this->settings['module']
            && $admin->get_permission('pages_modify')
            && $admin->get_permission($section['module'], 'module')
            && $admin->get_page_permission((int) $section['page_id']);
    }

    /**
     * Take one piece of an image, see MediaUpload::receive(). When it is
     * complete it is made to fit and saved. With the option "original" the image
     * as it was sent is kept beside it, in the same format.
     *
     * @param string $owner whose upload it is: session_id()
     * @return array{offset: int, path: ?string, url?: string, converted?: bool, edit?: bool}
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function receive(string $owner, string $id, string $name, int $offset, int $total, array $piece): array
    {
        $s    = $this->settings;
        $name = $this->plainName(MediaLibrary::cleanName($name));
        if (!in_array(strtr(pathinfo($name, PATHINFO_EXTENSION), ['jpeg' => 'jpg']), $s['types'], true)) {
            throw new DomainException('ERR_TYPE');
        }
        if ($s['max_size'] && $total > $s['max_size']) {
            throw new DomainException('ERR_SIZE');
        }
        $library = $this->library();
        if ($library === null) {
            throw new DomainException('ERR_WRITE');
        }
        $ok       = true;
        $original = $kept = '';
        try {
            $answer = (new MediaUpload($library, $owner))->receive(
                $id, $s['folder'], $name, $offset, $total, $piece,
                static function (string $file) use ($s, $name, &$ok, &$original, &$kept): string {
                    if ($s['original'] && @copy($file, $file . '.part')) {      // this ending is swept away, too
                        $original = $file . '.part';
                        $quality  = max($s['quality'], self::ORIGINAL_QUALITY[$s['format']] ?? self::ORIGINAL_QUALITY['']);
                        $kept     = MediaEditor::fit($original, $name, $s['original'], $s['original'], $s['format'], $quality)['name'];
                    }
                    ['name' => $new, 'ok' => $ok] = MediaEditor::fit($file, $name, $s['max_width'], $s['max_height'], $s['format'], $s['quality'], $s['crop']);
                    return $new;
                }
            );
            if ($answer['path'] === null) {
                return $answer;
            }
            $edit = $s['original'] && $this->canEdit($answer['path']);
            if ($edit && pathinfo($kept, PATHINFO_EXTENSION) === pathinfo($answer['path'], PATHINFO_EXTENSION)) {
                try {
                    $library->keepOriginal($answer['path'], $original);
                } catch (DomainException) {
                    // the image is there; the first edit makes an original of it
                }
            }
        } finally {
            if ($original !== '' && is_file($original)) {
                @unlink($original);
            }
        }
        return $answer + ['url' => MediaLibrary::url($answer['path']), 'converted' => $ok] + ($edit ? ['edit' => true] : []);
    }

    /**
     * What the editor has to load for an image: its original, or the image itself
     * as long as it has none.
     *
     * @return array{url: string, width: int, height: int, crop: bool} its address,
     *         and what the area makes of it
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function source(string $path): array
    {
        [$library, $image] = $this->editable($path);
        $source = (new MediaEditor($library))->source($image);
        $s      = $this->settings;
        return [
            'url'    => MediaLibrary::url($source['path']) . '?t=' . $source['mtime'],
            'width'  => $s['max_width'],
            'height' => $s['max_height'],
            'crop'   => $s['crop'] && $s['max_width'] && $s['max_height'],
        ];
    }

    /**
     * Do the steps with the original and save the result as the image, made to
     * fit like an upload. Path and name stay.
     *
     * @param array{0: int, 1: int} $size  of the image source() has given
     * @param list<array>           $steps see MediaEditor; none: the original again
     * @return string the address of the image, another one than before
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function edit(string $path, array $size, array $steps): string
    {
        [$library, $image] = $this->editable($path);
        $s = $this->settings;
        (new MediaEditor($library))->saveOver($image['path'], $size, $steps, $s['max_width'], $s['max_height'], $s['quality'], $s['crop']);
        return MediaLibrary::url($image['path']) . '?t=' . $library->file($image['path'])['mtime'];
    }

    /**
     * "?t=…" for an image that was edited under its name, else ''. Browsers would
     * show the old one for a while. For view.php:
     *
     *   MediaLibrary::url($path) . MediaUploadArea::version($path)
     */
    public static function version(string $path, ?string $mediaDir = null): string
    {
        $dir      = ($mediaDir ?? WB_PATH . MEDIA_DIRECTORY) . '/';
        $original = $dir . MediaLibrary::originalPath($path);
        if (!is_file($original) || !is_file($dir . $path)) {
            return '';
        }
        $time = (int) filemtime($dir . $path);
        return $time > (int) filemtime($original) ? '?t=' . $time : '';
    }

    // ── Internals ───────────────────────────────────────────────────────────

    private function canEdit(string $path): bool
    {
        $library = $this->library();
        $entry   = $library?->file($path);
        // without a size (AVIF before PHP 8.2) the editor's steps cannot be checked
        return $entry !== null && $library->dimensions($entry) !== null && (new MediaEditor($library))->canEdit($entry);
    }

    /**
     * @return array{0: MediaLibrary, 1: array} the image as an entry
     * @throws DomainException
     */
    private function editable(string $path): array
    {
        $library = $this->library();
        $image   = $library?->file($this->paths($path)[0] ?? '');
        if ($image === null) {
            throw new DomainException('ERR_GONE');
        }
        if (!$this->settings['original'] || !$this->canEdit($image['path'])) {
            throw new DomainException('ERR_EDIT');
        }
        return [$library, $image];
    }

    /** foto__original.jpg becomes foto.jpg: here only originals may be called so. */
    private function plainName(string $name): string
    {
        return $this->settings['original']
            ? (string) preg_replace('/(?<=.)(' . MediaLibrary::ORIGINAL . ')+(?=\.[^.]*$|$)/i', '', $name)
            : $name;
    }

    private function library(): ?MediaLibrary
    {
        return MediaLibrary::forModule($this->settings['folder'], $this->settings['module'], $this->mediaDir, $this->settings['full_access']);
    }

    /** Keep the settings in the session; the same area always has the same key. */
    private function remember(): string
    {
        $key   = substr(hash('sha256', (string) json_encode($this->settings)), 0, 32);
        $areas = (array) WbceSession::get(self::SESSION, []);
        unset($areas[$key]);
        $areas[$key] = $this->settings;
        WbceSession::set(self::SESSION, array_slice($areas, -self::KEPT, null, true));
        return $key;
    }
}
