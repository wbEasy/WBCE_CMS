<?php
/**
 * Saves the order of the posts or groups after a row was dragged
 * (backend_body.js). Answers {success, message}; a request that must not go
 * ahead gets what BackendAjax sends, which the backend shows by itself.
 */

require_once '../../../config.php';
require_once WB_PATH.'/framework/class.admin.php';

$admin = new admin('Pages', 'pages_modify', false);
if (!$admin->get_permission('news_img', 'module')) {
    BackendAjax::deny(BackendAjax::FORBIDDEN);
}
require_once dirname(__DIR__).'/functions.inc.php';

// Each list is redeemed with the purpose of its rows, and every row
// must belong to one news_img section on a page the user may
// administrate. All of it is checked before anything is written, so a
// bad entry leaves the order untouched.
$aLists = array(
    //  POST field   purpose   table                  id column   descending
    'post_id'  => array('post',  'mod_news_img_posts',  'post_id',  true),
    'group_id' => array('group', 'mod_news_img_groups', 'group_id', false),
);
$aUpdates = array();
foreach ($aLists as $sField => $aList) {
    list($sPurpose, $sTable, $sIdCol, $bDescending) = $aList;
    if (!isset($_POST[$sField])) {
        continue;
    }
    $aIds = array();
    foreach ((array) $_POST[$sField] as $recID) {
        $id = is_string($recID) ? intval($admin->checkIDKEY($recID, 0, 'key', true, $sPurpose)) : 0;
        if ($id <= 0) {
            BackendAjax::deny(BackendAjax::TOKEN_EXPIRED);
        }
        $aIds[] = $id;
    }
    $aSections = array();
    foreach ($aIds as $id) {
        $aSections[mod_nwi_owner_section($sPurpose, $id)] = true;
    }
    $iSection = (int) key($aSections);
    if (count($aSections) !== 1 || $iSection === 0 || !mod_nwi_may_manage_section($iSection)) {
        BackendAjax::deny(BackendAjax::FORBIDDEN);
    }
    $aUpdates[] = array($sTable, $sIdCol, $aIds, $bDescending);
}

foreach ($aUpdates as $aUpdate) {
    list($sTable, $sIdCol, $aIds, $bDescending) = $aUpdate;
    $i = $bDescending ? count($aIds) : 1;
    foreach ($aIds as $id) {
        $database->query(
            "UPDATE `{TP}" . $sTable . "` SET `position` = ? WHERE `" . $sIdCol . "` = ?",
            array($i, $id)
        );
        $i += $bDescending ? -1 : 1;
    }
}

$bSaved = $aUpdates && !$database->hasError();
header('Content-Type: application/json; charset=utf-8');
echo json_encode(array(
    'success' => $bSaved,
    'message' => $bSaved ? L_('TEXT:SUCCESS') : L_('TEXT:ERROR').' '.h((string) $database->getError()),
));
