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

global $section_id;

require_once __DIR__.'/functions.inc.php';
require_once WB_PATH .'/framework/module.functions.php';

$admin_header = false;
require WB_PATH.'/modules/admin.php';

$source_id = 0;
if (isset($_POST['source_id'])) {
    if (!$admin->checkFTAN()) {
        mod_nwi_bad_token();
    }
    $source_id = max(0, (int) $_POST['source_id']);
} elseif ((int) $admin->checkIDKEY('section_key', 0, 'GET', true, 'section') !== $section_id) {
    // the key stays valid: the form stays open after saving, a reload is fine
    mod_nwi_bad_token();
}

// get settings
$settings = mod_nwi_settings_get($source_id>0?$source_id:$section_id);

// Check if user has permission to modify the page settings
if (!$admin->isAdmin() && $settings['show_settings_only_admins'] == 'Y') {
    mod_nwi_refuse($page_id);
}

I::insertJsFile(INCLUDE_URL.'/htmx/htmx.min.js', 'head_early', [], 'htmx-lib');
Alerts::ensureToastAssets();
I::loadPlugin('include/wbeSelect');
$admin->print_header();

$settings['posts_per_page'] = mod_nwi_posts_per_page((int) $settings['posts_per_page']);

// extract width and height
$previewwidth = $previewheight = $thumbwidth = $thumbheight = '';
if (substr_count($settings['resize_preview'], 'x')>0) {
    list($previewwidth, $previewheight) = explode('x', $settings['resize_preview'], 2);
}
if (substr_count($settings['imgthumbsize'], 'x')>0) {
    list($thumbwidth, $thumbheight) = explode('x', $settings['imgthumbsize'], 2);
}

// default image sizes
$SIZES['50']  = '50x50px';
$SIZES['100'] = '100x100px';
$SIZES['150'] = '150x150px';
$SIZES['200'] = '200x200px';
$SIZES['350'] = '350x350px';
$SIZES['500'] = '500x500px';

// the largest file an upload accepts, in bytes; 0 = any. Sections used to get
// PHP's upload limit here: from 100 MB on that limits nothing.
$max_size = (int) $settings['imgmaxsize'];
if ($max_size >= 100 * 1048576) {
    $max_size = 0;
}
$max_sizes = array(0 => L_('MOD_NEWS_IMG:MAX_SIZE_ANY'));
foreach (array(5, 10, 20) as $mb) {
    $max_sizes[$mb * 1048576] = $mb.' MB';
}
if (!isset($max_sizes[$max_size])) {   // a limit set before stays on offer
    $max_sizes[$max_size] = $max_size < 1048576
        ? round($max_size / 1024).' KB'
        : round($max_size / 1048576, 1).' MB';
    ksort($max_sizes);
}

// formats this server can convert images to
$convert_formats = array_intersect_key(array('webp' => 'WebP', 'avif' => 'AVIF'), array_flip(MediaEditor::formats()));
$convert_to      = array_key_exists(mod_nwi_img_format($settings), $convert_formats) ? mod_nwi_img_format($settings) : '';

$FTAN = $admin->getFTAN();

// get available views
if(defined('CAT_PATH')) {
    $views = CAT_Helper_Directory::getDirectories(__DIR__.'/views',__DIR__.'/views/');
} else {
    $dirs = array_filter(glob(__DIR__.'/views/*'), 'is_dir');
    foreach($dirs as $dir) {
        $views[] = pathinfo($dir,PATHINFO_FILENAME);
    }
}

echo mod_nwi_render('modify_settings.twig', array(
    'page_id'         => $page_id,
    'section_id'      => $section_id,
    'FTAN'            => $FTAN,
    'settings'        => $settings,
    'orders'          => mod_nwi_orders(),
    'has_gd'          => extension_loaded('gd') && function_exists('imageCreateFromJpeg'),
    'sizes'           => $SIZES,
    'preview'         => array($previewwidth, $previewheight),
    'thumb'           => array($thumbwidth, $thumbheight),
    'max_size'        => $max_size,
    'max_sizes'       => $max_sizes,
    'convert_formats' => $convert_formats,
    'convert_to'      => $convert_to,
    'views'           => $views,
    'editor_fields'   => mod_nwi_editor_fields(),
    'editors'         => WysiwygEditor::choices(),
    'editor_default'  => WysiwygEditor::defaultLabel(),
    'editor_chosen'   => array_map(array('WysiwygEditor', 'resolveChoice'), mod_nwi_editor_choices($settings)),
));

// Print admin footer
$admin->print_footer();
