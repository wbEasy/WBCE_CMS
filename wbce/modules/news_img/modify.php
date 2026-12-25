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

// Must include code to stop this file being access directly
if (!defined('WB_PATH')) {
    exit("Cannot access this file directly");
}

require_once __DIR__.'/functions.inc.php';

// cleanup database (orphaned)
$database->query("DELETE FROM `".TABLE_PREFIX."mod_news_img_posts` WHERE `section_id` = '$section_id' and `title`=''");
$database->query("DELETE FROM `".TABLE_PREFIX."mod_news_img_groups` WHERE `section_id` = '$section_id' and `title`=''");

// overwrite php.ini on Apache servers for valid SESSION ID Separator
if (function_exists('ini_set')) {
    ini_set('arg_separator.output', '&amp;');
}

// tab to activate
$curr_tab = 'p';
if (isset($_REQUEST['tab']) && in_array($_REQUEST['tab'], array('g','s'))) {
    $curr_tab = $_REQUEST['tab'];
}

// help: README.md, README_DE.md … in the MarkdownWbce reader (core module)
$help = class_exists('MdReaderLink')
    ? MdReaderLink::file('/modules/news_img/README.md')->title('News with Images')
    : null;

I::insertJsFile(INCLUDE_URL.'/htmx/htmx.min.js', 'head_early', [], 'htmx-lib');
Alerts::ensureToastAssets();
I::loadPlugin('include/wbeSelect');
I::loadPlugin('include/wbeColoris');
I::loadPlugin('include/litebox');

$vars = mod_nwi_list_vars((int) $section_id, (int) $page_id);
echo mod_nwi_render('modify.twig', $vars + array(
    'tab'            => $curr_tab,
    'show_settings'  => $vars['settings']['show_settings_only_admins'] != 'Y' || $admin->isAdmin(),
    'help_url'       => $help ? $help->url() : '',
    'help_onclick'   => $help ? $help->popupOnclick() : '',
) + mod_nwi_list_posts((int) $section_id) + mod_nwi_list_groups((int) $section_id) + mod_nwi_list_tags((int) $section_id));
