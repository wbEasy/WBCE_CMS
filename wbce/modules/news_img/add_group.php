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

$admin_header = false;
require WB_PATH.'/modules/admin.php';
if (!$admin->checkFTAN()) {
    mod_nwi_bad_token();
}

$url   = mod_nwi_overview_url($page_id, 'g');
$title = strip_tags(mod_nwi_escapeString((string) $admin->get_post('title')));
if (trim($title) === '') {
    mod_nwi_error('MESSAGE:GENERIC_FILL_IN_ALL', $url, 'nwi_'.$section_id.'_g_msg');
}

$order = new order(TABLE_PREFIX.'mod_news_img_groups', 'position', 'group_id', 'section_id');
$position = $order->get_new($section_id);
$database->query(sprintf(
    "INSERT INTO `%smod_news_img_groups` (`section_id`,`position`,`active`,`title`) " .
    "VALUES ('$section_id','$position','1','$title')",
    TABLE_PREFIX
));
mod_nwi_check_db($url);

mod_nwi_done(
    'MESSAGE:RECORD_NEW_SAVED',
    $url,
    // the posts too: with the first group the import is no longer offered
    Alerts::isHtmx() ? mod_nwi_list('g', $section_id, $page_id, true).mod_nwi_list_posts_too($section_id, $page_id) : ''
);
