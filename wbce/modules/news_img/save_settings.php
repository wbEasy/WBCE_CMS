<?php
/**
 *
 * @category        modules
 * @package         news_img
 * @author          WBCE Community
 * @copyright       2004-2009, Ryan Djurovich
 * @copyright       2009-2010, Website Baker Org. e.V.
 * @copyright       2019-, WBCE Community
 * @link            https://www.wbce.org/
 * @license         http://www.gnu.org/licenses/gpl.html
 * @platform        WBCE
 *
 */

require_once __DIR__.'/functions.inc.php';

$update_when_modified = true; // Tells script to update when this page was last updated
$admin_header = false;
require WB_PATH.'/modules/admin.php';
if (!$admin->checkFTAN()) {
    mod_nwi_bad_token();
}

// The form stays open and takes the saved values from the answer, see
// backend_body.js: {"fields": {name: value, …}} or {"mode": "advanced"}
$url = mod_nwi_overview_url($page_id);

// "settings only for admins" was enforced by the form (modify_settings.php)
// only; check it here too, before the first write (incl. the mode switch)
$current_settings = mod_nwi_settings_get($section_id);
if (!$admin->isAdmin() && ($current_settings['show_settings_only_admins'] ?? 'N') == 'Y') {
    mod_nwi_refuse($page_id);
}

// change mode
if(isset($_POST['mode']) && in_array($_POST['mode'], array('default', 'advanced'))) {
    $database->query(
        "UPDATE `{TP}mod_news_img_settings` SET `mode` = ? WHERE `section_id` = ?",
        [$_POST['mode'], intval($section_id)]
    );
    mod_nwi_check_db($url);
    mod_nwi_done('MESSAGE:PAGES_SECTIONS_PROPERTIES_SAVED', $url, json_encode(array('mode' => $_POST['mode'])));
}

// Strip <?php tags from user-supplied HTML fields (no escaping needed — PDO handles that)
$friendly = array('&lt;', '&gt;', '?php');
$raw      = array('<',    '>',    '');

// get current settings
$settings = mod_nwi_settings_get($section_id);

// always-present fields
$header       = str_replace($friendly, $raw, $_POST['header']    ?? '');
$post_loop    = str_replace($friendly, $raw, $_POST['post_loop'] ?? '');
$view_order   = intval($_POST['view_order']    ?? 0);
$footer       = str_replace($friendly, $raw, $_POST['footer']    ?? '');
$post_header  = str_replace($friendly, $raw, $_POST['post_header']  ?? '');
$post_content = str_replace($friendly, $raw, $_POST['post_content'] ?? '');
$post_footer  = str_replace($friendly, $raw, $_POST['post_footer']  ?? '');
$posts_per_page = mod_nwi_posts_per_page(intval($_POST['posts_per_page'] ?? 0));

// Security: only allow plain directory-name characters (prevents path traversal)
$gallery = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST['gallery'] ?? ''));

$img_convert = mod_nwi_img_format($_POST);
$list_thumbs = ($_POST['list_thumbs'] ?? 'Y') === 'N' ? 'N' : 'Y';
$use_gallery = ($_POST['use_gallery'] ?? 'Y') === 'N' ? 'N' : 'Y';

// editor of each text field. What nobody has changed stays as it is stored:
// "default:minimal" goes on following the default editor of the site
$editors = array();
foreach (mod_nwi_editor_choices($settings) as $id => $saved) {
    $posted = $_POST['editors'][$id] ?? null;
    $chosen = WysiwygEditor::resolveChoice(is_string($posted) ? $posted : $saved);
    if ($chosen !== WysiwygEditor::resolveChoice($saved)) {
        $editors[$id] = $chosen === '' ? 'default' : $chosen;
    }
}

$use_second_block          = ($_POST['use_second_block'] ?? '') === 'Y' ? 'Y' : 'N';
$crop                      = ($_POST['crop_preview'] ?? '') === 'on' ? 'Y' : 'N';
$show_settings_only_admins = (isset($_POST['show_settings_only_admins']) && $_POST['show_settings_only_admins'] == 'Y') ? 'Y' : 'N';

// expert mode
if (isset($settings['mode']) && $settings['mode'] == 'advanced') {
    $image_loop          = str_replace($friendly, $raw, $_POST['image_loop'] ?? '');
    $gal_img_resize_width  = $_POST['gal_img_resize_width']  ?? 0;
    $gal_img_resize_height = $_POST['gal_img_resize_height'] ?? 0;
    $gal_img_max_size      = max(0, (int) ($_POST['max_upload'] ?? 0));   // bytes
    // Security: only allow plain directory-name characters (prevents path traversal)
    $view      = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST['view'] ?? ''));
    $block2    = str_replace($friendly, $raw, $_POST['block2'] ?? '');
    $thumbwidth  = $_POST['thumb_width']  ?? 0;
    $thumbheight = $_POST['thumb_height'] ?? 0;
} else {
    // these belong to the expert mode and stay as they are
    $use_second_block    = $settings['use_second_block'] === 'Y' ? 'Y' : 'N';
    $crop                = $settings['crop_preview'] === 'Y' ? 'Y' : 'N';
    $image_loop          = $settings['image_loop'];
    $gal_img_resize_width  = $settings['imgmaxwidth'];
    $gal_img_resize_height = $settings['imgmaxheight'];
    $gal_img_max_size      = $settings['imgmaxsize'];
    $view   = $settings['view'];
    $block2 = $settings['block2'];
    list($previewwidth, $previewheight, $thumbwidth, $thumbheight) = mod_nwi_get_sizes($section_id);
}

