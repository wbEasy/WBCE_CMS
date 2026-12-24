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

// Include WB admin wrapper script
require(WB_PATH.'/modules/admin.php');
$group_id = $admin->checkIDKEY('group_id', 0, 'GET', false, 'group');
if (!$group_id){
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS']
	 .' (IDKEY) '.__FILE__.':'.__LINE__,
         ADMIN_URL.'/pages/index.php');
    $admin->print_footer();
    exit();
}

// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_group_in_section($group_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

$FTAN = $admin->getFTAN();

$group = mod_nwi_get_group($group_id);

$groupImage = mod_nwi_group_image($group_id);

echo mod_nwi_render('modify_group.twig', array(
    'page_id'    => $page_id,
    'section_id' => $section_id,
    'group_id'   => $group_id,
    'FTAN'       => $FTAN,
    'group'      => $group,
    'image_url'  => $groupImage === '' ? '' : WB_URL.MEDIA_DIRECTORY.'/.news_img/'.$groupImage,
));

// Print admin footer
$admin->print_footer();

