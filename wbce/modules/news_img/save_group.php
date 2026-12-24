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

global $allowed_suffixes;

require_once __DIR__.'/functions.inc.php';

// Get id
if (!isset($_POST['group_id']) or !is_numeric($_POST['group_id'])) {
    header("Location: ".ADMIN_URL."/pages/index.php");
    exit(0);
} else {
    $group_id = intval($_POST['group_id']);
}

// Include WB admin wrapper script
$update_when_modified = true; // Tells script to update when this page was last updated
$admin_header = false;
require WB_PATH.'/modules/admin.php';

if (!defined('CAT_PATH')) {
    if (!$admin->checkFTAN()) {
        $admin->print_header();
        $admin->print_error(
            $MESSAGE['GENERIC_SECURITY_ACCESS']
         .' (FTAN) '.__FILE__.':'.__LINE__,
             ADMIN_URL.'/pages/index.php'
        );
        $admin->print_footer();
        exit();
    } else {
        $admin->print_header();
    }
}

// The object must belong to the section modules/admin.php has checked
if ($group_id > 0 && !mod_nwi_group_in_section($group_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

// Validate all fields
if ($admin->get_post('title') == '') {
    $admin->print_error($MESSAGE['GENERIC_FILL_IN_ALL'], WB_URL.'/modules/news_img/modify_group.php?page_id='.$page_id.'&section_id='.$section_id.'&group_id='.$admin->getIDKEY($group_id, 'group').'&tab=g');
    $admin->print_footer();
    exit();
} else {
    $title = mod_nwi_escapeString($admin->get_post('title'));
    $active = mod_nwi_escapeString($admin->get_post('active'));
    $title = strip_tags($title);
}

// Update row
$database->query(sprintf(
    "UPDATE `%smod_news_img_groups` SET `title`='$title', `active`='$active' WHERE `group_id`='$group_id'",
    TABLE_PREFIX
));

// Check if the user uploaded an image or wants to delete one
if (isset($_FILES['image']['tmp_name']) && $_FILES['image']['tmp_name'] != '') {
    // Get real filename and set new filename
    $filename = $_FILES['image']['name'];
    $suffix   = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
    $new_filename = WB_PATH.MEDIA_DIRECTORY.'/.news_img/image'.$group_id.'.'.$suffix;
    if(!in_array($suffix,$allowed_suffixes)) {
        $admin->print_error($MESSAGE['GENERIC_FILE_TYPE'].' JPG (JPEG), GIF, PNG, WebP, AVIF');
    }
    // Make sure the target directory exists
    make_dir(WB_PATH.MEDIA_DIRECTORY.'/.news_img');
    // Upload image
    move_uploaded_file($_FILES['image']['tmp_name'], $new_filename);
    // Upright, as large as the preview images, and in the chosen format
    $settings = mod_nwi_settings_get($section_id);
    list($previewwidth, $previewheight) = mod_nwi_get_sizes($section_id);
    try {
        $fitted = MediaEditor::fit(
            $new_filename, basename($new_filename), (int) $previewwidth, (int) $previewheight,
            mod_nwi_img_format($settings), 0, $settings['crop_preview'] === 'Y'
        )['name'];
    } catch (DomainException) {
        unlink($new_filename);
        $admin->print_error($MESSAGE['GENERIC_FILE_TYPE'].' JPG (JPEG), GIF, PNG, WebP, AVIF');
    }
    if ($fitted !== basename($new_filename)) {
        rename($new_filename, dirname($new_filename).'/'.$fitted);
    }
    // an earlier image in another format
    foreach ($allowed_suffixes as $ext) {
        $file = WB_PATH.MEDIA_DIRECTORY.'/.news_img/image'.$group_id.'.'.$ext;
        if (basename($file) !== $fitted && is_file($file)) {
            unlink($file);
        }
    }
}
if (isset($_POST['delete_image']) and $_POST['delete_image'] != '') {
    while (($file = mod_nwi_group_image($group_id)) !== '' && unlink(WB_PATH.MEDIA_DIRECTORY.'/.news_img/'.$file)) {
        // every format there is
    }
}

if ($database->is_error()) {
    $admin->print_error($database->get_error(), WB_URL.'/modules/news_img/modify_group.php?page_id='.$page_id.'&section_id='.$section_id.'&group_id='.$admin->getIDKEY($group_id, 'group').'&tab=g');
} else {
    $admin->print_success($TEXT['SUCCESS'], ADMIN_URL.'/pages/modify.php?page_id='.$page_id.'&tab=g');
}

// Print admin footer
$admin->print_footer();
