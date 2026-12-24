<?php
/**
 * framework/Media/MediaUsage.php — class MediaUsage
 *
 * Finds where media files are used: database, templates, intro page.
 * For modules: optional, ask it before deleting files.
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
 * Where media files are used: searches every text column of the database, the
 * templates that are in use and the intro page for the paths of files and
 * folders. Modules need no code for this.
 *
 *   $found = (new MediaUsage($database))->find(['bilder/foto.jpg']);
 *
 * All notations count: {SYSVAR:MEDIA_REL}/…, /media/…, media/…, full
 * addresses, JSON with \/ and \u00e4, percent signs and HTML entities.
 *
 * A place is one of
 *   USED   the path of the file in the media directory; protects the file
 *   MAYBE  only the end of the path fits, e.g. put together in PHP; a hint
 *   OLD    in the table of a version history; a hint
 *
 * Nothing found means "no use found", not "unused": a module may build paths
 * from IDs. Such folders are protected with MediaLibrary::claimFolder().
 */
final class MediaUsage
{
    public const USED  = 'used';
    public const MAYBE = 'maybe';
    public const OLD   = 'old';

    /** Tables (without prefix) that never hold content: sessions, statistics, derived texts. */
    private const SKIP = '/^(dbsessions|blocking|addons|mod_search_(index|stats|words)|mod_lyt_.*|mod_wbstats_.*|mod_agent_bridge_.*)$/';

    /** Tables with earlier versions of something. */
    private const HISTORY = '/(history|versions?|revisions?|backups?)$/';

    /** What a template consists of. */
    private const FILES = ['php', 'inc', 'html', 'htm', 'htt', 'tpl', 'twig', 'lte', 'css', 'scss', 'less', 'js', 'json', 'xml', 'ini', 'svg'];

    /** Characters that continue a name; bytes from 0x80 are parts of ä, é, … */
    private const NAME = '\w\x80-\xff-';

    /** Conditions per query; SQLite allows less than 1000. */
    private const CONDITIONS = 600;

    private string $media;
    private string $site;

    /** @var array<string, string> path => normalised path */
    private array $paths = [];

    /** @var array<string, array<string, array>> path => place => entry */
    private array $found = [];

    public function __construct(private Database $db, private ?string $templates = null)
    {
        $this->media = strtolower(trim(MEDIA_DIRECTORY, '/'));
        $this->site  = strtolower(rtrim((string) parse_url(WB_URL, PHP_URL_PATH), '/'));
    }

    /**
     * @param list<string> $paths files and folders, relative to the media directory
     * @param list<string> $within the folders of these that hold the others: enough
     *                     to search the database for, which keeps large folders fast
     * @return array<string, list<array>> path => places, only paths with a place;
     *         a place has level, kind (page, module, table, user, setting, template,
     *         intro), title, detail, page_id
     */
    public function find(array $paths, array $within = []): array
    {
        $this->paths = $this->found = [];
        foreach ($paths as $path) {
            $path = trim($path, '/');
            if ($path !== '') {
                $this->paths[$path] = self::plain($path);
            }
        }
        if (!$this->paths) {
            return [];
        }
        $this->searchDatabase($this->probes(array_map(static fn ($p) => trim($p, '/'), $within)));
        $this->searchTemplates();
        $this->searchIntro();

        return array_map('array_values', $this->found);
    }

    // ── Comparing ───────────────────────────────────────────────────────────

    /**
     * How $text mentions $path (both normalised with plain()): USED, MAYBE or
     * null. $field: the text is a whole database value, not a template file.
     */
    private function mentions(string $text, string $path, bool $field): ?string
    {
        $best = null;
        for ($at = 0; ($at = strpos($text, $path, $at)) !== false; $at++) {
            // foto.jpg is neither foto.jpg.webp nor foto.jpg2; a folder is not each file in it
            $after = substr($text, $at + strlen($path), 3);
            if (preg_match('~^([' . self::NAME . ']|\.\w|/+[' . self::NAME . '.{%])~', $after)) {
                continue;
            }
            $before = substr($text, max(0, $at - 200), min($at, 200));
            $level  = $this->judge($before, $path, $field && trim($text, " \n\r\t/") === $path);
            if ($level === self::USED) {
                return $level;
            }
            $best ??= $level;
        }
        return $best;
    }

