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

global $page_id, $section_id, $post_id;

require_once __DIR__.'/functions.inc.php';

// Get id
if (!isset($_POST['post_id']) or !is_numeric($_POST['post_id'])) {
    header("Location: ".ADMIN_URL."/pages/index.php");
    exit(0);
} else {
    $id = intval($_POST['post_id']);
    $post_id = $id;
}

// Include WB admin wrapper script
$update_when_modified = true; // Tells script to update when this page was last updated
$admin_header = FALSE;
// Include WB admin wrapper script
require WB_PATH.'/modules/admin.php';
if (!$admin->checkFTAN()) {
    mod_nwi_bad_token();
}
// The post must belong to the section modules/admin.php has checked
if (!mod_nwi_post_in_section($post_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

if(!defined('CAT_PATH')) {
    include __DIR__.'/config/wbce_config.php';
} else {
    include __DIR__.'/config/bc_config.php';
}

$block2 = '';

// Without a title nothing is saved; the form keeps what was typed
if (trim(strip_tags((string) $admin->get_post('title'))) === '') {
    mod_nwi_error('MESSAGE:GENERIC_FILL_IN_ALL', mod_nwi_post_url($id, $section_id, $page_id), 'nwi_post_msg');
}
$settings = mod_nwi_settings_get($section_id);
$title = mod_nwi_escapeString($admin->get_post('title'));
$link = mod_nwi_escapeString($admin->get_post('link'));
$short = mod_nwi_escapeString($admin->get_post('short'));
$long = mod_nwi_escapeString($admin->get_post('long'));
if ($settings['use_second_block']=='Y') {
    $block2 = mod_nwi_escapeString($admin->get_post('block2'));
}
$active = mod_nwi_escapeString($admin->get_post('active'));
$tags = $admin->get_post('tags');

if ($link=='') {
	$link = page_filename($title);
}


$group_id = 0;
$old_section_id = $section_id;
$old_page_id = $page_id;

// The group select may move the post into a section on another page: only
// one the user may administer, and the group must belong to it
$target = mod_nwi_parse_target($admin->get_post('group'));
if ($target === false) {
    mod_nwi_refuse($page_id);
}
if ($target !== null) {
    $group_id = $target['g'];
    $section_id = $target['s'];
    $page_id = $target['p'];
}

// Get page link URL
$query_page = $database->query("SELECT `level`,`link` FROM `".TABLE_PREFIX."pages` WHERE `page_id` = '$page_id'");
$page = $query_page->fetchRow();
$page_level = $page['level'];
$page_link = $page['link'];

// get old link
$query_post = $database->query("SELECT `link` FROM `".TABLE_PREFIX."mod_news_img_posts` WHERE `post_id`='$post_id'");
$post = $query_post->fetchRow();
$old_link = $post['link'];

// potential new link
$post_link = '/posts/'.page_filename($link);
// make sure to have the post_id as suffix; this will make the link unique (hopefully...)
if (substr_compare($post_link, $post_id, -(strlen($post_id)), strlen($post_id))!=0) {
    $post_link .= PAGE_SPACER.$post_id;
}

// Make sure the post link is set and exists
// Make news post access files dir
make_dir(WB_PATH.PAGES_DIRECTORY.'/posts/');
$file_create_time = '';
if (!is_writable(WB_PATH.PAGES_DIRECTORY.'/posts/')) {
    mod_nwi_error('MESSAGE:PAGES_CANNOT_CREATE_ACCESS_FILE', mod_nwi_post_url($id, $old_section_id, $old_page_id), 'nwi_post_msg');
} elseif (($old_link != $post_link) or !file_exists(WB_PATH.PAGES_DIRECTORY.$post_link.PAGE_EXTENSION) or $page_id != $old_page_id or $section_id != $old_section_id) {
    // We need to create a new file
    // First, delete old file if it exists
    if (file_exists(WB_PATH.PAGES_DIRECTORY.$old_link.PAGE_EXTENSION)) {
        $file_create_time = filemtime(WB_PATH.PAGES_DIRECTORY.$old_link.PAGE_EXTENSION);
        unlink(WB_PATH.PAGES_DIRECTORY.$old_link.PAGE_EXTENSION);
    }
    if ($page_id != $old_page_id or $section_id != $old_section_id) {
        $file_create_time = '';
    }
    // Specify the filename
    $filename = WB_PATH.PAGES_DIRECTORY.'/'.$post_link.PAGE_EXTENSION;
    mod_nwi_create_file($filename, $file_create_time, null, null);
}

list($publishedwhen, $publisheduntil) = mod_nwi_get_dates();

// preview image and gallery, with the settings of the section the form came from
$imagesSaved = mod_nwi_img_save_preview((int) $old_section_id, (int) $post_id)
    && mod_nwi_img_save_gallery((int) $old_section_id, (int) $post_id);

// strip HTML from title
$title = strip_tags($title);

$position="";
// if we are moving posts across section borders we have to update the order of the posts
if ($old_section_id!=$section_id) {
    // Get new order
    $order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
    $position = "`position` = '".$order->get_new($section_id)."',";
}

// Update row
$database->query(
    "UPDATE `".TABLE_PREFIX."mod_news_img_posts`"
    . " SET `section_id` = '$section_id',"
    . " $position"
    . " `group_id` = '$group_id',"
    . " `title` = '$title',"
    . " `link` = '$post_link',"
    . " `content_short` = '$short',"
    . " `content_long` = '$long',"
    . " `content_block2` = '$block2',"
    . " `active` = '$active',"
    . " `published_when` = '$publishedwhen',"
    . " `published_until` = '$publisheduntil',"
    . " `posted_when` = '".time()."',"
    . " `posted_by` = '".$admin->get_user_id()."'"
    . " WHERE `post_id` = '$post_id'"
);

$pageQuery = "SELECT * from `".TABLE_PREFIX."sections` WHERE `section_id`=".$section_id;	
$query_page = $database->query($pageQuery);
if ($query_page->numRows() > 0) {
$page      = $query_page->fetchRow();
}
if (!isset($active) || $active != 1) { $active=0; }


if ($publishedwhen != 0 && $publishedwhen > time()) {$active = 0;}
if ($publisheduntil != 0 && $publisheduntil < time()) {$active = 0;}


if ($active != 1 ) {		
	if(is_writable(WB_PATH.PAGES_DIRECTORY.$post_link.PAGE_EXTENSION)) {
			unlink(WB_PATH.PAGES_DIRECTORY.$post_link.PAGE_EXTENSION);
	}
	
} else{	
	$filename = WB_PATH.PAGES_DIRECTORY.'/'.$post_link.PAGE_EXTENSION;
	mod_nwi_create_file($filename, '', $post_id, $section_id, $page['page_id']);
}

// if this went fine so far and we are moving posts across section borders we still have to reorder
if ((!($database->is_error()))&&($old_section_id!=$section_id)) {
    // Clean up ordering
    $order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
    $order->clean($old_section_id);
    // The target section changed too (the old one was touched by
    // modules/admin.php, $update_when_modified) — for search indexes.
    $admin->touchSection((int) $section_id);
}

// Replace the post's tags: remove the current links, add the marked ones.
// One transaction — a failure half-way leaves the old tags untouched instead
// of a post with none or only some. Since all links of this post were just
// removed (and the ids de-duplicated), plain INSERTs are enough: no
// MySQL-only "INSERT IGNORE" needed.
try {
    $database->transaction(function ($db) use ($post_id, $section_id, $tags) {
        $db->query(sprintf(
            "DELETE FROM `%smod_news_img_tags_posts` WHERE `post_id`=%d",
            TABLE_PREFIX, $post_id
        ));
        if (is_array($tags) && count($tags) > 0) {
            $existing = mod_nwi_get_tags($section_id);
            foreach (array_unique(array_map('intval', array_values($tags))) as $t) {
                if (array_key_exists($t, $existing)) {
                    $db->query(sprintf(
                        "INSERT INTO `%smod_news_img_tags_posts` (`post_id`,`tag_id`) VALUES (%d,%d)",
                        TABLE_PREFIX, $post_id, $t
                    ));
                }
            }
        }
    });
} catch (Throwable $e) {
    // rolled back; $database keeps the error message for the check below
}
// Check result
$form_url = mod_nwi_post_url($id, $section_id, $page_id);
if ($database->hasError()) {
    mod_nwi_error(h((string) $database->getError()), $form_url, 'nwi_post_msg');
}
if (!$imagesSaved) {
    mod_nwi_error('MOD_NEWS_IMG:GENERIC_IMAGE_ERROR', $form_url, 'nwi_post_msg');
}
if (($_POST['savegoback'] ?? '') === '1') {
    mod_nwi_leave('MESSAGE:RECORD_MODIFIED_SAVED', mod_nwi_overview_url($page_id));
}
// in another section now, with other groups, tags and settings
if ($section_id != $old_section_id || !Alerts::isHtmx()) {
    mod_nwi_leave('MESSAGE:RECORD_MODIFIED_SAVED', $form_url);
}
// The form stays as it is, except for what saving has changed: the images have
// their final names now, and the link may be another one (backend_body.js)
header('HX-Trigger: '.json_encode(array('nwiSaved' => array(
    'view' => mod_nwi_view_url($id, $page_id),
    'link' => mod_nwi_link_parts($post_link, $id)['name'],
))));
$html = '';
foreach (mod_nwi_image_fields((int) $section_id, $id) as $name => $field) {
    $html .= '<div id="nwi_'.$name.'" hx-swap-oob="innerHTML">'.$field.'</div>';
}
mod_nwi_done('MESSAGE:RECORD_MODIFIED_SAVED', $form_url, $html);
