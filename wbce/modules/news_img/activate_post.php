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

$post_id = mod_nwi_action_id('post_id', 'post');
// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_post_in_section($post_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

$value = ($_POST['value'] ?? $_GET['value'] ?? 1) == 0 ? 0 : 1;

$_POST['manage_posts'] = array($post_id);
if (!mod_nwi_post_activate($value)) {
    mod_nwi_error(h($database->getError() ?: $TEXT['ERROR']), mod_nwi_overview_url($page_id));
}
mod_nwi_done(
    $value ? 'MOD_NEWS_IMG:POST_ACTIVATED' : 'MOD_NEWS_IMG:POST_DEACTIVATED',
    mod_nwi_overview_url($page_id),
    Alerts::isHtmx() ? mod_nwi_list_post_row($post_id, $section_id, $page_id) : ''
);
