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

// The header is printed after the checks and setViewUrl()
$admin_header = false;
require WB_PATH.'/modules/admin.php';

$post_id = (int) $admin->checkIDKEY('post_id', 0, 'GET', true, 'post');
if (!$post_id) {
    mod_nwi_bad_token();
}
// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_post_in_section($post_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

$FTAN = $admin->getFTAN();
$post_data = mod_nwi_post_get($post_id);

$view_url = mod_nwi_view_url($post_id, $page_id);
$admin->setViewUrl($view_url);
I::insertJsFile(INCLUDE_URL.'/htmx/htmx.min.js', 'head_early', [], 'htmx-lib');
Alerts::ensureToastAssets();
$admin->print_header();

$post_data['content_short'] = str_replace('{SYSVAR:MEDIA_REL}',WB_URL.MEDIA_DIRECTORY,$post_data['content_short']);
$post_data['content_long']  = str_replace('{SYSVAR:MEDIA_REL}',WB_URL.MEDIA_DIRECTORY,$post_data['content_long']);
$post_data['content_block2']= str_replace('{SYSVAR:MEDIA_REL}',WB_URL.MEDIA_DIRECTORY,$post_data['content_block2']);

$settings = mod_nwi_settings_get($section_id);

// ----- make sure we have a WYSIWYG editor ------------------------------------
if (!defined('WYSIWYG_EDITOR') or WYSIWYG_EDITOR=="none" or !file_exists(WB_PATH.'/modules/'.WYSIWYG_EDITOR.'/include.php')) {
    function show_wysiwyg_editor($name, $id, $content, $width, $height)
    {
        echo '<textarea name="'.$name.'" id="'.$id.'" rows="10" cols="1" style="width: '.$width.'; height: '.$height.';">'.$content.'</textarea>';
    }
} else {
    $id_list=array("short","long");
    if ($settings['use_second_block']=='Y') {
        $id_list[]="block2";
    }
    require(WB_PATH.'/modules/'.WYSIWYG_EDITOR.'/include.php');
}

$assigned = array();
$tags = mod_nwi_get_tags($section_id);
$tags = mod_nwi_tag_sort($tags, 'tag', 'asc', true);

$assigned_tags = $database->query(sprintf(
    "SELECT * FROM `%smod_news_img_tags_posts` WHERE `post_id`=%d",
    TABLE_PREFIX, $post_id
));

while ($a=$assigned_tags->fetchRow()) {
    $assigned[$a['tag_id']] = 1;
}

list($groups,$pages) = mod_nwi_get_all_groups($section_id, $page_id);

if(!defined('CAT_PATH')) {
    include __DIR__.'/config/wbce_config.php';
} else {
    include __DIR__.'/config/bc_config.php';
}

// A new post starts now; one that was saved without a start stays without
if ((string) $post_data['title'] === '' && $post_data['publish_start'] === '') {
    $post_data['publish_start'] = mod_nwi_picker_date(time());
}

// the editors print themselves
$editor = function ($id, $content, $height) {
    ob_start();
    show_wysiwyg_editor($id, $id, htmlspecialchars((string) $content), '100%', $height);
    return ob_get_clean();
};
$editors = array(
    array('label' => $TEXT['SHORT'], 'html' => $editor('short', $post_data['content_short'], '150px')),
    array('label' => $TEXT['LONG'],  'html' => $editor('long', $post_data['content_long'], '350px')),
);
if ($settings['use_second_block'] == 'Y') {
    $editors[] = array('label' => $TEXT['BLOCK'].' 2', 'html' => $editor('block2', $post_data['content_block2'], '350px'));
}

echo mod_nwi_render('modify_post.twig', array(
    'page_id'        => $page_id,
    'section_id'     => $section_id,
    'post_id'        => $post_id,
    'FTAN'           => $FTAN,
    'post'           => $post_data,
    'settings'       => $settings,
    'link'           => mod_nwi_link_parts((string) $post_data['link'], $post_id),
    'view_url'       => $view_url,
    'image_fields'   => mod_nwi_image_fields((int) $section_id, $post_id),
    'editors'        => $editors,
    'tags'           => $tags,
    'assigned'       => $assigned,
    'group_options'  => mod_nwi_group_options($groups, $pages, $section_id, $page_id),
    'selected_group' => $post_data['group_id'],
    'picker'         => array('locale' => $fp_locale_key, 'format' => mod_nwi_picker_format()),
));

// Print admin footer
$admin->print_footer();
