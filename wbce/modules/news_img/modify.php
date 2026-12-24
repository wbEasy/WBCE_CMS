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
$section_key = $admin->getIDKEY($section_id, 'section');

$FTAN = $admin->getFTAN();

// Create new order object and reorder
$order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
$order->clean($section_id);

$posts =  mod_nwi_posts_getall($section_id, true, '');
$num_posts = count($posts);
$import_sources = array();

// if there are already some posts, list them
if (!is_array($posts) || count($posts)<1) {
    // count groups
    $query_groups = $database->query("SELECT * FROM `".TABLE_PREFIX."mod_news_img_groups` WHERE `section_id` = '$section_id'");
    $num_groups = $query_groups->numRows();
    if ($num_groups == 0) {
        // news with images
        $query_nwi = $database->query(sprintf(
            "SELECT `section_id` FROM `%ssections`" .
            " WHERE `module` = 'news_img' AND `section_id` != '$section_id' ORDER BY `section_id` ASC",
            TABLE_PREFIX
        ));
        // classical news
        $query_news = $database->query(sprintf(
            "SELECT `section_id` FROM `%ssections`" .
            " WHERE `module` = 'news' ORDER BY `section_id` ASC",
            TABLE_PREFIX
        ));
        // topics
        $topics_names = array();
        $query_tables = $database->query("SHOW TABLES");
        while ($table_info = $query_tables->fetchRow(MYSQLI_BOTH)) {
            $table_name = $table_info[0];
            $topics_name=preg_replace('/'.TABLE_PREFIX.'mod_/', '', $table_name);
            $res = $database->query("SHOW COLUMNS FROM `$table_name` LIKE 'topic_id'");
            if (!empty($res) && $res->numRows() > 0) {
                $topics_names[] = $topics_name;
            }
        }
        
        $nwi_sections = array();
        $news_sections = array();
        $topics_sections = array();

        if ($query_nwi->numRows() > 0) {
            // Loop through possible sections
            while ($source = $query_nwi->fetchRow()) {
                $nwi_sections[] = $source;
            }
        }
        if ($query_news->numRows() > 0) {
            // Loop through possible sections
            while ($source = $query_news->fetchRow()) {
                $news_sections[] = $source;
            }
        }

        foreach ($topics_names as $topics_name) {
            $topics_sections[$topics_name] = array();
            $query_topics = $database->query(sprintf(
                "SELECT `section_id` FROM `%ssections`" .
                " WHERE `module` = '$topics_name' ORDER BY `section_id` ASC",
                TABLE_PREFIX
            ));
            if ($query_topics->numRows() > 0) {
                // Loop through possible sections
                while ($source = $query_topics->fetchRow()) {
                    $topics_sections[$topics_name][] = $source;
                }
            }
        }

        // offer only sources the user may manage; import.php checks the same
        $mayImport = function ($source) { return mod_nwi_may_import_from($source['section_id']); };
        $sources = array('News with Images' => $nwi_sections, '(classical) News' => $news_sections) + $topics_sections;
        foreach ($sources as $label => $list) {
            $list = array_filter($list, $mayImport);
            if (count($list) > 0) {
                $import_sources[] = array('label' => $label, 'sections' => array_column($list, 'section_id'));
            }
        }
    }
}

// groups
$order = new order(TABLE_PREFIX.'mod_news_img_groups', 'position', 'group_id', 'section_id');
$order->clean($section_id);

// Loop through existing groups
$groups = mod_nwi_get_groups(intval($section_id));

// tab to activate
$curr_tab = 'p';
if (isset($_REQUEST['tab']) && in_array($_REQUEST['tab'], array('g','s'))) {
    $curr_tab = $_REQUEST['tab'];
}

// existing tags
$tags = mod_nwi_get_tags($section_id);
$tags = mod_nwi_tag_sort($tags, 'tag', 'asc', true);
foreach ($tags as $i => $tag) {
    $tags[$i]['id_key'] = (defined('WB_VERSION') && (version_compare(WB_VERSION, '2.8.3', '>')))
        ? $tag['tag_id']
        : $admin->getIDKEY($tag['tag_id'], 'tag');
}

// settings
$settings = mod_nwi_settings_get($section_id);

echo mod_nwi_render('modify.twig', array(
    'page_id'        => $page_id,
    'section_id'     => $section_id,
    'section_key'    => $section_key,
    'FTAN'           => $FTAN,
    'tab'            => $curr_tab,
    'settings'       => $settings,
    'show_settings'  => $settings['show_settings_only_admins'] != 'Y' || $admin->isAdmin(),
    'is_admin_group' => in_array(1, $admin->get_groups_id()),
    'posts'          => $posts,
    'num_posts'      => $num_posts,
    'groups'         => $groups,
    'num_groups'     => count($groups),
    'tags'           => $tags,
    'import_sources' => $import_sources,
));
