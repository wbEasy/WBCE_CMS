<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

/**
 * Media page. With the elFinder add-on installed (modules/elfinder exists) it
 * shows elFinder; without it the core's own media library.
 *
 * With ?pick=1 it is the page inside the file picker (include/MediaPicker):
 * the library without the backend around it, and a button to take the file.
 *
 * The library is one page with parts that htmx reloads from browse.php; what
 * only concerns the browser (selection, keyboard, menu) is in media.js.
 */

require '../../config.php';

$pick = isset($_GET['pick']);

if (!$pick && MediaLibrary::elfinderInstalled()) {
    $admin      = new Admin('Media', 'media');
    $noPage     = false;
    $modulePath = WB_PATH . '/modules/elfinder/';
    include WB_PATH . '/modules/elfinder/tool.php';
    $admin->print_footer();
    exit;
}

require_once __DIR__ . '/MediaView.php';

$admin = $pick ? new Admin('Media', 'media_view', false) : new Admin('Media', 'media');
$media = MediaView::forUser($admin);

Alerts::ensureToastAssets();
I::insertCssFile(ADMIN_URL . '/media/media-edit.css', 'head_late');
I::insertCssFile(ADMIN_URL . '/media/media.css', 'head_late');
I::insertCssFile(ADMIN_URL . '/media/media-icons.css', 'head_late');
I::loadPlugin('include/wbeSelect');
I::loadPlugin('include/litebox');
I::insertJsFile(INCLUDE_URL . '/htmx/htmx.min.js', 'body_late');
I::insertJsFile(ADMIN_URL . '/media/media-edit.js', 'body_late');
I::insertJsFile(ADMIN_URL . '/media/media.js', 'body_late');

if ($pick) {
    I::insertCssFile(array_map(
        static fn (string $css): string => get_url_from_path($admin->correct_theme_source('../css/' . $css)),
        ['cp_chrome.css', 'cp_theme.css', 'cp_alerts.css']
    ), 'head_early');
    I::insertCssFile(INCLUDE_URL . '/font-awesome/css/font-awesome.css', 'head_early');
    Admin::insertSessionNotice();
    ob_start();
    $admin->getThemeFile('media_pick.twig', $media->page($_GET, true));
    echo I::doFilter((string) ob_get_clean());
    exit;
}

$admin->getThemeFile('media.twig', $media->page($_GET));
$admin->print_footer();
