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

// Deferred header: setViewUrl() only has an effect if it runs 
// before print_header(), so header printing is pushed past
// the point where we know the post's real frontend URL.
$admin_header = false;

// Include WB admin wrapper script
require WB_PATH.'/modules/admin.php';

$post_id = $admin->checkIDKEY('post_id', 0, 'GET', true, 'post');
if (defined('WB_VERSION') && (version_compare(WB_VERSION, '2.8.3', '>'))) {
    $post_id = intval($_GET['post_id']);
}
if (!$post_id) {
    $admin->print_header();
    $admin->print_error(
        $MESSAGE['GENERIC_SECURITY_ACCESS']
     .' (IDKEY) '.__FILE__.':'.__LINE__,
         ADMIN_URL.'/pages/index.php'
    );
    $admin->print_footer();
    exit();
}

// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_post_in_section($post_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

$FTAN = $admin->getFTAN();
$post_id_key = $admin->getIDKEY($post_id, 'post');
if (defined('WB_VERSION') && (version_compare(WB_VERSION, '2.8.3', '>'))) {
    $post_id_key = intval($_GET['post_id']);
}

// get post
$post_data = mod_nwi_post_get($post_id);

// Reuse the LinkResolver provider we already have for this module instead of
// re-deriving the URL here: same rules (page_link() + active check) as
// [news_img:NN] tokens resolve to at render time. Falls back to the
// container page (Admin::getViewUrl()'s default) when the post is inactive
// or otherwise unresolvable.
$viewUrl = LinkResolver::providerFor('news_img')?->resolve($post_id);
if ($viewUrl !== null) {
    $admin->setViewUrl($viewUrl);
}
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

// split link
$link = $post_data['link'];
$parts = explode('/', $link);
$link = array_pop($parts);
$linkbase = implode('/', $parts);
if(strlen(PAGE_SPACER)) {
    $parts = explode(PAGE_SPACER, $link);
    array_pop($parts);
    $link = implode(PAGE_SPACER, $parts);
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
    'link'           => array('base' => $linkbase, 'name' => $link, 'suffix' => PAGE_SPACER.$post_id.PAGE_EXTENSION),
    'preview_field'  => mod_nwi_img_area((int) $section_id, (int) $post_id, true)
        ->render('preview', $post_data['image'] != '' ? '.news_img/'.$post_data['image'] : ''),
    'gallery_field'  => mod_nwi_img_area((int) $section_id, (int) $post_id, false)
        ->render('gallery', mod_nwi_img_saved((int) $post_id)),
    'editors'        => $editors,
    'tags'           => $tags,
    'assigned'       => $assigned,
    'group_options'  => mod_nwi_group_options($groups, $pages, $section_id, $page_id),
    'selected_group' => $post_data['group_id'],
    'picker'         => array('locale' => $fp_locale_key, 'format' => $fp_dateFormat),
));

// Print admin footer
$admin->print_footer();
