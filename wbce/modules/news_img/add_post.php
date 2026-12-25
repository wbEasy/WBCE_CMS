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
$section_key = $admin->checkIDKEY('section_key', 0, 'GET', false, 'section');
if (!$section_key || $section_key != $section_id) {
    mod_nwi_bad_token();
}

// Get new order
$order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
$position = $order->get_new($section_id);

// Insert new row into database
$sql = "INSERT INTO `%smod_news_img_posts` " .
       "(`section_id`,`position`,`link`,`content_short`,`content_long`,`content_block2`,`active`) ".
       "VALUES ('$section_id','$position','','','','','1')";
$database->query(sprintf($sql, TABLE_PREFIX));
mod_nwi_check_db(mod_nwi_overview_url($page_id));

// straight to the empty form; a post without a title is dropped again
header('Location: '.mod_nwi_post_url($database->lastInsertId(), $section_id, $page_id));
exit;
