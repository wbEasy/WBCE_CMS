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

$group_id = mod_nwi_action_id('group_id', 'group');
// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_group_in_section($group_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

$database->query("UPDATE `{TP}mod_news_img_posts` SET `group_id` = 0 WHERE `group_id` = ?", [$group_id]);
mod_nwi_check_db(mod_nwi_overview_url($page_id, 'g'));
$database->query("DELETE FROM `{TP}mod_news_img_groups` WHERE `group_id` = ?", [$group_id]);
mod_nwi_check_db(mod_nwi_overview_url($page_id, 'g'));

mod_nwi_done(
    'TEXT:DELETED',
    mod_nwi_overview_url($page_id, 'g'),
    Alerts::isHtmx() ? mod_nwi_list('g', $section_id, $page_id).mod_nwi_list_posts_too($section_id, $page_id) : ''
);
