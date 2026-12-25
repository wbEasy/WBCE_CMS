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

if (
       ! isset($_POST['action'])
    || ! isset($_POST['section_id'])
    || !isset($_POST['page_id'])
) {
    header("Location: ".ADMIN_URL."/pages/index.php");
    exit(0);
}

$admin_header = false;
require WB_PATH.'/modules/admin.php';
if (!$admin->checkFTAN()) {
    mod_nwi_bad_token();
}

// validate action
$known_actions = array(
    'copy',     'copy_with_tags', 'move', 'move_with_tags', 'delete',
    'activate', 'deactivate',     'tags', 'group',
    'clear_published_when', 'clear_published_until'
);
$action = $_POST['action'];
if (!in_array($action, $known_actions, true)) {
    mod_nwi_refuse($page_id);
}

if (empty($_POST['manage_posts'])) {
    mod_nwi_error('MOD_NEWS_IMG:NO_POSTS_MARKED', mod_nwi_overview_url($page_id));
}
// Every post id must belong to this section (modules/admin.php has checked
// that the section belongs to page_id and that the user may administer it);
// a single foreign id refuses the whole action.
$_POST['manage_posts'] = mod_nwi_posts_in_section($_POST['manage_posts'], $section_id);
if ($_POST['manage_posts'] === null) {
    mod_nwi_refuse($page_id);
}

if (isset($_POST['exec'])) {
    // "group" below switches $section_id to the target section
    $own_section_id = (int) $section_id;
    $own_page_id = (int) $page_id;
    switch($action) {
        case "copy":
            $result = mod_nwi_post_copy($section_id,$page_id);
            break;
        case "copy_with_tags":
            $result = mod_nwi_post_copy($section_id,$page_id,true);
            break;
        case "delete":
            $result = mod_nwi_post_delete($_POST['manage_posts']);
            break;
        case "activate":
            $result = mod_nwi_post_activate(1);
            break;
        case "deactivate":
            $result = mod_nwi_post_activate(0);
            break;
	case "clear_published_when":
	    $result = mod_nwi_post_clear('published_when');
	    break;
	case "clear_published_until":
	    $result = mod_nwi_post_clear('published_until');
	    break;
        case "move":
            $result = mod_nwi_post_move($section_id, $page_id);
            break;
        case "move_with_tags":
            $result = mod_nwi_post_move($section_id, $page_id, true);
            break;
        case "group":
            $result = false;
            $posts = array();
            $group = null;
            // get post IDs
            if(isset($_POST['manage_posts']) && is_array($_POST['manage_posts'])) {
                $posts = $_POST['manage_posts'];
            }
            // get group (target section/page may differ, see mod_nwi_parse_target())
            $target = mod_nwi_parse_target($_POST['group'] ?? null);
            if ($target === false) {
                mod_nwi_refuse($page_id);
            }
            if ($target !== null) {
                $group_id = $target['g'];
                $section_id = $target['s'];
                $page_id = $target['p'];
                $group = mod_nwi_get_group($group_id);
            }
						
            if(!empty($posts)) {
                foreach($posts as $post_id) {
                    // Update row
					if (empty($group)) {$group_id = 0; }
                    $database->query(sprintf(
                        "UPDATE `%smod_news_img_posts` ".
                        "SET `group_id`=%d WHERE `post_id`=%d",
                        TABLE_PREFIX,$group_id,intval($post_id)
                    ));
                }
                $result = true;
            }
            break;
        case "tags":
            $result = false;
            $posts = array();
            // get post IDs
            if(isset($_POST['manage_posts']) && is_array($_POST['manage_posts'])) {
                $posts = $_POST['manage_posts'];
            } else {
                return false;
            }
            $tags = mod_nwi_get_tags($section_id);
            // validate tag IDs
            $assign = isset($_POST['tags']) && is_array($_POST['tags']) ? array_values($_POST['tags']) : array();
            if(is_array($assign) && count($assign)>0) {
                for($i=count($assign)-1; $i>=0; $i--) {
                    if(!array_key_exists($assign[$i],$tags)) {
                        unset($assign[$i]);
                    }
                }
            }
            // save
            foreach($posts as $post_id) {
                foreach($assign as $tag_id) {
                    // Update row
                    $database->query(sprintf(
                        "REPLACE INTO `%smod_news_img_tags_posts`"
                        . " (`post_id`, `tag_id`) VALUES "
                        . " (%d, %d)",
                        TABLE_PREFIX, (int) $post_id, (int) $tag_id
                    ));
                }
            }
            $result = true;
            break;
    }
    // Search indexes re-read a section whose page changed (search_index.php):
    // this one, and the one posts were copied, moved or regrouped into.
    if ($result == true) {
        $admin->touchSection($own_section_id);
        $target = mod_nwi_parse_target($_POST['group'] ?? null);
        if (is_array($target) && in_array($action, ['copy', 'copy_with_tags', 'move', 'move_with_tags', 'group'], true)
            && (int) $target['s'] !== $own_section_id) {
            $admin->touchSection((int) $target['s']);
        }
    }
    if (!$result) {
        mod_nwi_error('TEXT:ERROR', mod_nwi_overview_url($page_id));
    }
    mod_nwi_done(
        $action === 'delete' ? 'TEXT:DELETED' : 'TEXT:SUCCESS',
        mod_nwi_overview_url($page_id),
        Alerts::isHtmx() ? mod_nwi_list('p', $own_section_id, $own_page_id) : ''
    );
}

// ask first, and for the target or the tags
$posts = array();
foreach ($_POST['manage_posts'] as $pid) {
    $post_data = mod_nwi_post_get($pid);
    $posts[$pid] = $post_data['title'];
}

list($groups,$pages) = mod_nwi_get_all_groups($section_id, $page_id);
$tags = mod_nwi_get_tags($section_id);

$vars = array(
    'page_id'        => $page_id,
    'section_id'     => $section_id,
    'FTAN'           => $admin->getFTAN(),
    'action'         => $action,
    'posts'          => $posts,
    'tags'           => $tags,
    'group_options'  => mod_nwi_group_options($groups, $pages, $section_id, $page_id),
    'selected_group' => $post_data['group_id'] ?? null,
    'in_list'        => Alerts::isHtmx(),
);

// htmx shows the question below the list
if (Alerts::isHtmx()) {
    echo mod_nwi_render('_manage_form.twig', $vars);
    exit;
}

$admin->print_header();
echo mod_nwi_render('manage_posts.twig', $vars);
$admin->print_footer();
