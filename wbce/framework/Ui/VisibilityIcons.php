<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

declare(strict_types=1);

/**
 * The icons for the visibility of pages.
 *
 * A set is a folder with one SVG per state:
 *
 *   templates/<theme>/icons/page_visibility/<set>/
 *       public.svg hidden.svg registered.svg private.svg none.svg deleted.svg
 *       cvd/       optional: the same six in colours that stay apart with
 *                  red-green colour blindness
 *       set.json   optional: {"name": {"EN": "Line"}, "colors": {"public":
 *                  "#178A36", …}, "colors_cvd": {…}}
 *
 * The folders in theme_fallbacks are there for every theme. The active BACKEND
 * theme (also when the icons are shown in the frontend) may bring a folder of
 * the same name, which then replaces the set as a whole, or further sets. A
 * folder that lacks one of the six icons is not a set. For a user with
 * red-green colour blindness a theme's set counts only with its own cvd/ —
 * else the one in theme_fallbacks is taken, if it has one.
 *
 * Which set and colours:
 *   set    the user's choice, else the site's (setting
 *          'page_visibility_icons'), else 'default'
 *   mode   the user's choice: '' = standard colours, 'cvd'
 *
 * Never build such a path yourself. (The files directly in
 * include/wbeSelect/icons/ are the icons from before 1.7.0, kept for
 * third-party code that links to them.)
 *
 * @since 1.7.0
 */
final class VisibilityIcons
{
    public const DEFAULT_SET = 'default';

    public const STATES = ['public', 'hidden', 'registered', 'private', 'none', 'deleted'];

    private const DIR = '/icons/page_visibility/';

    /** @var list<array{0: string, 1: string}>|null see useFolders() */
    private static ?array $folders = null;

    /** @var array<string, mixed> what was looked up in this request */
    private static array $cache = [];

    /** The set to show: the logged-in user's choice, else the site's. */
    public static function set(): string
    {
        $own = UiCfg::get('page_visibility_icons');
        return self::exists($own) ? $own : self::siteSet();
    }

    /** The set chosen for this site. */
    public static function siteSet(): string
    {
        $set = (string) Settings::get('page_visibility_icons', self::DEFAULT_SET);
        return self::exists($set) ? $set : self::DEFAULT_SET;
    }

    /**
     * The sets there are to choose from: 'default' first, then by folder name.
     *
     * @return list<string>
     */
    public static function sets(): array
    {
        if (!isset(self::$cache['sets'])) {
            $sets = [];
            foreach (self::folders() as [$path]) {
                foreach (glob($path . '*', GLOB_ONLYDIR) ?: [] as $dir) {
                    $name = basename($dir);
                    if (preg_match('/^[a-z0-9_-]{1,40}$/', $name) && self::complete($dir . '/')) {
                        $sets[$name] = true;
                    }
                }
            }
            unset($sets[self::DEFAULT_SET]);
            $others = array_map('strval', array_keys($sets));
            sort($others);
            self::$cache['sets'] = [self::DEFAULT_SET, ...$others];
        }
        return self::$cache['sets'];
    }

    public static function exists(string $set): bool
    {
        return in_array($set, self::sets(), true);
    }

    /**
     * The set's name in the backend language (set.json), else in English, else
     * made from the folder name.
     */
    public static function name(string $set): string
    {
        $names = self::find($set, '')['info']['name'] ?? [];
        $lang  = defined('LANGUAGE') ? LANGUAGE : 'EN';
        foreach ([$lang, 'EN'] as $code) {
            if (is_array($names) && is_string($names[$code] ?? null) && $names[$code] !== '') {
                return $names[$code];
            }
        }
        return ucfirst(str_replace(['_', '-'], ' ', $set));
    }

    /** The colour mode of the logged-in user: '' or 'cvd'. */
    public static function mode(): string
    {
        return UiCfg::get('color_vision') === 'cvd' ? 'cvd' : '';
    }

    /**
     * The colours the current set declares for the icons shown now, for the
     * style sheets to use; [] = the built-in ones (wbeSelect.css).
     *
     * @return array<string, string> state => '#rrggbb' or '#rgb'
     */
    public static function colors(): array
    {
        $found = self::find(self::set(), self::mode());
        // the colours follow the files: without cvd/ the standard ones are shown
        $key      = $found['mode'] === 'cvd' ? 'colors_cvd' : 'colors';
        $declared = is_array($found['info'][$key] ?? null) ? $found['info'][$key] : [];
        $colors   = [];
        foreach (self::STATES as $state) {
            $value = $declared[$state] ?? null;
            // hex only: the value goes into a script and from there into CSS
            if (is_string($value) && preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/D', $value)) {
                $colors[$state] = $value;
            }
        }
        return $colors;
    }

