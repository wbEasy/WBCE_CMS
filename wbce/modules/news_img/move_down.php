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

// For browsers without JavaScript; the others drag the rows, see
// ajax/ajax_dragdrop.php

require_once __DIR__.'/functions.inc.php';

$admin_header = false;
require WB_PATH.'/modules/admin.php';

$kind = isset($_REQUEST['post_id']) ? 'post' : 'group';
$id   = mod_nwi_action_id($kind.'_id', $kind);

// The object must belong to the section modules/admin.php has checked
$bOwned = ($kind === 'post')
    ? mod_nwi_post_in_section($id, $section_id)
    : mod_nwi_group_in_section($id, $section_id);
if (!$bOwned) {
    mod_nwi_refuse($page_id);
}

$url   = mod_nwi_overview_url($page_id, $kind === 'post' ? 'p' : 'g');
$order = new order(TABLE_PREFIX.'mod_news_img_'.$kind.'s', 'position', $kind.'_id', 'section_id');
if (!$order->move_down($id)) {
    mod_nwi_error('TEXT:ERROR', $url);
}
mod_nwi_done('TEXT:SUCCESS', $url);