    /** What stands before the path decides. */
    private function judge(string $before, string $path, bool $whole): ?string
    {
        if (!str_ends_with($before, '/')) {
            // no slash: part of a longer name, or the path without "media"
            if (preg_match('/[' . self::NAME . '.]$/', $before)) {
                return null;
            }
            if (str_contains($path, '/')) {
                return $whole ? self::USED : self::MAYBE;
            }
            return $whole && str_contains($path, '.') ? self::MAYBE : null;
        }

        // {SYSVAR:MEDIA_REL}/, MEDIA_DIRECTORY . '/
        if (preg_match('~(media_rel|media_directory|media_url)[\s.\'"})\]]*/+$~', $before)) {
            return self::USED;
        }
        $before = rtrim($before, '/');
        if (preg_match('~(^|[^' . self::NAME . '.])' . preg_quote($this->media, '~') . '$~', $before)) {
            $base = substr($before, 0, -strlen($this->media));
            if (!str_ends_with($base, '/')) {
                return self::USED;                              // "media/…
            }
            $base = rtrim($base, '/');
            if (!preg_match('/[' . self::NAME . ']$/', $base)          // "/media/…, ../media/…
                || ($this->site !== '' && str_ends_with($base, $this->site))
                || preg_match('~//[^/\s"\'<>]+$~', $base)) {           // https://example.org/media/…
                return self::USED;
            }
            return self::MAYBE;                                 // some/other/media/…
        }
        if ($whole && str_contains($path, '/')) {
            return self::USED;                                  // a column with "/bilder/foto.jpg"
        }
        // ".../other_folder/foto.jpg" is another file, "'/foto.jpg" may be ours
        return preg_match('/[' . self::NAME . '.]$/', $before) ? null : self::MAYBE;
    }

