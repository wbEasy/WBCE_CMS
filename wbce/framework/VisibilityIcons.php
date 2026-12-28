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
 * Two independent choices pick the file:
 *   set    for the site, setting 'visibility_icon_set'; a user may choose
 *          another one ({TP}users.visibility_icon_set, in the session)
 *   mode   per user ({TP}users.color_vision, in the session): '' = the
 *          standard colours, 'cvd' = colours that stay apart with red-green
 *          colour blindness
 *
 * Files: include/wbeSelect/icons/<set>[/cvd]/<state>.svg
 *
 * Never build such a path yourself. (The files directly in icons/ are the
 * icons from before 1.7.0, kept for third-party code that links to them.)
 *
 * @since 1.7.0
 */
final class VisibilityIcons
{
    /** Folder names; the first one is the default. */
    public const SETS = ['default', 'twotone', 'pages'];

    public const STATES = ['public', 'hidden', 'registered', 'private', 'none', 'deleted'];

    private const DIR = '/include/wbeSelect/icons/';

    /** The set to show: the logged-in user's choice, else the site's. */
    public static function set(): string
    {
        $own = $_SESSION['VISIBILITY_ICON_SET'] ?? '';
        return in_array($own, self::SETS, true) ? $own : self::siteSet();
    }

    /** The set chosen for this site. */
    public static function siteSet(): string
    {
        $set = (string) Settings::get('visibility_icon_set', self::SETS[0]);
        return in_array($set, self::SETS, true) ? $set : self::SETS[0];
    }

    /** The colour mode of the logged-in user: '' or 'cvd'. */
    public static function mode(): string
    {
        return ($_SESSION['COLOR_VISION'] ?? '') === 'cvd' ? 'cvd' : '';
    }

    /**
     * JavaScript for the <head> that puts the class "wbce-cvd" on <html> when
     * the user has ticked red-green colour blindness, else ''. Style sheets
     * carry the colours for that case (wbeSelect.css: the page badges).
     */
    public static function headScript(): string
    {
        return self::mode() === 'cvd' ? "document.documentElement.classList.add('wbce-cvd');" : '';
    }

    /**
     * URL of the folder to use, with trailing slash — for code that appends
     * "<state>.svg" itself (JavaScript, Twig loops).
     *
     * @param string|null $set  another set than the current one (previews)
     */
    public static function baseUrl(?string $set = null): string
    {
        $set = in_array($set, self::SETS, true) ? $set : self::set();
        return WB_URL . self::DIR . self::folder($set, self::mode());
    }

    /** "<set>/" or "<set>/cvd/" */
    private static function folder(string $set, string $mode): string
    {
        return $set . '/' . ($mode === 'cvd' ? 'cvd/' : '');
    }

    /**
     * All icons of a set side by side as one image (data URI) — for choosing
     * a set. Built from the files, so it cannot drift from them.
     *
     * @param string $mode  '' or 'cvd' — not necessarily the user's current one
     */
    public static function preview(string $set, string $mode = ''): string
    {
        $set   = in_array($set, self::SETS, true) ? $set : self::siteSet();
        $icons = '';
        $x     = 0;
        foreach (self::STATES as $state) {
            $file = WB_PATH . self::DIR . self::folder($set, $mode) . $state . '.svg';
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
}
