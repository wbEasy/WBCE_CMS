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

$update_when_modified = false; // Tells script to update when this page was last updated
$admin_header = false;
require WB_PATH.'/modules/admin.php';

$tag_id = mod_nwi_action_id('tag_id', 'tag');
// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_tag_in_section($tag_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

// get tag
$tag = mod_nwi_get_tag($tag_id);

// remove tag-to-posts-mappings
$database->query(sprintf(
    "DELETE FROM `%smod_news_img_tags_posts` WHERE `tag_id`=$tag_id",
    TABLE_PREFIX
));

$sections = explode(",",$tag['sections']);

// if it's a global tag...
// (in fact, if this is the case, there should be only one item in the $sections
// array)
if(in_array('0',$sections)) {
    // remove all tag-to-section-mappings
    $database->query(sprintf(
        "DELETE FROM `%smod_news_img_tags_sections` WHERE `tag_id`=$tag_id",
        TABLE_PREFIX
    ));
    // remove tag
    $database->query(sprintf(
        "DELETE FROM `%smod_news_img_tags` WHERE `tag_id`=$tag_id",
        TABLE_PREFIX
    ));
} else {
    // remove the local tag
    $database->query(sprintf(
        "DELETE FROM `%smod_news_img_tags_sections` WHERE `section_id`=%d AND `tag_id`=%d",
        TABLE_PREFIX, intval($section_id), $tag_id
    ));
	 $database->query(sprintf(
        "DELETE FROM `%smod_news_img_tags` WHERE `tag_id`=$tag_id",
        TABLE_PREFIX
    ));
}

mod_nwi_check_db(mod_nwi_overview_url($page_id, 's'));
mod_nwi_done(
    'TEXT:DELETED',
    mod_nwi_overview_url($page_id, 's'),
    Alerts::isHtmx() ? mod_nwi_list('s', $section_id, $page_id).mod_nwi_list_posts_too($section_id, $page_id) : ''
);