    /** One notation for all: lower case, nothing escaped or encoded. */
    private static function plain(string $text): string
    {
        if (str_contains($text, '\\')) {
            $text = (string) preg_replace('~\\\\+/~', '/', $text);
            $text = (string) preg_replace_callback(
                '~\\\\+u([0-9a-fA-F]{4})~',
                static fn (array $m): string => (string) mb_chr((int) hexdec($m[1]), 'UTF-8'),
                $text
            );
        }
        if (str_contains($text, '&')) {
            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        if (str_contains($text, '%')) {
            $text = rawurldecode($text);
        }
        return strtolower($text);
    }

    // ── Database ────────────────────────────────────────────────────────────

    /**
     * What to ask the database for: the longest run of plain letters and digits
     * in a name, since that looks the same in every notation.
     *
     * @return list<string>
     */
    private function probes(array $within): array
    {
        $probes = [];
        $within = array_filter($within, static fn (string $folder): bool => $folder !== '');
        foreach (array_unique(array_merge($within, array_map('strval', array_keys($this->paths)))) as $path) {
            foreach ($within as $folder) {
                if (str_starts_with($path, $folder . '/')) {
                    continue 2;                                 // contains the folder's name
                }
            }
            preg_match_all('/[A-Za-z0-9]+/', basename($path), $runs);
            $run = '';
            foreach ($runs[0] as $r) {
                $run = strlen($r) > strlen($run) ? $r : $run;
            }
            $probes[$run] = true;                               // '' = look at everything
        }
        return isset($probes['']) ? [''] : array_map('strval', array_keys($probes));
    }

    private function searchDatabase(array $probes): void
    {
        foreach ($this->db->listTables(TABLE_PREFIX) as $table) {
            $name = substr($table, strlen(TABLE_PREFIX));
            if (preg_match(self::SKIP, $name)) {
                continue;
            }
            $columns = $this->db->listColumns($table);
            $texts   = array_keys(array_filter($columns, static fn ($type) => (bool) preg_match('/char|text|clob|json/i', (string) $type)));
            if (!$texts) {
                continue;
            }
            $old = (bool) preg_match(self::HISTORY, $name);
            foreach (array_chunk($probes, max(1, intdiv(self::CONDITIONS, count($texts)))) as $batch) {
                $where = $params = [];
                foreach ($texts as $column) {
                    foreach ($batch as $probe) {
                        $where[]  = "`$column` LIKE ?";
                        $params[] = '%' . $probe . '%';
                    }
                }
                $rows = $this->db->query("SELECT * FROM `$table` WHERE " . implode(' OR ', $where), $params);
                if ($this->db->hasError()) {
                    // never "no use found" because a table could not be read
                    throw new DomainException('ERR_USAGE');
                }
                while ($row = $rows->fetchRow(MYSQLI_ASSOC)) {
                    $this->searchRow($name, $row, $texts, $columns, $old);
                }
            }
        }
    }

    private function searchRow(string $table, array $row, array $texts, array $columns, bool $old): void
    {
        $place  = null;
        $values = [];
        foreach ($texts as $column) {
            if (is_string($row[$column] ?? null) && $row[$column] !== '') {
                $values[$column] = self::plain($row[$column]);
            }
        }
        foreach ($this->paths as $path => $plain) {
            $level = null;
            foreach ($values as $column => $text) {
                if ($table === 'users' && $column === 'home_folder') {
                    $hit = trim($text, '/') === $plain ? self::USED : null;
                } else {
                    $hit = $this->mentions($text, $plain, true);
                }
                $level = $hit === self::USED ? $hit : ($level ?? $hit);
                if ($level === self::USED) {
                    break;
                }
            }
            if ($level !== null) {
                $place ??= $this->place($table, $row, $columns);
                $this->add((string) $path, $old ? self::OLD : $level, $place);
            }
        }
    }

    /** Name a row as precisely as possible: the page, else the module. */
    private function place(string $table, array $row, array $columns): array
    {
        $title  = '';
        foreach (['title', 'menu_title', 'name', 'display_name', 'cfg_name', 'label'] as $column) {
            if (is_string($row[$column] ?? null) && trim(strip_tags($row[$column])) !== '') {
                $title = mb_substr(trim(html_entity_decode(strip_tags($row[$column]), ENT_QUOTES, 'UTF-8')), 0, 80);
                break;
            }
        }
        if ($table === 'users') {
            return ['kind' => 'user', 'title' => (string) ($row['display_name'] ?? ''), 'detail' => '', 'page_id' => 0];
        }
        if ($table === 'settings') {
            return ['kind' => 'setting', 'title' => (string) ($row['name'] ?? ''), 'detail' => '', 'page_id' => 0];
        }

        $module = $this->module($table);
        $page   = (int) ($row['page_id'] ?? 0);
        // an editor's history has no column for it: "key:wysiwyg-section-12", "/admin/…?page_id=3|content3"
        if (!isset($row['section_id'], $row['page_id'])
            && preg_match('/(?:-section-|[?&]section_id=)(\d+)|[?&]page_id=(\d+)/', (string) ($row['context'] ?? ''), $m)) {
            $row['section_id'] = $row['section_id'] ?? (int) $m[1];
            $page              = $page ?: (int) ($m[2] ?? 0);
        }
        if (!empty($row['section_id'])) {
            $section = $this->db->fetchRow('SELECT `page_id`, `module` FROM `{TP}sections` WHERE `section_id` = ?', [(int) $row['section_id']]);
            $page    = (int) ($section['page_id'] ?? $page);
            $module  = $section ? $this->moduleName((string) $section['module']) : $module;
        }
        $menu = $page > 0
            ? (string) $this->db->fetchValue('SELECT `menu_title` FROM `{TP}pages` WHERE `page_id` = ?', [$page])
            : '';
        if ($menu !== '') {
            return [
                'kind'    => 'page',
                'title'   => html_entity_decode($menu, ENT_QUOTES, 'UTF-8'),
                'detail'  => $table === 'pages' ? '' : trim($module . ($title !== '' ? ': ' . $title : '')),
                'page_id' => $page,
            ];
        }
        return $module !== ''
            ? ['kind' => 'module', 'title' => $module, 'detail' => $title, 'page_id' => 0]
            : ['kind' => 'table', 'title' => TABLE_PREFIX . $table, 'detail' => $title, 'page_id' => 0];
    }

    /** mod_droplets_versions belongs to the module "droplets". */
    private function module(string $table): string
    {
        if (!str_starts_with($table, 'mod_')) {
            return '';
        }
        $parts = explode('_', substr($table, 4));
        for (; $parts; array_pop($parts)) {
            $name = $this->moduleName(implode('_', $parts), false);
            if ($name !== '') {
                return $name;
            }
        }
        return '';
    }

    private function moduleName(string $directory, bool $fallback = true): string
    {
        static $names = [];
        $names[$directory] ??= (string) $this->db->fetchValue(
            'SELECT `name` FROM `{TP}addons` WHERE `type` = ? AND `directory` = ?',
            ['module', $directory]
        );
        return $names[$directory] !== '' ? $names[$directory] : ($fallback ? $directory : '');
    }

    // ── Files ───────────────────────────────────────────────────────────────

    /** The default template and every template a page has chosen. */
    private function searchTemplates(): void
    {
        $base = $this->templates ?? WB_PATH . '/templates';
        $used = [DEFAULT_TEMPLATE => true];
        foreach ($this->db->fetchAll('SELECT DISTINCT `template` FROM `{TP}pages`') as $row) {
            $used[(string) $row['template']] = true;
        }
        foreach (array_keys($used) as $template) {
            $template = (string) $template;
            if ($template === '' || !preg_match('/^[\w.-]+$/', $template) || !is_dir($base . '/' . $template)) {
                continue;
            }
            $files = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
                new RecursiveDirectoryIterator($base . '/' . $template, FilesystemIterator::SKIP_DOTS | FilesystemIterator::UNIX_PATHS),
                static fn (SplFileInfo $f): bool => $f->getFilename()[0] !== '.' && $f->getFilename() !== 'node_modules'
            ));
            foreach ($files as $file) {
                if (in_array(strtolower($file->getExtension()), self::FILES, true) && $file->getSize() < 2097152) {
                    $this->searchFile($file->getPathname(), [
                        'kind'    => 'template',
                        'title'   => $template,
                        'detail'  => substr($file->getPathname(), strlen($base . '/' . $template) + 1),
                        'page_id' => 0,
                    ]);
                }
            }
        }
    }

    private function searchIntro(): void
    {
        $file = WB_PATH . PAGES_DIRECTORY . '/intro' . PAGE_EXTENSION;
        if ($this->templates === null && is_file($file)) {
            $this->searchFile($file, ['kind' => 'intro', 'title' => '', 'detail' => '', 'page_id' => 0]);
        }
    }

    private function searchFile(string $file, array $place): void
    {
        $text = self::plain((string) @file_get_contents($file));
        foreach ($this->paths as $path => $plain) {
            $level = $this->mentions($text, $plain, false);
            if ($level !== null) {
                $this->add((string) $path, $level, $place);
            }
        }
    }

    private function add(string $path, string $level, array $place): void
    {
        $key = implode('|', [$level === self::OLD ? self::OLD : '', $place['kind'], $place['title'], $place['detail'], $place['page_id']]);
        if (($this->found[$path][$key]['level'] ?? null) !== self::USED) {
            $this->found[$path][$key] = ['level' => $level] + $place;
        }
    }
}