// if the user chooses a new view, the settings are overwritten by the defaults of this view
if (!empty($view) && $view != $settings['view']) {
    include __DIR__.'/views/'.$view.'/config.php';
}

$resize_preview = '';

$width  = $_POST['resize_width']  ?? 0;
$height = $_POST['resize_height'] ?? 0;
$thumbsize = '100x100'; // default

if (is_numeric($width) && is_numeric($height) && $height > 0 && $width > 0) {
    $resize_preview = intval($width).'x'.intval($height);
}
if (is_numeric($thumbwidth) && is_numeric($thumbheight) && $thumbheight > 0 && $thumbwidth > 0) {
    $thumbsize = intval($thumbwidth).'x'.intval($thumbheight);
}

$gal_img_max_size      = intval($gal_img_max_size);
$gal_img_resize_width  = intval($gal_img_resize_width);
$gal_img_resize_height = intval($gal_img_resize_height);

// if the gallery setting changed, load its default settings
$current_gallery = $database->fetchValue(
    "SELECT `gallery` FROM `{TP}mod_news_img_settings` WHERE `section_id` = ?",
    [intval($section_id)]
);
if ($current_gallery !== false && $current_gallery != $gallery) {
    include WB_PATH.'/modules/news_img/js/galleries/'.$gallery.'/settings.php';
}

// if the "use block 2" setting changed from on to off: clear content
if ($settings['use_second_block'] != $use_second_block && $use_second_block == 'N') {
    $block2 = '';
}

// Update settings — PDO prepared statement, no string interpolation
$database->query(
    "UPDATE `{TP}mod_news_img_settings` SET
        `header`                  = ?,
        `post_loop`               = ?,
        `view_order`              = ?,
        `footer`                  = ?,
        `block2`                  = ?,
        `posts_per_page`          = ?,
        `post_header`             = ?,
        `post_content`            = ?,
        `image_loop`              = ?,
        `post_footer`             = ?,
        `resize_preview`          = ?,
        `crop_preview`            = ?,
        `gallery`                 = ?,
        `use_gallery`             = ?,
        `imgmaxsize`              = ?,
        `imgmaxwidth`             = ?,
        `imgmaxheight`            = ?,
        `imgthumbsize`            = ?,
        `img_convert`             = ?,
        `list_thumbs`             = ?,
        `use_second_block`        = ?,
        `show_settings_only_admins` = ?,
        `view`                    = ?
    WHERE `section_id` = ?",
    [
        $header,
        $post_loop,
        $view_order,
        $footer,
        $block2,
        $posts_per_page,
        $post_header,
        $post_content,
        $image_loop,
        $post_footer,
        $resize_preview,
        $crop,
        $gallery,
        $use_gallery,
        $gal_img_max_size,
        $gal_img_resize_width,
        $gal_img_resize_height,
        $thumbsize,
        $img_convert,
        $list_thumbs,
        $use_second_block,
        $show_settings_only_admins,
        $view,
        intval($section_id),
    ]
);
mod_nwi_check_db($url);
$database->jsonSave('{TP}mod_news_img_settings', 'editors', 'section_id', (int) $section_id, $editors);
mod_nwi_check_db($url);

$size = fn (string $both): array => explode('x', $both.'x', 3);
list($resize_width, $resize_height) = $size($resize_preview);
list($thumb_width, $thumb_height)   = $size($thumbsize);
mod_nwi_done('MESSAGE:PAGES_SECTIONS_PROPERTIES_SAVED', $url, json_encode(array('fields' => array(
    'header'                => $header,
    'post_loop'             => $post_loop,
    'footer'                => $footer,
    'posts_per_page'        => (string) $posts_per_page,
    'post_header'           => $post_header,
    'post_content'          => $post_content,
    'post_footer'           => $post_footer,
    'block2'                => $block2,
    'image_loop'            => $image_loop,
    'use_second_block'      => $use_second_block === 'Y',
    'crop_preview'          => $crop === 'Y',
    'gallery'               => $gallery,
    'view'                  => $view,
    'resize_width'          => $resize_width,
    'resize_height'         => $resize_height,
    'thumb_width'           => $thumb_width,
    'thumb_height'          => $thumb_height,
    'gal_img_resize_width'  => (string) $gal_img_resize_width,
    'gal_img_resize_height' => (string) $gal_img_resize_height,
)), JSON_INVALID_UTF8_SUBSTITUTE));
