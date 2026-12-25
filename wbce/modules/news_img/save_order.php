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

// Saves the order of the posts or groups after a row was moved (backend_body.js).
// POST: kind "post" or "group", ids "12,7,9" as in the list from top to bottom.
// One field, not one per row: PHP takes only max_input_vars of them (1000).

require_once __DIR__.'/functions.inc.php';

$update_when_modified = true; // Tells script to update when this page was last updated
$admin_header = false;
require WB_PATH.'/modules/admin.php';
if (!$admin->checkFTAN()) {
    mod_nwi_bad_token();
}

$kind = ($_POST['kind'] ?? '') === 'group' ? 'group' : 'post';
$tab  = $kind === 'post' ? 'p' : 'g';
$url  = mod_nwi_overview_url($page_id, $tab);
$ids  = is_string($_POST['ids'] ?? null) ? array_map('intval', explode(',', $_POST['ids'])) : array();

// The rows of the section modules/admin.php has checked, as the list shows them
$positions = array_map('intval', array_column($database->fetchAll(
    "SELECT `{$kind}_id` AS `id`, `position` FROM `{TP}mod_news_img_{$kind}s` WHERE `section_id` = ?"
    . ($kind === 'post' ? " AND `title` != ''" : ''), // an untitled post is not in the list
    [$section_id]
), 'position', 'id'));

// Somebody has added or deleted one in the meantime, or an id is not from this
// section: nothing is saved, the answer is the list as it is
$known = array_keys($positions);
$sent  = $ids;
sort($known);
sort($sent);
if (!$ids || $sent !== $known) {
    mod_nwi_done('MOD_NEWS_IMG:ORDER_OUTDATED', $url, Alerts::isHtmx() ? mod_nwi_list($tab, $section_id, $page_id) : '', 'error');
}

// The list of posts starts with the highest position, the one of groups with 1
$order = array_combine($ids, $kind === 'post' ? range(count($ids), 1) : range(1, count($ids)));
try {
    $database->transaction(function (Database $database) use ($order, $positions, $kind): void {
        foreach ($order as $id => $position) {
            if ($positions[$id] !== $position) {
                $database->query("UPDATE `{TP}mod_news_img_{$kind}s` SET `position` = ? WHERE `{$kind}_id` = ?", [$position, $id]);
            }
        }
    });
} catch (Throwable $e) {
    mod_nwi_done(L_('TEXT:ERROR').' '.h($e->getMessage()), $url, Alerts::isHtmx() ? mod_nwi_list($tab, $section_id, $page_id) : '', 'error');
}
mod_nwi_done('TEXT:SUCCESS', $url);