    /**
     * JavaScript for the <head>: the class "wbce-cvd" on <html> when the user
     * has ticked red-green colour blindness, and the set's own colours as
     * --wbce-vis-<state>. Style sheets use both (wbeSelect.css: page badges).
     */
    public static function headScript(): string
    {
        $js = self::mode() === 'cvd' ? "document.documentElement.classList.add('wbce-cvd');" : '';
        foreach (self::colors() as $state => $color) {
            $js .= "document.documentElement.style.setProperty('--wbce-vis-{$state}','{$color}');";
        }
        return $js;
    }

    /**
     * URL of the folder to use, with trailing slash — for code that appends
     * "<state>.svg" itself (JavaScript, Twig loops).
     *
     * @param string|null $set  another set than the current one (previews)
     */
    public static function baseUrl(?string $set = null): string
    {
        $set = $set !== null && self::exists($set) ? $set : self::set();
        return self::find($set, self::mode())['url'];
    }

    /**
     * All icons of a set side by side as one image (data URI) — for choosing
     * a set. Built from the files, so it cannot drift from them.
     *
     * @param string $mode  '' or 'cvd' — not necessarily the user's current one
     */
    public static function preview(string $set, string $mode = ''): string
    {
        $set   = self::exists($set) ? $set : self::siteSet();
        $path  = self::find($set, $mode)['path'];
        $icons = '';
        $x     = 0;
        foreach (self::STATES as $state) {
            $file = $path . $state . '.svg';
            if (!is_file($file)) {
                continue;
            }
            $icons .= '<image x="' . $x . '" width="24" height="24" href="data:image/svg+xml;base64,'
                    . base64_encode((string) file_get_contents($file)) . '"/>';
            $x += 32;   // the icon and a gap of 8
        }
        $width = max(0, $x - 8);
        return 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $width . ' 24" width="' . $width
            . '" height="24">' . $icons . '</svg>'
        );
    }

    /**
     * URL of one icon. An unknown state gets the icon of "none", as the page
     * tree has always done.
     */
    public static function url(string $state, ?string $set = null): string
    {
        if (!in_array($state, self::STATES, true)) {
            $state = 'none';
        }
        return self::baseUrl($set) . $state . '.svg';
    }

    /**
     * The icon as a ready <img>; $title is also its alternative text.
     */
    public static function img(string $state, string $title = '', string $class = 'vis-icon'): string
    {
        $title = h($title);
        return '<img class="' . h($class) . '" src="' . h(self::url($state)) . '" width="18" height="18"'
             . ' alt="' . $title . '" title="' . $title . '">';
    }

    /**
     * For tests: look for sets here instead of in the theme folders; null
     * restores the normal places.
     *
     * @internal
     * @param list<array{0: string, 1: string}>|null $folders  [path/, url/], the one that wins first
     */
    public static function useFolders(?array $folders): void
    {
        self::$folders = $folders;
        self::$cache   = [];
    }

    /**
     * Where sets are looked for: the active theme, then theme_fallbacks.
     *
     * @return list<array{0: string, 1: string}> [path/, url/]
     */
    private static function folders(): array
    {
        return self::$folders ?? [
            [THEME_PATH . self::DIR, THEME_URL . self::DIR],
            [WB_PATH . '/templates/theme_fallbacks' . self::DIR, WB_URL . '/templates/theme_fallbacks' . self::DIR],
        ];
    }

    /** Whether all six icons are there. */
    private static function complete(string $dir): bool
    {
        foreach (self::STATES as $state) {
            if (!is_file($dir . $state . '.svg')) {
                return false;
            }
        }
        return true;
    }

    /**
     * The folder whose files are shown for a set in a mode, by the rules in
     * the class comment.
     *
     * @return array{path: string, url: string, mode: string, info: array<mixed>}
     */
    private static function find(string $set, string $mode): array
    {
        $key = "find:$set:$mode";
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $candidates = [];
        foreach (self::folders() as [$path, $url]) {
            if (self::complete($path . $set . '/')) {
                $candidates[] = [$path . $set . '/', $url . $set . '/'];
            }
        }

        $found = null;
        if ($mode === 'cvd') {
            foreach ($candidates as [$path, $url]) {
                if (self::complete($path . 'cvd/')) {
                    $found = ['path' => $path . 'cvd/', 'url' => $url . 'cvd/', 'mode' => 'cvd', 'base' => $path];
                    break;
                }
            }
        }
        if ($found === null) {
            // no set at all (broken installation): the place it would be in
            $folders = self::folders();
            [$path, $url] = $candidates[0] ?? [end($folders)[0] . $set . '/', end($folders)[1] . $set . '/'];
            $found = ['path' => $path, 'url' => $url, 'mode' => '', 'base' => $path];
        }

        $json = is_file($found['base'] . 'set.json') ? (string) file_get_contents($found['base'] . 'set.json') : '';
        $info = $json === '' ? null : json_decode($json, true);
        unset($found['base']);
        $found['info'] = is_array($info) ? $info : [];

        return self::$cache[$key] = $found;
    }
}
