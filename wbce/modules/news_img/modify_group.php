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

$group_id = mod_nwi_action_id('group_id', 'group');
// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_group_in_section($group_id, $section_id)) {
    mod_nwi_refuse($page_id);
}
$admin->print_header();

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

