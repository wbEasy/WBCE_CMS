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
if (!$admin->checkFTAN()) {
    mod_nwi_bad_token();
}

$url   = mod_nwi_overview_url($page_id, 's');
$place = 'nwi_'.$section_id.'_s_msg'; // for messages, in twig/modify_tags.twig

// an existing tag has a tag_id, a new one comes as new_tag
$tag_id    = (int) $admin->get_post('tag_id');
$tag       = strip_tags(mod_nwi_escapeString((string) $admin->get_post($tag_id ? 'tag' : 'new_tag')));
$tag_color = mod_nwi_escapeString((string) $admin->get_post('tag_color'));
if (trim($tag) === '') {
    mod_nwi_error('MESSAGE:GENERIC_FILL_IN_ALL', $url, $place);
}

// make global
$tag_section_id = $section_id;
if($admin->get_post('global_tag') == 'on') {
    $tag_section_id = 0;
}
// An existing tag must belong to this section; global tags (new or
// existing) are shared by every news_img section, so administrators only
if ((!empty($tag_id) && !mod_nwi_tag_in_section($tag_id, $section_id))
    || ($tag_section_id === 0 && !$admin->isAdmin())) {
    mod_nwi_refuse($page_id);
}
// Update row
if (!$tag_id) {
    if (mod_nwi_tag_exists($tag_section_id, $tag)) {
        mod_nwi_error('MOD_NEWS_IMG:TAG_EXISTS', $url, $place);
    }
    $database->query("INSERT INTO `".TABLE_PREFIX."mod_news_img_tags` ( `tag`, `tag_color` ) VALUES ('$tag','$tag_color')");
    mod_nwi_check_db($url);
    $new_id = $database->getLastInsertId();
    if (!empty($new_id)) {
        $database->query(
            "INSERT INTO `{TP}mod_news_img_tags_sections` (`section_id`,`tag_id`) VALUES (?, ?)",
            [$tag_section_id, $new_id]
        );
    }
} else {
    $database->query("UPDATE `".TABLE_PREFIX."mod_news_img_tags` SET `tag`='$tag', `tag_color`='$tag_color' WHERE `tag_id`=$tag_id");
}
mod_nwi_check_db($url);

mod_nwi_done(
    $tag_id ? 'MESSAGE:RECORD_MODIFIED_SAVED' : 'MESSAGE:RECORD_NEW_SAVED',
    $url,
    // a changed tag looks different in the list of posts, too
    Alerts::isHtmx()
        ? mod_nwi_list('s', $section_id, $page_id, !$tag_id).($tag_id ? mod_nwi_list_posts_too($section_id, $page_id) : '')
        : ''
);
