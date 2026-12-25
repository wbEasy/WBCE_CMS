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

$tag_id = mod_nwi_action_id('tag_id', 'tag');
// The object must belong to the section modules/admin.php has checked
if (!mod_nwi_tag_in_section($tag_id, $section_id)) {
    mod_nwi_refuse($page_id);
}

// In the list: the tag's row, with fields to edit it or, after "cancel", without
if (Alerts::isHtmx()) {
    foreach (mod_nwi_list_tags($section_id)['tags'] as $tag) {
        if ((int) $tag['tag_id'] === $tag_id) {
            echo mod_nwi_render('_tag_row.twig', mod_nwi_list_vars($section_id, $page_id) + array(
                'tag'  => $tag,
                'edit' => empty($_POST['cancel']),
            ));
        }
    }
    exit;
}
I::loadPlugin('include/wbeColoris');
$admin->print_header();

$FTAN = $admin->getFTAN();

$tag = mod_nwi_get_tag($tag_id);

echo mod_nwi_render('modify_tag.twig', array(
    'page_id'    => $page_id,
    'section_id' => $section_id,
    'tag_id'     => $tag_id,
    'FTAN'       => $FTAN,
    'tag'        => $tag,
));

// Print admin footer
$admin->print_footer();

