<?php

require_once __DIR__.'/../../config.php';

// Include WB functions file
require_once WB_PATH.'/framework/functions.php';

// Include the ordering class
require_once WB_PATH.'/framework/class.order.php';

// load module language file
require __DIR__ . '/languages/EN.php';
$lang = __DIR__ . '/languages/' . LANGUAGE . '.php';
if(file_exists($lang)) {
    require $lang;
}

// the same texts for the Twig templates: {{ L_('MOD_NEWS_IMG:KEY') }}
Lang::loadLanguage(__DIR__);

global $allowed_suffixes;
$allowed_suffixes = array('jpg','jpeg','gif','png','webp','avif');

$mod_nwi_file_dir = WB_PATH.MEDIA_DIRECTORY.'/.news_img/';
$mod_nwi_thumb_dir = WB_PATH.MEDIA_DIRECTORY.'/.news_img/thumb/';

// ========== Templates ========================================================

/**
 * Render a template of the folder twig/.
 *
 * @param   string  $template
 * @param   array   $vars
 * @return  string
 **/
function mod_nwi_render(string $template, array $vars = []): string
{
    static $twig = null;
    $twig ??= getTwig(__DIR__.'/twig/');
    return $twig->render($template, $vars);
}   // end function mod_nwi_render()

// ========== Answers of the backend scripts ===================================
//
// The lists and forms send their requests with htmx. It gets a toast and, where
// the page has changed, the new HTML. A normal page call (no JavaScript, or a
// form with an upload) is sent on to $url, and the next page shows the toast.
// So the scripts include modules/admin.php with $admin_header = false.
//
// $message: a language key such as 'TEXT:SUCCESS', or HTML.

/** Address of the lists: tab 'p' posts, 'g' groups, 's' tags. */
function mod_nwi_overview_url($page_id, string $tab = 'p'): string
{
    return ADMIN_URL.'/pages/modify.php?page_id='.(int) $page_id.($tab === 'p' ? '' : '&tab='.$tab);
}

/** Address of the form of a post. */
function mod_nwi_post_url($post_id, $section_id, $page_id): string
{
    global $admin;
    return WB_URL.'/modules/news_img/modify_post.php?page_id='.(int) $page_id.'&section_id='.(int) $section_id
        .'&post_id='.$admin->getIDKEY((int) $post_id, 'post');
}

/**
 * Where "view" in the backend header leads for a post: to its own page, or to
 * the page of the section while the post has none (inactive).
 */
function mod_nwi_view_url($post_id, $page_id): string
{
    global $database;
    // the same rules as for [news_img:NN] tokens
    return LinkResolver::providerFor('news_img')?->resolve((int) $post_id)
        ?? page_link((string) $database->fetchValue("SELECT `link` FROM `{TP}pages` WHERE `page_id` = ?", [(int) $page_id]));
}

/** The link of a post in the parts the form shows: base/<name>suffix. */
function mod_nwi_link_parts(string $link, $post_id): array
{
    $base = explode('/', $link);
    $name = array_pop($base);
    if (strlen(PAGE_SPACER)) {
        $words = explode(PAGE_SPACER, $name);
        array_pop($words);
        $name = implode(PAGE_SPACER, $words);
    }
    return array('base' => implode('/', $base), 'name' => $name, 'suffix' => PAGE_SPACER.$post_id.PAGE_EXTENSION);
}

/** Do the posts of the section have a gallery? */
function mod_nwi_has_gallery(array $settings): bool
{
    return ($settings['use_gallery'] ?? 'Y') !== 'N';
}

/**
 * The gallery images of a post as the website sees them: none if the section
 * has no gallery. The stored images stay, see mod_nwi_img_get_by_post().
 */
function mod_nwi_gallery_images(int $post_id, int $section_id, bool $render = false): array
{
    return mod_nwi_has_gallery(mod_nwi_settings_get($section_id))
        ? mod_nwi_img_get_by_post($post_id, $render)
        : [];
}

/** The upload fields of a post, with the saved images; no gallery field without a gallery. */
function mod_nwi_image_fields(int $section_id, int $post_id): array
{
    global $database;
    $image = (string) $database->fetchValue("SELECT `image` FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?", [$post_id]);
    return array(
        'preview' => mod_nwi_img_area($section_id, $post_id, true)->render('preview', $image !== '' ? '.news_img/'.$image : ''),
        'gallery' => mod_nwi_has_gallery(mod_nwi_settings_get($section_id))
            ? mod_nwi_img_area($section_id, $post_id, false)->render('gallery', mod_nwi_img_saved($post_id))
            : '',
    );
}

/**
 * Done: toast, and $html for the place the request names (hx-target); without
 * $html the page stays as it is.
 */
function mod_nwi_done(string $message, string $url, string $html = '', string $type = 'success'): never
{
    if (!Alerts::isHtmx()) {
        mod_nwi_leave($message, $url, $type);
    }
    (new Alerts())->toast($message, $type);
    if ($html === '') {
        header('HX-Reswap: none');
    }
    echo $html;
    exit;
}

/** Done, and on to another page, also with htmx. */
function mod_nwi_leave(string $message, string $url, string $type = 'success'): never
{
    (new Alerts())->sessionToast($message, $type);
    header((Alerts::isHtmx() ? 'HX-Redirect: ' : 'Location: ').$url);
    exit;
}

/**
 * It did not work: a toast that stays until it is closed. With $place, the id
 * of an element, htmx shows the message there instead, next to the field.
 */
function mod_nwi_error(string $message, string $url, string $place = ''): never
{
    if ($place === '' || !Alerts::isHtmx()) {
        mod_nwi_done($message, $url, '', 'error');
    }
    header('HX-Retarget: #'.$place);
    header('HX-Reswap: innerHTML show:none');
    echo (new Alerts())->error($message)->renderFragment();
    exit;
}

/** Goes on only if the database has no error to report. */
function mod_nwi_check_db(string $url): void
{
    global $database;
    if ($database->hasError()) {
        mod_nwi_error(h((string) $database->getError()), $url);
    }
}

/**
 * Posts per page as the settings offer them: 0 (unlimited) to 100 in steps
 * of 5. Other numbers go to the nearest step, but never to unlimited.
 */
function mod_nwi_posts_per_page(int $number): int
{
    return $number < 1 ? 0 : max(5, min(100, (int) round($number / 5) * 5));
}

/** Format of start and end in the date picker, and of both in the list of posts. */
function mod_nwi_picker_format(): string
{
    return match (DATE_FORMAT) {
        'd.m.Y', 'd M Y', 'l, jS F, Y', 'jS F, Y', 'D M d, Y', 'd-m-Y', 'd/m/Y' => 'd.m.Y H:i',
        'm/d/Y', 'm-d-Y', 'M d Y', 'm.d.Y' => 'm/d/Y H:i',
        default => 'Y-m-d H:i',
    };
}

/** A time in that format; '' for 0, no limit. */
function mod_nwi_picker_date($time): string
{
    return (int) $time ? date(mod_nwi_picker_format(), (int) $time + TIMEZONE) : '';
}

// ========== The three lists (tabs) of a section ==============================

/** What the templates of all three lists need. */
function mod_nwi_list_vars(int $section_id, int $page_id): array
{
    global $admin, $database;
    parse_str($admin->getFTAN(false), $token);
    return array(
        'page_id'        => $page_id,
        'section_id'     => $section_id,
        'mod_url'        => WB_URL.'/modules/news_img/',
        'ids'            => 'page_id='.$page_id.'&amp;section_id='.$section_id,
        'section_key'    => $admin->getIDKEY($section_id, 'section'),
        'FTAN'           => $admin->getFTAN(),
        // the same for requests that do not come from a form (hx-vals)
        'post_vars'      => json_encode(array('page_id' => $page_id, 'section_id' => $section_id) + $token),
        'settings'       => mod_nwi_settings_get($section_id),
        'orders'         => mod_nwi_orders(),
        // without groups the list of posts has no column for them
        'has_groups'     => (int) $database->fetchValue(
            "SELECT COUNT(*) FROM `{TP}mod_news_img_groups` WHERE `section_id` = ?", [$section_id]
        ) > 0,
        'is_admin_group' => in_array(1, $admin->get_groups_id()),
    );
}

/** The posts, and if there is nothing at all yet, where they can come from. */
function mod_nwi_list_posts(int $section_id): array
{
    $order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
    $order->clean($section_id);
    // no title: a new post, still open in another tab
    $posts = mod_nwi_posts_getall($section_id, true, " AND `title` != ''");
    $tags  = mod_nwi_tags_by_post($section_id);
    foreach ($posts as $i => $post) {
        $posts[$i]['tag_list'] = $tags[$post['post_id']] ?? array();
    }
    return array(
        'posts'          => $posts,
        'import_sources' => $posts || mod_nwi_get_groups($section_id) ? array() : mod_nwi_import_sources($section_id),
    );
}

function mod_nwi_list_groups(int $section_id): array
{
    $order = new order(TABLE_PREFIX.'mod_news_img_groups', 'position', 'group_id', 'section_id');
    $order->clean($section_id);
    $groups = mod_nwi_get_groups($section_id);
    return array('groups' => $groups, 'num_groups' => count($groups));
}

function mod_nwi_list_tags(int $section_id): array
{
    global $admin;
    $tags = mod_nwi_tag_sort(mod_nwi_get_tags($section_id), 'tag', 'asc', true);
    foreach ($tags as $i => $tag) {
        $tags[$i]['id_key'] = $admin->getIDKEY($tag['tag_id'], 'tag');
    }
    return array('tags' => $tags, 'num_tags' => count($tags));
}

/**
 * A list as HTML, to replace the one on the page. Groups and tags bring the
 * number on their tab with them.
 *
 * @param  string  $tab    'p' posts, 'g' groups, 's' tags
 * @param  bool    $added  put the cursor into the field for the next entry
 */
function mod_nwi_list(string $tab, int $section_id, int $page_id, bool $added = false): string
{
    list($template, $rows) = match ($tab) {
        'g'     => array('modify_groups.twig', mod_nwi_list_groups($section_id)),
        's'     => array('modify_tags.twig', mod_nwi_list_tags($section_id)),
        default => array('modify_posts.twig', mod_nwi_list_posts($section_id)),
    };
    $vars = mod_nwi_list_vars($section_id, $page_id) + $rows + array('added' => $added);
    $html = mod_nwi_render($template, $vars);
    if ($tab === 'g' || $tab === 's') {
        $html .= mod_nwi_render('_tab_count.twig', $vars + array(
            'tab'    => $tab,
            'number' => $tab === 'g' ? $rows['num_groups'] : $rows['num_tags'],
            'oob'    => true,
        ));
    }
    return $html;
}

/** The list of posts on top of another one: it shows groups and tags. */
function mod_nwi_list_posts_too(int $section_id, int $page_id): string
{
    return '<div id="nwi_'.$section_id.'_p" hx-swap-oob="innerHTML">'.mod_nwi_list('p', $section_id, $page_id).'</div>';
}

/**
 * The tags of all posts of a section, or of one of them, with a single query.
 *
 * @return array  post_id => rows of mod_news_img_tags, sorted by name
 */
function mod_nwi_tags_by_post(int $section_id, int $post_id = 0): array
{
    global $database;
    $rows = $database->fetchAll(
        "SELECT `tp`.`post_id`, `t`.`tag_id`, `t`.`tag`, `t`.`tag_color`"
        . " FROM `{TP}mod_news_img_tags_posts` AS `tp`"
        . " JOIN `{TP}mod_news_img_tags` AS `t` ON `t`.`tag_id` = `tp`.`tag_id`"
        . " JOIN `{TP}mod_news_img_posts` AS `p` ON `p`.`post_id` = `tp`.`post_id`"
        . " WHERE `p`.`section_id` = ?" . ($post_id ? " AND `p`.`post_id` = ?" : ''),
        $post_id ? [$section_id, $post_id] : [$section_id]
    );
    $tags = array();
    foreach (mod_nwi_tag_sort($rows ?: array(), 'tag', 'asc', true) as $row) {
        $tags[$row['post_id']][] = $row;
    }
    return $tags;
}

/** One row of the list of posts. */
function mod_nwi_list_post_row(int $post_id, int $section_id, int $page_id): string
{
    $post = mod_nwi_posts_getall($section_id, true, ' AND `t1`.`post_id` = '.$post_id)[0] ?? null;
    return $post === null ? '' : mod_nwi_render('_post_row.twig', mod_nwi_list_vars($section_id, $page_id) + array(
        'post' => $post + array('tag_list' => mod_nwi_tags_by_post($section_id, $post_id)[$post_id] ?? array()),
    ));
}

/**
 * Sections whose content can be imported: news_img, classic news and topics,
 * only those the user may manage; import.php checks the same.
 *
 * @return list<array{label: string, sections: list<int>}>
 */
function mod_nwi_import_sources(int $section_id): array
{
    global $database;
    $import_sources = array();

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
    return $import_sources;
}

// ========== Tag Sorting helper ===============================================
 /**
 * sort an array
 *
 * @access public
 * @param  array   $array          - array to sort
 * @param  mixed   $index          - key to sort by
 * @param  string  $order          - 'asc' (default) || 'desc'
 * @param  boolean $natsort        - default: false
 * @param  boolean $case_sensitive - sort case sensitive; default: false
 *
 **/
function mod_nwi_tag_sort($array, $index, $order='asc', $natsort=false, $case_sensitive=false)
{
	if (is_array($array) && count($array)) {
		foreach (array_keys($array) as $key) {
			$temp[$key] = $array[$key][$index];
		}
		if (!$natsort) {
			($order=='asc') ? asort($temp) : arsort($temp);
		} else {
			($case_sensitive) ? natsort($temp) : natcasesort($temp);
			if ($order != 'asc') {
				$temp = array_reverse($temp, true);
			}
		}
		foreach (array_keys($temp) as $key) {
			(is_numeric($key)) ? $sorted[]=$array[$key] : $sorted[$key]=$array[$key];
		}
		return $sorted;
	}
	return $array;
}   // end function mod_nwi_tag_sort()

// ========== Groups ===========================================================

/**
 * get groups for section with ID $section_id
 *
 * @param   int   $section_id
 * @return
 **/
function mod_nwi_get_group(int $group_id) : array
{
    global $database;
    $query = $database->query(sprintf(
        "SELECT * FROM `%smod_news_img_groups` " .
        "WHERE `group_id`=%d",
        TABLE_PREFIX,$group_id
    ));
    if ($query->numRows() > 0) {
        return $query->fetchRow();
    }
    return array();
}   // end function mod_nwi_get_groups()

/**
 * get groups for section with ID $section_id
 *
 * @param   int   $section_id
 * @return
 **/
function mod_nwi_get_groups(int $section_id) : array
{
    global $database, $admin;
    $groups = array();
    $query = $database->query(sprintf(
        "SELECT * FROM `%smod_news_img_groups` " .
        "WHERE `section_id`=%d ORDER BY `position` ASC",
        TABLE_PREFIX,
        $section_id
    ));
    if ($query->numRows() > 0) {
        // Loop through groups
        while ($group = $query->fetchRow()) {
            $group['id_key'] = $admin->getIDKEY($group['group_id'], 'group');
            if (defined('WB_VERSION') && (version_compare(WB_VERSION, '2.8.3', '>'))) {
                $group['id_key'] = $group['group_id'];
            }
            $groupImage = mod_nwi_group_image($group['group_id']);
            $group['image'] = $groupImage === '' ? '' : WB_URL.MEDIA_DIRECTORY.'/.news_img/'.$groupImage;
            $groups[] = $group;
        }
    }
    return $groups;
}   // end function mod_nwi_get_groups()

/**
 * get groups for all NWI sections on all pages
 *
 * result array:
 * page_id => array of groups
 *
 * @param   int   $section_id
 * @param   int   $page_id
 * @return  array
 **/
function mod_nwi_get_all_groups($section_id, $page_id)
{
    global $database, $admin;

    $groups = array();
    $pages = array();

    // get groups for this section
    if($section_id != 0) {
    $groups[$page_id] = array();
    $groups[$page_id][$section_id] = mod_nwi_get_groups(intval($section_id));
    }

    // get all other NWI sections
    $sections = mod_nwi_sections();
    foreach($sections as $sect) {
        if($sect['section_id'] != $section_id) { // skip current
            $groups[$sect['page_id']] = array();
            // groups
            $groups[$sect['page_id']][$sect['section_id']] = mod_nwi_get_groups(intval($sect['section_id']));
            // get page details for the dropdown
            $pid = intval($sect['page_id']);
            $page_title = "";
            $page_details = "";
            if ($pid != 0) { // find out the page title and print separator line
                $page_details = $admin->get_page_details($pid);
                if (!empty($page_details)) {
                    $page_title = isset($page_details['page_title'])
                                ? $page_details['page_title']
                                : ( isset($page_details['menu_title'])
                                    ? $page_details['menu_title']
                                    : "" );
                }
                $pages[$pid] = $page_title;
            }
        }
    }
    return array($groups,$pages);
}   // end function mod_nwi_get_all_groups()

/**
 * Options of the group select (twig/_group_select.twig), in the order they
 * are shown: this section first, then the other news sections of the site,
 * page by page.
 *
 * "value" is what mod_nwi_parse_target() reads.
 *
 * @param   array  $groups      both from mod_nwi_get_all_groups()
 * @param   array  $pages
 * @param   int    $section_id
 * @param   int    $page_id
 * @return  array
 **/
function mod_nwi_group_options($groups, $pages, $section_id, $page_id): array
{
    $value = function ($group, $section, $page) {
        return urlencode(serialize(array('g' => $group, 's' => $section, 'p' => $page)));
    };

    $options = array(array(
        'kind'       => 'none',
        'current'    => true,
        'section_id' => $section_id,
        'value'      => $value('', $section_id, $page_id),
    ));
    foreach ($groups as $pageID => $sects) { // note: current page is on top
        if ($pageID != $page_id) {
            $options[] = array('kind' => 'page', 'page_id' => $pageID, 'page_title' => $pages[$pageID] ?? '');
        }
        foreach ($sects as $sectionID => $grps) {
            if ($sectionID != $section_id) {
                $options[] = array(
                    'kind'       => 'none',
                    'current'    => false,
                    'section_id' => $sectionID,
                    'value'      => $value('', $sectionID, $pageID),
                );
            }
            foreach ($grps as $group) {
                $options[] = array(
                    'kind'       => 'group',
                    'group_id'   => $group['group_id'],
                    'title'      => $group['title'],
                    'section_id' => $sectionID,
                    'value'      => $value(intval($group['group_id']), $sectionID, $pageID),
                );
            }
        }
    }
    return $options;
}   // end function mod_nwi_group_options()

// ========== Tags =============================================================

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_get_tag($tag_id)
{
    global $database;
    $query_tags = $database->query(sprintf(
        "SELECT *, " .
        "(SELECT GROUP_CONCAT(`section_id`) FROM `%smod_news_img_tags_sections` AS `t2` WHERE `tag_id`=%d) as `sections` " .
        "FROM `%smod_news_img_tags` AS t1 ".
        "WHERE `tag_id`=%d",
        TABLE_PREFIX,intval($tag_id),TABLE_PREFIX,intval($tag_id)
    ));
    if (!empty($query_tags) && $query_tags->numRows() > 0) {
        return $query_tags->fetchRow();
    }
}   // end function mod_nwi_get_tag()

/**
 * get existing tags for current section
 * @param  int   $section_id
 * @param  bool  $alltags
 * @return array
 **/
function mod_nwi_get_tags($section_id=null,$alltags=false) {
    global $database;
    $tags = array();
    $where = "WHERE `section_id`=0";
    if(!empty($section_id)) {
        $section_id = intval($section_id);
        $where .= " OR `section_id` = '$section_id'";
    }
    if($alltags===true) {
        $where = null;
    }
    $query_tags = $database->query(sprintf(
        "SELECT * FROM `%smod_news_img_tags` AS t1 " .
        "JOIN `%smod_news_img_tags_sections` AS t2 " .
        "ON t1.tag_id=t2.tag_id ".
        $where, TABLE_PREFIX, TABLE_PREFIX
    ));
    if (!empty($query_tags) && $query_tags->numRows() > 0) {
        while($t = $query_tags->fetchRow()) {
            $tags[$t['tag_id']] = $t;
        }
    }
    return $tags;
}   // end function mod_nwi_get_tags()

/**
 * get tags for given post
 * @param  int   $post_id
 * @return array
 **/
function mod_nwi_get_tags_for_post($post_id)
{
    global $database;
    $tags = array();

    $query_tags = $database->query(sprintf(
        "SELECT  t1.*, t4.`page_id` " .
        "FROM `%smod_news_img_tags` AS t1 " .
        "JOIN `%smod_news_img_tags_posts` AS t2 " .
        "ON t1.`tag_id`=t2.`tag_id` ".
        "JOIN `%smod_news_img_posts` AS t3 ".
        "ON t2.`post_id`=t3.`post_id` ".
        "JOIN `%ssections` AS t4 ".
        "ON t3.`section_id`=t4.`section_id` ".
        "WHERE t2.`post_id`=%d",
        TABLE_PREFIX, TABLE_PREFIX, TABLE_PREFIX, TABLE_PREFIX, $post_id
    ));

    if (!empty($query_tags) && $query_tags->numRows() > 0) {
        while($t = $query_tags->fetchRow()) {
            $tags[$t['tag_id']] = $t;
        }
    }
	$tags = mod_nwi_tag_sort($tags, 'tag', 'asc', true);
    return $tags;
}   // end function mod_nwi_get_tags_for_post()


/**
 * check if tag is valid for given section
 * @param  int    $section_id
 * @param  string $tag
 * @return bool
 **/
function mod_nwi_tag_exists(int $section_id, string $tag)
{
    global $database;
    $sql   = sprintf(
        "SELECT * FROM `%smod_news_img_tags` AS t1 " .
        "JOIN `%smod_news_img_tags_sections` AS t2 " .
        "ON `t1`.`tag_id`=`t2`.`tag_id` " .
        "WHERE `tag`='%s' ".
        "AND (`t2`.`section_id`=%d OR `t2`.`section_id`=0)",
        TABLE_PREFIX, TABLE_PREFIX, $tag, $section_id
    );
    $query = $database->query($sql);
    if (!empty($query) && $query->numRows() > 0) {
        return true;
    }
    return false;
}   // end function mod_nwi_tag_exists()

// ========== Users ============================================================
/**
 *
 * @access 
 * @return
 **/
 function mod_nwi_users_get()
{
    global $database;
    $users = array();
    $query_users = $database->query(sprintf(
        "SELECT `user_id`,`username`,`display_name`,`email` FROM `%susers`",
        TABLE_PREFIX
    ));
    if(!empty($query_users) && $query_users->numRows() > 0) {
        while($user = $query_users->fetchRow()) {
            // Insert user info into users array
            $user_id = $user['user_id'];
            $users[$user_id]['username'] = $user['username'];
            $users[$user_id]['display_name'] = $user['display_name'];
            $users[$user_id]['email'] = $user['email'];
        }
    }
    return $users;
}   // end function mod_nwi_users_get()


// ========== Images ===========================================================

function mod_nwi_img_copy($source, $dest){
    if(is_dir($source)) {
        $dir_handle=opendir($source);
        while($file=readdir($dir_handle)){
            if($file!="." && $file!=".."){
                if(is_dir($source."/".$file)){
                    if(!is_dir($dest."/".$file)){
                        mkdir($dest."/".$file);
                    }
                    mod_nwi_img_copy($source."/".$file, $dest."/".$file);
                } else {
                    copy($source."/".$file, $dest."/".$file);
                }
            }
        }
        closedir($dir_handle);
    } else {
        if(file_exists($source))
            copy($source, $dest);
    }
}

function mod_nwi_img_get($pic_id)
{
    global $database;
    $query_img = $database->query(sprintf(
        "SELECT * FROM `%smod_news_img_img` " .
        "WHERE `id` = %d",
        TABLE_PREFIX,intval($pic_id)
    ));
    if (!empty($query_img) && $query_img->numRows() > 0) {
        return $query_img->fetchRow();
    }
    return array();
}

function mod_nwi_img_makedir($dir, $with_thumb=true)
{
    if (make_dir($dir)) {
        // Add a index.php file to prevent directory spoofing
        $content = ''.
"<?php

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

header('Location: ../');
?>";
        $handle = fopen($dir.'/index.php', 'w');
        fwrite($handle, $content);
        fclose($handle);
        change_mode($dir.'/index.php', 'file');
    }
    if ($with_thumb) {
        $dir .= '/thumb';
        if (make_dir($dir)) {
            // Add a index.php file to prevent directory spoofing
            $content = ''.
"<?php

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

header('Location: ../');
?>";
            $handle = fopen($dir.'/index.php', 'w');
            fwrite($handle, $content);
            fclose($handle);
            change_mode($dir.'/index.php', 'file');
        }
    }
}

/**
 * The upload field for the images of a post: the preview image, or the gallery.
 * The size and format of the images are settings of the section. Used for the
 * form and for saving.
 */
function mod_nwi_img_area(int $section_id, int $post_id, bool $preview): MediaUploadArea
{
    $settings = mod_nwi_settings_get($section_id);
    list($width, $height) = mod_nwi_get_sizes($section_id);

    return new MediaUploadArea([
        'module'     => 'news_img',
        'section_id' => $section_id,
        'folder'     => '.news_img' . ($preview ? '' : '/' . $post_id),
        // never less than there are, the rest would be lost on saving
        'max_files'  => $preview ? 1 : max(200, count(mod_nwi_img_get_by_post($post_id, false))),
        'max_width'  => $preview ? ((int) $width ?: 150) : (int) $settings['imgmaxwidth'],
        'max_height' => $preview ? ((int) $height ?: 150) : (int) $settings['imgmaxheight'],
        'max_size'   => (int) $settings['imgmaxsize'],
        'crop'       => $settings['crop_preview'] === 'Y',
        'format'     => mod_nwi_img_format($settings),
        'captions'   => !$preview,
        'rename'     => true,
        'preview'    => $preview,
        'original'   => true,                        // so the images can be edited
    ]);
}

/** Delete an image together with its original, see MediaLibrary::originalPath(). */
function mod_nwi_img_unlink(string $file): void
{
    foreach ([$file, MediaLibrary::originalPath($file)] as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
}

/** Make the thumbnail anew if the image was edited since. */
function mod_nwi_img_renew_thumb(int $section_id, string $dir, string $name): void
{
    $thumb = $dir . 'thumb/' . $name;
    if (is_file($thumb) && is_file($dir . $name) && is_file(MediaLibrary::originalPath($dir . $name))
        && filemtime($thumb) < filemtime($dir . $name)) {
        mod_nwi_img_thumb($section_id, $dir, $name);
        clearstatcache(true, $thumb);
    }
}

/** The format uploaded images are converted to: webp, avif, or '' for none. */
function mod_nwi_img_format(array $settings): string
{
    $format = (string) ($settings['img_convert'] ?? '');
    return in_array($format, ['webp', 'avif'], true) ? $format : '';
}

/** The images of the form as the upload field takes them. */
function mod_nwi_img_saved(int $post_id): array
{
    return array_map(
        static fn (array $row): array => ['path' => '.news_img/' . $post_id . '/' . $row['picname'], 'text' => $row['picdesc']],
        mod_nwi_img_get_by_post($post_id, false)
    );
}

/** Save the preview image of the form; false on a database error. */
function mod_nwi_img_save_preview(int $section_id, int $post_id): bool
{
    global $database, $mod_nwi_file_dir;

    $posted = $_POST['preview'] ?? null;
    if (!is_string($posted)) {
        return true;                                 // not part of the form
    }
    $old  = (string) $database->fetchValue('SELECT `image` FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?', [$post_id]);
    $used = static fn (string $name): int => (int) $database->fetchValue(
        'SELECT COUNT(*) FROM `{TP}mod_news_img_posts` WHERE `image` = ? AND `post_id` <> ?', [$name, $post_id]
    );

    // All posts share this folder: only the post's own image or a new one,
    // not that of another post or group
    $name = basename($posted);
    if ($posted !== '' && $name !== $old) {
        $group = preg_match('/^image(\d+)\./', $name, $m) ? mod_nwi_owner_section('group', $m[1]) : 0;
        if ($posted !== '.news_img/' . $name || $used($name) || ($group && $group !== $section_id)) {
            return true;
        }
    }
    $item = mod_nwi_img_area($section_id, $post_id, true)->items($_POST, 'preview')[0] ?? null;
    $new  = $item ? basename($item['path']) : '';

    if ($item && $new !== $old && basename($item['from']) === $old) {
        // renamed: a copied post shows the same file
        $database->query('UPDATE `{TP}mod_news_img_posts` SET `image` = ? WHERE `image` = ?', [$new, $old]);
        return !$database->hasError();
    }
    if ($new === $old) {
        return true;
    }
    $database->query('UPDATE `{TP}mod_news_img_posts` SET `image` = ? WHERE `post_id` = ?', [$new, $post_id]);
    if ($database->hasError()) {
        return false;
    }
    if ($old !== '' && !$used($old)) {
        mod_nwi_img_unlink($mod_nwi_file_dir . basename($old));
    }
    return true;
}

/**
 * Save the gallery as the form shows it: order, descriptions, new names, new
 * and removed images. False on a database error.
 */
function mod_nwi_img_save_gallery(int $section_id, int $post_id): bool
{
    global $database, $mod_nwi_file_dir;

    // The last field of the gallery. Without it the server has cut off the
    // form (max_input_vars), and the missing images would be deleted.
    if (!isset($_POST['gallery_end'])) {
        return true;
    }
    $dir  = $mod_nwi_file_dir . $post_id . '/';
    $rows = array_column(mod_nwi_img_get_by_post($post_id, false), null, 'picname');
    $kept = [];
    $ok   = true;
    foreach (mod_nwi_img_area($section_id, $post_id, false)->items($_POST, 'gallery') as $item) {
        if (dirname($item['path']) !== '.news_img/' . $post_id) {
            continue;
        }
        $name = basename($item['path']);
        $from = basename($item['from']);
        $id   = (int) ($rows[$from]['id'] ?? 0);
        unset($rows[$from]);
        $kept[] = realpath($dir . $name);
        if ($name !== $from && is_file($dir . 'thumb/' . $from)) {
            rename($dir . 'thumb/' . $from, $dir . 'thumb/' . $name);
        }
        if (!is_file($dir . 'thumb/' . $name)) {
            mod_nwi_img_thumb($section_id, $dir, $name);
        }
        mod_nwi_img_renew_thumb($section_id, $dir, $name);
        $values = [$name, strip_tags($item['text']), $post_id, count($kept)];
        if ($id) {
            $database->query('UPDATE `{TP}mod_news_img_img` SET `picname` = ?, `picdesc` = ?, `post_id` = ?, `position` = ? WHERE `id` = ?', [...$values, $id]);
        } else {
            $database->query('INSERT INTO `{TP}mod_news_img_img` (`picname`, `picdesc`, `post_id`, `position`) VALUES (?, ?, ?, ?)', $values);
        }
        $ok = $ok && !$database->hasError();
    }
    foreach ($ok ? $rows : [] as $row) {             // removed in the form
        $database->query('DELETE FROM `{TP}mod_news_img_img` WHERE `id` = ?', [(int) $row['id']]);
        $ok   = $ok && !$database->hasError();
        $name = basename($row['picname']);
        if ($name === '' || in_array(realpath($dir . $name), $kept, true)) {
            continue;
        }
        mod_nwi_img_unlink($dir . $name);
        if (is_file($dir . 'thumb/' . $name)) {
            unlink($dir . 'thumb/' . $name);
        }
    }
    return $ok;
}

/** Make the thumbnail of a gallery image; a small image is its own thumbnail. */
function mod_nwi_img_thumb(int $section_id, string $dir, string $name): void
{
    list(, , $width, $height) = mod_nwi_get_sizes($section_id);
    mod_nwi_img_makedir(rtrim($dir, '/'));
    $thumb = $dir . 'thumb/' . $name;
    if (!copy($dir . $name, $thumb)) {
        return;
    }
    try {
        MediaEditor::fit($thumb, $name, (int) $width, (int) $height, '', 0, mod_nwi_settings_get($section_id)['crop_preview'] === 'Y');
    } catch (DomainException) {
        unlink($thumb);                              // not an image
    }
    change_mode($thumb);
}

/** File name of a group's image, '' if it has none. */
function mod_nwi_group_image($group_id): string
{
    global $mod_nwi_file_dir, $allowed_suffixes;
    foreach ($allowed_suffixes as $suffix) {
        $name = 'image' . (int) $group_id . '.' . $suffix;
        if (is_file($mod_nwi_file_dir . $name)) {
            return $name;
        }
    }
    return '';
}

// ===== OWNERSHIP =============================================================
// modules/admin.php guarantees that $section_id belongs to the request's
// $page_id and that the user may administer that page. These helpers bind the
// object an endpoint acts on (post, group, tag, target section) to what was
// checked there, so an id taken from another page is refused.

/** Stops the request with "insufficient permissions". */
function mod_nwi_refuse($page_id): never
{
    global $admin, $MESSAGE;
    BackendAjax::denyIfAjax(BackendAjax::FORBIDDEN);
    $admin->print_header();
    $admin->print_error($MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'], mod_nwi_overview_url($page_id));
    exit;
}

/** Stops the request: form token or one-time key are missing or too old. */
function mod_nwi_bad_token(): never
{
    global $admin, $MESSAGE;
    BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
    $admin->print_header();
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], ADMIN_URL.'/pages/index.php');
    exit;
}

/**
 * Id of the row a click in a list is for. htmx posts the plain id with the
 * form token; a link for browsers without JavaScript has a one-time key. The
 * caller checks that the row belongs to the section.
 *
 * @param  string  $field    post_id | group_id | tag_id
 * @param  string  $purpose  post | group | tag, as in getIDKEY()
 */
function mod_nwi_action_id(string $field, string $purpose): int
{
    global $admin;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$admin->checkFTAN()) {
            mod_nwi_bad_token();
        }
        return is_scalar($_POST[$field] ?? null) ? (int) $_POST[$field] : 0;
    }
    $id = (int) $admin->checkIDKEY($field, 0, 'GET', false, $purpose);
    if ($id < 1) {
        mod_nwi_bad_token();
    }
    return $id;
}

/**
 * Post ids that all belong to $section_id, cast to int; null if any of them
 * does not (the whole action is refused then, not silently trimmed).
 */
function mod_nwi_posts_in_section($post_ids, $section_id)
{
    global $database;
    $ids = array();
    foreach ((array) $post_ids as $id) {
        $id = (int) $id;
        if ($id <= 0) {
            return null;
        }
        $owner = $database->fetchValue(
            "SELECT `section_id` FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?", [$id]
        );
        if ($owner === '' || (int) $owner !== (int) $section_id) {
            return null;
        }
        $ids[] = $id;
    }
    return $ids;
}

/**
 * Section a post or group belongs to (0 if it does not exist).
 * $kind: 'post' | 'group'
 */
function mod_nwi_owner_section($kind, $id)
{
    global $database;
    $sql = array(
        'post'  => "SELECT `section_id` FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?",
        'group' => "SELECT `section_id` FROM `{TP}mod_news_img_groups` WHERE `group_id` = ?",
    );
    if (!isset($sql[$kind])) {
        return 0;
    }
    return (int) $database->fetchValue($sql[$kind], array((int) $id));
}

function mod_nwi_post_in_section($post_id, $section_id)
{
    return mod_nwi_posts_in_section(array($post_id), $section_id) !== null;
}

function mod_nwi_group_in_section($group_id, $section_id)
{
    global $database;
    $owner = $database->fetchValue(
        "SELECT `section_id` FROM `{TP}mod_news_img_groups` WHERE `group_id` = ?", [(int) $group_id]
    );
    return $owner !== '' && (int) $owner === (int) $section_id;
}

/**
 * A tag may be changed from $section_id if it is linked to that section;
 * a global tag (section 0) only by administrators.
 */
function mod_nwi_tag_in_section($tag_id, $section_id)
{
    global $database, $admin;
    $sections = $database->fetchAll(
        "SELECT `section_id` FROM `{TP}mod_news_img_tags_sections` WHERE `tag_id` = ?", [(int) $tag_id]
    );
    $sections = array_map('intval', array_column($sections ?: array(), 'section_id'));
    if (in_array(0, $sections, true)) {
        return $admin->isAdmin();
    }
    return in_array((int) $section_id, $sections, true);
}

/**
 * A news_img section on a page the user may administer (target of copy,
 * move or a group assignment, which can lie on another page).
 */
function mod_nwi_may_manage_section($section_id)
{
    global $database, $admin;
    $section = $database->fetchRow(
        "SELECT `page_id`, `module` FROM `{TP}sections` WHERE `section_id` = ?", [(int) $section_id]
    );
    return $section !== null
        && $section['module'] === 'news_img'
        && ($admin->isAdmin() || $admin->get_page_permission((int) $section['page_id'], 'admin'));
}

/**
 * May the current user import from this section? Any importable module
 * (news_img, classic news, topics), but only from a page the user may manage:
 * the import copies its posts, groups and tags and renumbers its positions.
 */
function mod_nwi_may_import_from($section_id)
{
    global $database, $admin;
    $pageId = $database->fetchValue(
        "SELECT `page_id` FROM `{TP}sections` WHERE `section_id` = ?", [(int) $section_id]
    );
    return $pageId !== '' && $pageId !== null
        && ($admin->isAdmin() || $admin->get_page_permission((int) $pageId, 'admin'));
}

/**
 * Reads the serialized target {s: section, g: group, p: page} that the group
 * select posts (copy/move/assign group, save_post). Returns null when there
 * is no target ('p' = 0, i.e. "no group" in the current section), false when
 * the target is invalid or not the user's to manage.
 */
function mod_nwi_parse_target($raw)
{
    if ($raw === null || $raw === '') {
        return null;
    }
    $values = unserialize(urldecode((string) $raw), ['allowed_classes' => false]);
    if (!is_array($values) || !isset($values['s'], $values['g'], $values['p'])) {
        return false;
    }
    $target = array('s' => (int) $values['s'], 'g' => (int) $values['g'], 'p' => (int) $values['p']);
    if ($target['p'] === 0) {
        return null;
    }
    global $database;
    $page_of_section = $database->fetchValue(
        "SELECT `page_id` FROM `{TP}sections` WHERE `section_id` = ?", [$target['s']]
    );
    if ($page_of_section === '' || (int) $page_of_section !== $target['p']
        || !mod_nwi_may_manage_section($target['s'])
        || ($target['g'] !== 0 && !mod_nwi_group_in_section($target['g'], $target['s']))) {
        return false;
    }
    return $target;
}

// ===== POSTS =================================================================

function mod_nwi_post_activate($value)
{
    global $database;
    $posts = array();
    if(isset($_POST['manage_posts']) && is_array($_POST['manage_posts'])) {
        $posts = $_POST['manage_posts'];
    } else {
        return false;
    }

    $errors = 0;
    foreach($posts as $post_id) {
        $post_id = (int) $post_id; // ids come straight from $_POST['manage_posts']
        // Update row
        $database->query(sprintf(
            "UPDATE `%smod_news_img_posts`"
            . " SET `active` = '$value' "
            . " WHERE `post_id` = '$post_id'",
            TABLE_PREFIX
        ));
        if($database->is_error()) {
            $errors++;
        }
    
		$postQuery = "SELECT * from `".TABLE_PREFIX."mod_news_img_posts` WHERE `post_id`=".$post_id;	
		$query_post = $database->query($postQuery);
		if ($query_post->numRows() > 0) {
		$post      = $query_post->fetchRow();
		}
		
		$pageQuery = "SELECT * from `".TABLE_PREFIX."sections` WHERE `section_id`=".$post['section_id'];	
		$query_page = $database->query($pageQuery);
		if ($query_page->numRows() > 0) {
		$page      = $query_page->fetchRow();
		}
		
		
		if ($post['active'] == "0" ) {		
			if(is_writable(WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION)) {
					unlink(WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION);
			}
			
		} else{
			$filename = WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION;
			mod_nwi_create_file($filename, '', $post_id, $post['section_id'], $page['page_id']);
		}

	}
	return ( $errors>0 ? false : true );
}


function mod_nwi_post_clear($value)
{
    global $database;
    $posts = array();
    if(isset($_POST['manage_posts']) && is_array($_POST['manage_posts'])) {
        $posts = $_POST['manage_posts'];
    } else {
        return false;
    }

    $errors = 0;
    foreach($posts as $post_id) {
        $post_id = (int) $post_id; // ids come straight from $_POST['manage_posts']
        // Update row
	if ((strcmp($value,'published_when')==0) or(strcmp($value,'published_until')==0)){
        	$database->query(sprintf(
        	    "UPDATE `%smod_news_img_posts`"
        	    . " SET `$value` = '0' "
        	    . " WHERE `post_id` = '$post_id'",
        	    TABLE_PREFIX
        	));
        	if($database->is_error()) {
        	    $errors++;
        	}
	}
    
	$postQuery = "SELECT * from `".TABLE_PREFIX."mod_news_img_posts` WHERE `post_id`=".$post_id;	
	$query_post = $database->query($postQuery);
	if ($query_post->numRows() > 0) {
		$post      = $query_post->fetchRow();
	}

	$pageQuery = "SELECT * from `".TABLE_PREFIX."sections` WHERE `section_id`=".$post['section_id'];	
	$query_page = $database->query($pageQuery);
	if ($query_page->numRows() > 0) {
		$page      = $query_page->fetchRow();
	}

	// check if accessfile should be created...
	$createFile = true;										// by default: yes.
	if ($post['published_when'] != 0 && $post['published_when'] > time()) {$createFile = false;}    // no, because the post is not public yet.
	if ($post['published_until'] != 0 && $post['published_until'] < time()) {$createFile = false;}  // no, because the post is no longer public.
	if ($post['active'] != 1) {$createFile = false;}						// no, the post is created inactive.
	$filename = WB_PATH.PAGES_DIRECTORY.'/'.$post['link'].PAGE_EXTENSION;
	if (!file_exists($filename) && $createFile == true) {
		mod_nwi_create_file($filename, '', $post['post_id'], $post['section_id'], $page['page_id']);
	}
	// remove access file if it exists and it shouldn't - not sure if this can happen at all
	if (file_exists($filename) && $createFile == false && is_writable($filename)) {
		unlink($filename);
	}


    }
    return ( $errors>0 ? false : true );
}


function mod_nwi_post_copy($section_id,$page_id,$with_tags=false)
{
    global $mod_nwi_file_dir, $database, $admin;

    $posts = array();
    if(isset($_POST['manage_posts']) && is_array($_POST['manage_posts'])) {
        $posts = $_POST['manage_posts'];
    } else {
        return false;
    }

    $group_id = 0;
    $old_section_id = $section_id;
    $old_page_id = $page_id;

    // target section/page may lie on another page: only one the user may
    // administer, and the group must belong to it
    $target = mod_nwi_parse_target($admin->get_post('group'));
    if ($target === false) {
        return false;
    }
    if ($target !== null) {
        $group_id = $target['g'];
        $section_id = $target['s'];
        $page_id = $target['p'];
    }

    // store this one for later use
    $mod_nwi_file_base = $mod_nwi_file_dir;

    foreach($posts as $idx=>$pid)
    {
        $original_post_id = intval($pid);
        if($original_post_id != 0)
        {
        	// Get new order
        	$order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
        	$position = $order->get_new($section_id);

        	// Insert new row into database
        	$sql = "INSERT INTO `%smod_news_img_posts` "
                 . "(`section_id`,`group_id`,`position`,`link`,`content_short`,`content_long`,`content_block2`,`active`) "
                 . "VALUES ('$section_id','$group_id','$position','','','','','0')";
        	$database->query(sprintf($sql,TABLE_PREFIX));

            // get new postID
        	$post_id = $database->lastInsertId();

        	$mod_nwi_file_dir = "$mod_nwi_file_base/$post_id/";
        	$mod_nwi_thumb_dir = $mod_nwi_file_dir . "thumb/";

            // orig. post
            $fetch_content = mod_nwi_post_get($original_post_id);

        	$title = mod_nwi_escapeString($fetch_content['title']);
        	$link = mod_nwi_escapeString($fetch_content['link']);
        	$short = mod_nwi_escapeString($fetch_content['content_short']);
        	$long = mod_nwi_escapeString($fetch_content['content_long']);
        	$block2 = mod_nwi_escapeString($fetch_content['content_block2']);
        	$image = mod_nwi_escapeString($fetch_content['image']);
        	$active = mod_nwi_escapeString($fetch_content['active']);
        	$publishedwhen =  $fetch_content['published_when'];
        	$publisheduntil =  $fetch_content['published_until'];

        	// Get page link URL
        	$query_page = $database->query("SELECT `level`,`link` FROM `".TABLE_PREFIX."pages` WHERE `page_id` = '$page_id'");
        	$page = $query_page->fetchRow();
        	$page_level = $page['level'];
        	$page_link = $page['link'];

        	// get old link
        	$old_link = $link;

        	// new link
        	$post_link = '/posts/'.page_filename(preg_replace('/^\/?posts\/?/s', '', preg_replace('/-[0-9]*$/s', '', $link, 1)));
        	// make sure to have the post_id as suffix; this will make the link unique (hopefully...)
        	if(substr_compare($post_link,$post_id,-(strlen($post_id)),strlen($post_id))!=0) {
        	    $post_link .= PAGE_SPACER.$post_id;
        	}

        	// Make sure the post link is set and exists
        	// Make news post access files dir
        	make_dir(WB_PATH.PAGES_DIRECTORY.'/posts/');
        	$file_create_time = '';
        	if (!is_writable(WB_PATH.PAGES_DIRECTORY.'/posts/')) {
        	    mod_nwi_error('MESSAGE:PAGES_CANNOT_CREATE_ACCESS_FILE', mod_nwi_overview_url($page_id));
        	} else {
        	    // Specify the filename
				if ($active == "1") {
					$filename = WB_PATH.PAGES_DIRECTORY.'/'.$post_link.PAGE_EXTENSION;
					mod_nwi_create_file($filename, $file_create_time, $post_id, $section_id, $page_id);
				}
        	}

            // create image dir and copy images
        	if(!is_dir($mod_nwi_file_dir)) {
        	    mod_nwi_img_makedir($mod_nwi_file_dir);
        	}
        	mod_nwi_img_copy(WB_PATH.MEDIA_DIRECTORY.'/.news_img/'.$original_post_id,$mod_nwi_file_dir);

        	// Update row
        	$database->query(
        	    "UPDATE `".TABLE_PREFIX."mod_news_img_posts`"
        	        . " SET `section_id` = '$section_id',"
        	        . " `group_id` = '$group_id',"
        	        . " `title` = '$title',"
        	        . " `link` = '$post_link',"
        	        . " `content_short` = '$short',"
        	        . " `content_long` = '$long',"
        	        . " `content_block2` = '$block2',"
        	        . " `image` = '$image',"
        	        . " `active` = '$active',"
        	        . " `published_when` = '$publishedwhen',"
        	        . " `published_until` = '$publisheduntil',"
        	        . " `posted_when` = '".time()."',"
        	        . " `posted_by` = '".$admin->get_user_id()."'"
        	        . " WHERE `post_id` = '$post_id'"
            );

        	if(!($database->is_error())){
        	    // update gallery images
        	    $database->query(sprintf(
                    "INSERT INTO `%smod_news_img_img` " .
                    "(`picname`, `picdesc`, `post_id`, `position`) " .
                    "SELECT `picname`, `picdesc`, '".$post_id."', `position` " .
                    "FROM `%smod_news_img_img` WHERE `post_id` = '".$original_post_id."'",
                    TABLE_PREFIX,TABLE_PREFIX
                ));

                // copy tags (optional)
                if($with_tags==true) {
                    $tags = mod_nwi_get_tags_for_post($original_post_id);
                    if(count($tags)>0) {
                        // different section: make sure the tags exist
                        if(!$section_id != $old_section_id) {
                            $section_tags = mod_nwi_get_tags($section_id);
                            foreach($tags as $id => $tag) {
                                // find tag in $section_tags
                                if(!isset($section_tags[$id]) || $section_tags[$id]['section_id']!=0) {
                                    // link tag to section
                                    $database->query(sprintf(
                                        mod_nwi_insert_ignore() . " INTO `%smod_news_img_tags_sections` " .
                                        "(`section_id`,`tag_id`) VALUES (%d,%d)",
                                        TABLE_PREFIX,$section_id,$id
                                    ));
                                }
                            }
                        }
                        // link tag to post
                        foreach($tags as $id => $tag) {
                            $database->query(sprintf(
                                mod_nwi_insert_ignore() . " INTO `%smod_news_img_tags_posts` " .
                                "(`post_id`,`tag_id`) VALUES (%d,%d)",
                                TABLE_PREFIX,$post_id,$id
                            ));
                        }
                    }
                }
        	}
        }

        // Clean up ordering (e.g. if we were moving posts across section borders
        $order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
        $order->clean($old_section_id);

        if($database->is_error()) {
            return false;
        }
    }

    return true;
}

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_posts_count(int $section_id)
{
    global $database;
    $query_extra = mod_nwi_get_query_extra();
    $t = time();
    $sql = sprintf(
        "SELECT count(`post_id`) AS `count` " .
        "FROM `%smod_news_img_posts` AS `t1` " .
        "WHERE `section_id`='$section_id' ".
        "AND `active` = '1' AND `title` != '' " .
        "AND (`published_when` = '0' OR `published_when` <= $t) " .
        "AND (`published_until` = '0' OR `published_until` >= $t) " .
        "$query_extra ",
        TABLE_PREFIX
    );
    $query_posts = $database->query($sql);
    if(!empty($query_posts) && $query_posts->numRows()>0) {
        return $query_posts->fetchRow();
    }
    return 0;
}   // end function mod_nwi_posts_count()


function mod_nwi_post_delete($posts)
{
    global $database, $mod_nwi_file_dir, $section_id;

    //store this one for later use
    $mod_nwi_file_base = $mod_nwi_file_dir;

    $errors = 0;

    foreach($posts as $post_id)
    {
        $post_id = (int) $post_id; // ids come straight from $_POST['manage_posts']
        // Get post details
        $get_details = mod_nwi_post_get($post_id);

        if(is_array($get_details) && count($get_details)>0)
        {
            // Unlink post access file
            if(is_writable(WB_PATH.PAGES_DIRECTORY.$get_details['link'].PAGE_EXTENSION)) {
        	    unlink(WB_PATH.PAGES_DIRECTORY.$get_details['link'].PAGE_EXTENSION);
            }

            // delete images (per post: appending to the base itself made the
            // 2nd post of a batch delete the folder of post "<1st><2nd>")
            rm_full_dir($mod_nwi_file_base.$post_id);
            $database->query('DELETE FROM `{TP}mod_news_img_img` WHERE `post_id` = ?', [$post_id]);
            if ($database->hasError()) {
                $errors++;
            }

            // Delete post (no "LIMIT 1": MySQL-only, the primary key hits one row)
            $database->query('DELETE FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?', [$post_id]);
            if ($database->hasError()) {
                $errors++;
            }

            // Clean up ordering
            $order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
            $order->clean($section_id);
        }
    }
    return ( $errors>0 ? false : true );
}

function mod_nwi_post_get($post_id)
{
    global $database,$section_id;
    $post = $database->fetchRow("SELECT * FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?", array((int) $post_id));
    if(!empty($post)) {
        list($prev, $next) = mod_nwi_post_neighbours((int) $post_id, (int) $section_id);
        $post['prev_link'] = $prev['link'] ?? null;
        $post['prev_id']   = $prev['post_id'] ?? null;
        $post['next_link'] = $next['link'] ?? null;
        $post['next_id']   = $next['post_id'] ?? null;

		// create accessfiles of prev/next items if missing
		// we need the page_id for the access file
		$sectionArray = mod_nwi_get_section_array($post['section_id']); 
		$this_page_id = $sectionArray['page_id'];
		
		$filename_next = WB_PATH.PAGES_DIRECTORY.'/'.$post['next_link'].PAGE_EXTENSION;
		if (!empty($post['next_link']) && !file_exists($filename_next)) {
			mod_nwi_create_file($filename_next, '', $post['next_id'], $post['section_id'], $this_page_id);
		}
		$filename_prev = WB_PATH.PAGES_DIRECTORY.'/'.$post['prev_link'].PAGE_EXTENSION;
		if (!empty($post['prev_link']) && !file_exists($filename_prev)) {
			mod_nwi_create_file($filename_prev, '', $post['prev_id'], $post['section_id'], $this_page_id);
		}
		
        // get users
        $users = mod_nwi_users_get();
        // add "unknown" user
        $users[0] = array(
            'username' => 'unknown',
            'display_name' => 'unknown',
            'email' => ''
        );


        return mod_nwi_post_process($post, $section_id, $users);
    }
    return array();
}

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_post_list(int $section_id, bool $process=true)
{
    $query_extra = mod_nwi_get_query_extra();

    // ----- get posts ---------------------------------------------------------
    $posts =  mod_nwi_posts_getall($section_id, false, $query_extra, $process);

    return $posts;
}   // end function mod_nwi_post_list()


function mod_nwi_post_move($section_id,$page_id,$with_tags=false)
{
    global $database, $mod_nwi_file_dir, $admin;

    $group_id = 0;
    $old_section_id = $section_id;
    $old_page_id = $page_id;

    // target section/page may lie on another page: only one the user may
    // administer, and the group must belong to it
    $target = mod_nwi_parse_target($admin->get_post('group'));
    if ($target === false) {
        return false;
    }
    if ($target !== null) {
        $group_id = $target['g'];
        $section_id = $target['s'];
        $page_id = $target['p'];
    }

    //store this one for later use
    $mod_nwi_file_base = $mod_nwi_file_dir;

    $posts = array();
    if(isset($_POST['manage_posts']) && is_array($_POST['manage_posts'])) {
        $posts = $_POST['manage_posts'];
    } else {
        return false;
    }
    foreach($posts as $idx=>$pid)
    {
        $post_id = intval($pid);

        if($post_id != 0){
        	// Update row
        	$database->query(sprintf(
                "UPDATE `%smod_news_img_posts` SET ".
                "`section_id` = '$section_id', `group_id` = '$group_id' ".
                "WHERE `post_id` = '$post_id'",
                TABLE_PREFIX
            ));
        }

        // Clean up ordering (e.g. if we were moving posts across section borders
        $order = new order(TABLE_PREFIX.'mod_news_img_posts', 'position', 'post_id', 'section_id');
        $order->clean($old_section_id);
        $order->clean($section_id);

        if($database->is_error()) {
            return false;
        }

        // get post link
        $query_post = $database->query(sprintf(
            "SELECT `link` FROM `%smod_news_img_posts` WHERE `post_id`='$post_id'",
            TABLE_PREFIX
        ));
        $post = $query_post->fetchRow();
        $post_link = $post['link'];
        // We need to create a new file
        // First, delete old file if it exists
        if (file_exists(WB_PATH.PAGES_DIRECTORY.$post_link.PAGE_EXTENSION)) {
            $file_create_time = filemtime(WB_PATH.PAGES_DIRECTORY.$post_link.PAGE_EXTENSION);
            unlink(WB_PATH.PAGES_DIRECTORY.$post_link.PAGE_EXTENSION);
        }

        // Specify the filename
        $filename = WB_PATH.PAGES_DIRECTORY.'/'.$post_link.PAGE_EXTENSION;
        mod_nwi_create_file($filename, '', $post_id, $section_id, $page_id);
    }
    return true;
}

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_post_show(int $post_id)
{
    global $database, $admin, $section_id;

    $post_section = (
        defined('POST_SECTION') ?
        POST_SECTION :
        $section_id
    );

    // get settings
    $settings = mod_nwi_settings_get($post_section);

    // get users
    $users = mod_nwi_users_get();

    // add "unknown" user
    $users[0] = array(
        'username' => 'unknown',
        'display_name' => 'unknown',
        'email' => ''
    );

    // get post data
    $post = mod_nwi_post_get($post_id);
	
	$pageQuery = "SELECT * from `".TABLE_PREFIX."sections` WHERE `section_id`=".$post['section_id'];	
	$query_page = $database->query($pageQuery);
	if ($query_page->numRows() > 0) {
	$page      = $query_page->fetchRow();
	}

    // get group data
	$gid = 0;
	if (is_array($post_id)) {
		$gid = $post_id['group_id'];
	}
    if($gid != 0) {
        $group = mod_nwi_get_group($post_id['group_id']);
        if($group['active'] != 1) {
            return false;
        }
    }
	if ($post['active'] ==0 ) {		
		if(is_writable(WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION)) {
        	    unlink(WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION);
        }
		return false;
	} else{
		$filename = WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION;
		// Only create a missing access file. Re-creating an existing one means deleting the file
		// that PHP is executing right now: on Windows that fails and leaves the post without its file (404).
		if (!file_exists($filename)) {
			mod_nwi_create_file($filename, '', $post_id, $section_id, $page['page_id']);
		}
	}

    return $post;
}   // end function mod_nwi_post_show()

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_posts_getall(int $section_id, bool $is_backend, string $query_extra, bool $process=true)
{
    global $database, $admin;

    $posts    = array();
    $groups   = mod_nwi_get_groups($section_id);
    $t        = time();
    $limit    = '';
    $filter   = '';
    $active   = '';

    list($order_by,$direction) = mod_nwi_get_order($section_id);

    $settings = mod_nwi_settings_get($section_id);
    if ($settings['posts_per_page'] != 0) {
        if (isset($_GET['p']) and is_numeric($_GET['p']) and $_GET['p'] >= 0) {
            $position = $_GET['p'];
        } else {
            $position = 0;
        }
        if(!$is_backend) {
            $limit = " LIMIT $position,".$settings['posts_per_page'];
        }
    }

    if(!$is_backend) {
        $query_extra .= " AND `active` = '1' AND `title` != '' "
                     .  "AND (`published_when`  = '0' OR `published_when`  <= $t) "
                     .  "AND (`published_until` = '0' OR `published_until` >= $t) ";
        $active       = 'AND `active`=1';
    }

    if(isset($_GET['tags']) && strlen($_GET['tags'])) {
        $filter_posts = array();
        $tags = mod_nwi_escape_tags($_GET['tags']);
        $r = $database->query(
            "SELECT `t2`.`post_id` FROM `".TABLE_PREFIX."mod_news_img_tags` as `t1` ".
            "JOIN `".TABLE_PREFIX."mod_news_img_tags_posts` AS `t2` ".
            "ON `t1`.`tag_id`=`t2`.`tag_id` ".
            "WHERE `tag` IN ('".implode("', '", $tags)."') ".
            "GROUP BY `t2`.`post_id`"
        );
        while ($row=$r->fetchRow()) {
            $filter_posts[] = $row['post_id'];
        }
        if (count($filter_posts)>0) {
            $filter = " AND `t1`.`post_id` IN (".implode(',', array_values($filter_posts)).") ";
        }
		 else {
			$filter = " AND `t1`.`post_id` = '-999'";
		}
    }

    $prev_dir = ($direction=='DESC'?'ASC':'DESC');

    $sql = sprintf(
        "SELECT " .
        "  *, " .
        "  (SELECT `position`       FROM `%smod_news_img_groups`     AS `t4` WHERE `t4`.`group_id`=`t1`.`group_id`) as `gposition`, " .
        "  (SELECT COUNT(`post_id`) FROM `%smod_news_img_tags_posts` AS `t2` WHERE `t2`.`post_id`=`t1`.`post_id`) as `tags`, " .
        "  (SELECT `post_id` FROM `%smod_news_img_posts` AS `t3` WHERE `t3`.`$order_by` > `t1`.`$order_by` AND `section_id`='$section_id' $active ORDER BY `$order_by` $direction LIMIT 1 ) as `next`, ".
        "  (SELECT `post_id` FROM `%smod_news_img_posts` AS `t3` WHERE `t3`.`$order_by` < `t1`.`$order_by` AND `section_id`='$section_id' $active ORDER BY `$order_by` $prev_dir LIMIT 1 ) as `prev` " .
        "FROM `%smod_news_img_posts` AS `t1` WHERE `section_id`='$section_id' $filter ".
        "$query_extra ORDER BY ".mod_nwi_order_sql($section_id)." $limit",
        TABLE_PREFIX, TABLE_PREFIX, TABLE_PREFIX, TABLE_PREFIX, TABLE_PREFIX
    );

    $query_posts = $database->query($sql);

    if(!empty($query_posts) && $query_posts->numRows()>0) {
            // map group index to title
            $group_map = array();
            foreach($groups as $i => $g) {
                $group_map[$g['group_id']] = ( empty($g['title']) ? $TEXT['NONE'] : $g['title'] );
            }
            // get users
            $users = mod_nwi_users_get();
            // add "unknown" user
            $users[0] = array(
                'username' => 'unknown',
                'display_name' => 'unknown',
                'email' => ''
            );
            while($post = $query_posts->fetchRow()) {
            if($process === true) {
                $posts[] = mod_nwi_post_process($post, $section_id, $users);
        	} else {
            	$posts[] = $post;
            }			
			$sectionArray = mod_nwi_get_section_array($post['section_id']);
			$filename = WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION;
			
			// check if accessfile should be created...
			$createFile = true;																				// by default: yes.
			if ($post['published_when'] != 0 && $post['published_when'] > time()) {$createFile = false;}    // no, because the post is not public yet.
			if ($post['published_until'] != 0 && $post['published_until'] < time()) {$createFile = false;}  // no, because the post is no longer public.
			if ($post['active'] != 1) {$createFile = false;}												// no, the post is created inactive.
			if (!file_exists($filename) && $createFile == true) {
				mod_nwi_create_file($filename, '', $post['post_id'], $post['section_id'], $sectionArray['page_id']);
			}
        }
    }
	


    return $posts;
}   // end function mod_nwi_posts_getall()

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_posts_render($section_id,$posts,$posts_per_page=0)
{
    global $TEXT, $MOD_NEWS_IMG, $wb, $page_id;

    // if called by droplet
    if(!is_array($MOD_NEWS_IMG)) {
        require __DIR__ . '/languages/EN.php';
        $lang = __DIR__ . '/languages/' . LANGUAGE . '.php';
        if(file_exists($lang)) {
            require $lang;
        }
    }

    $list  = array();
    $settings = mod_nwi_settings_get($section_id);

    // position to start off (=offset)
    if (isset($_GET['p']) and is_numeric($_GET['p']) and $_GET['p'] > 0) {
        $position = $_GET['p'];
    } else {
        $position = 0;
    }

    // image sizes
    list(
        $previewwidth,
        $previewheight,
        $thumbwidth,
        $thumbheight
    ) = mod_nwi_get_sizes($section_id);

    // filter by tags
    $tags_header = null;
    $tags_append = null;
	$tagListArray  = array();
	
    if(isset($_GET['tags']) && strlen($_GET['tags'])) {
        $requested_tags = mod_nwi_escape_tags(mod_nwi_sanitize_input($_GET['tags'],'s{TRIM|STRIP|ENTITIES}'));		
        foreach ($requested_tags as $i => $tag) {
            $requested_tags[$i] = "<span class=\"mod_nwi_tag\" id=\"mod_nwi_tag_".$i."\">".$tag."</span>";
        }
        $tags_header = implode("\n",$requested_tags);
        $tags_append = mod_nwi_sanitize_input($_GET['tags'],'s{TRIM|STRIP|ENTITIES}');
    }

    // Create previous and next links
    $display_previous_next_links = 'hidden';
    if ($posts_per_page != 0) { // 0 = unlimited = no paging
        $cnt = mod_nwi_posts_count($section_id); // all posts in this section
        $total_num = $cnt['count'];
        if ($position > 0) {
            $pl_prepend = '<a href="?p='.($position-$posts_per_page).(empty($tags_append) ? '' : '&amp;tags='.$tags_append).'">';
            if (isset($_GET['g']) and is_numeric($_GET['g'])) {
                $pl_prepend = '<a href="?p='.($position-$posts_per_page).(empty($tags_append) ? '' : '&amp;tags='.$tags_append).'&amp;g='.$_GET['g'].'">';
            }
            $pl_append = '</a>';
            $previous_link = $pl_prepend.$TEXT['PREVIOUS'].$pl_append;
            $previous_page_link = $pl_prepend.$TEXT['PREVIOUS_PAGE'].$pl_append;
        } else {
            $previous_link = '';
            $previous_page_link = '';
        }
        if ($position + $posts_per_page >= $total_num) {
            $next_link = '';
            $next_page_link = '';
        } else {
            if (isset($_GET['g']) and is_numeric($_GET['g'])) {
                $nl_prepend = '<a href="?p='.($position+$posts_per_page).(empty($tags_append) ? '' : '&amp;tags='.$tags_append).'&amp;g='.$_GET['g'].'"> ';
            } else {
                $nl_prepend = '<a href="?p='.($position+$posts_per_page).(empty($tags_append) ? '' : '&amp;tags='.$tags_append).'"> ';
            }
            $nl_append = '</a>';
            $next_link = $nl_prepend.$TEXT['NEXT'].$nl_append;
            $next_page_link = $nl_prepend.$TEXT['NEXT_PAGE'].$nl_append;
        }
        if ($position+$posts_per_page > $total_num) {
            $num_of = $position+$total_num;
        } else {
            $num_of = $position+$posts_per_page;
        }

        if($num_of>$total_num) {
            $num_of=$total_num;
        }

        $out_of = ($position+1).'-'.$num_of.' '.strtolower($TEXT['OUT_OF']).' '.$total_num;
        $of = ($position+1).'-'.$num_of.' '.strtolower($TEXT['OF']).' '.$total_num;

        if($previous_link || $next_link) {
            $display_previous_next_links = 'visible';
        }

    } else {
        $next_page_link = $next_link = $previous_page_link = $previous_link = $out_of = $of = '';
    }

    list($vars,$default_replacements) = mod_nwi_replacements();

    foreach($posts as $i => $post) {
        // tags
        $tags = mod_nwi_get_tags_for_post($post['post_id']);		
        foreach ($tags as $i => $tag) {
			$tagListArray[$i] = $tag['tag'];
            $tags[$i] = "<span class=\"mod_nwi_tag\" id=\"mod_nwi_tag_".$post['post_id']."_".$i."\""
                  . (strlen($tag['tag_color'])>0 ? " style=\"background-color:".$tag['tag_color']."\"" : "" ) .">"
                  . "<a href=\"".$wb->page_link($page_id)."?tags=".$tag['tag']."\">".$tag['tag']."</a></span>";
        }
        // gallery images - wichtig für link "weiterlesen"  SHOW_READ_MORE
        $images = mod_nwi_gallery_images((int) $post['post_id'], (int) $post['section_id']);
        $anz_post_img = count($images);
		$post_href_link = 'href="'. $post['post_link'].'"';
		$post_a_open_tag = '<a '.$post_href_link.'>';
		$post_a_close_tag = '</a>';
        // no "read more" link if no long content
        if ( (strlen($post['content_long']) < 9) && ($anz_post_img < 1)) {
            $post['post_link'] = '#" onclick="javascript:void(0);return false;" style="cursor:no-drop;';
			$post_href_link ='';
			$post_a_open_tag ='';
			$post_a_close_tag ='';
        }
		$post['content_short']=str_replace('{SYSVAR:MEDIA_REL}',WB_URL.MEDIA_DIRECTORY,$post['content_short']);
		$post['content_long']=str_replace('{SYSVAR:MEDIA_REL}',WB_URL.MEDIA_DIRECTORY,$post['content_long']);	
		$post['content_block2']=str_replace('{SYSVAR:MEDIA_REL}',WB_URL.MEDIA_DIRECTORY,$post['content_block2']);	

        // set replacements for current line
        $replacements = array_merge(
            $default_replacements,
            $TEXT,
            $MOD_NEWS_IMG,
            array_change_key_case($post,CASE_UPPER),
            array(
                'IMAGE'           => $post['post_img'],
                'SHORT'           => $post['content_short'],
                'LINK'            => $post['post_link'],
				'HREF'			  => $post_href_link,
				'AOPEN'			  => $post_a_open_tag,
				'ACLOSE'		  => $post_a_close_tag,	
                'MODI_DATE'       => $post['post_date'],
                'MODI_TIME'       => $post['post_time'],
                'TAGS'            => implode(" ", $tags),
				'TAGLIST'		  => implode(',',$tagListArray),
                'SHOW_READ_MORE'  => (strlen($post['content_long'])<1 && ($anz_post_img<1))
                                     ? 'hidden' : 'visible',
                'DISPLAY_PREVIOUS_NEXT_LINKS'
                                  => $display_previous_next_links,
            )
        );

        $list[] = preg_replace_callback(
            '~\[('.implode('|',$vars).')+\]~',
            function($match) use($replacements) {
                return (isset($match[1]) && isset($replacements[$match[1]]))
                    ? $replacements[$match[1]]
                    : '';
            },
            $settings['post_loop']
        );
    }

    // overall header
    $prev_next_header = str_replace(
        array(
            '[NEXT_PAGE_LINK]',
            '[NEXT_LINK]',
            '[PREVIOUS_PAGE_LINK]',
            '[PREVIOUS_LINK]',
            '[OUT_OF]',
            '[OF]',
            '[DISPLAY_PREVIOUS_NEXT_LINKS]'
        ),
        array(
            $next_page_link,
            $next_link,
            $previous_page_link,
            $previous_link,
            $out_of,
            $of,
            $display_previous_next_links
        ),
        $settings['header']
    );

    // footer
    $prev_next_footer = str_replace(
        array(
            '[NEXT_PAGE_LINK]',
            '[NEXT_LINK]',
            '[PREVIOUS_PAGE_LINK]',
            '[PREVIOUS_LINK]',
            '[OUT_OF]',
            '[OF]',
            '[DISPLAY_PREVIOUS_NEXT_LINKS]'
        ),
        array(
            $next_page_link,
            $next_link,
            $previous_page_link,
            $previous_link,
            $out_of,
            $of,
            $display_previous_next_links
        ),
        $settings['footer']
    );

	if (empty($list)) {$list[]=$TEXT['NONE_FOUND'];}
    return array(
        'rendered_posts' => $list,
        'prev_next_footer' => $prev_next_footer,
        'prev_next_header' => $prev_next_header
    );
}   // end function mod_nwi_posts_render()


/**
 *
 * @access 
 * @return
 **/
function mod_nwi_post_process($post,$section_id,$users)
{
    global $MOD_NEWS_IMG, $TEXT, $admin;
	
	$filename = WB_PATH.PAGES_DIRECTORY.$post['link'].PAGE_EXTENSION;

    // get groups
    $groups = mod_nwi_get_groups(intval($section_id));

    // map group id to group data for easier handling
    $group_map = array();
    foreach($groups as $i => $g) {
        $group_map[$g['group_id']] = $g;
    }

    // secure form
    $post['id_key'] = $admin->getIDKEY($post['post_id'], 'post');
    if (defined('WB_VERSION') && (version_compare(WB_VERSION, '2.8.3', '>'))) {
        $post['id_key'] = $post['post_id'];
    }
   
    // for the backend, before a start of 0 is filled with the current time below
    $post['publish_start'] = mod_nwi_picker_date($post['published_when']);
    $post['publish_end']   = mod_nwi_picker_date($post['published_until']);

    // this is for the backend only; twig/modify_posts.twig goes by icon_state:
    // open (visible without an end date), running (visible until then), off
	$icon = '';
    $t = time();
    if ($post['published_when']<=$t && $post['published_until']==0) {
        $post['icon_state'] = 'open';
        $post['icon'] ='<span class="fa fa-fw fa-calendar-o" title="'.$MOD_NEWS_IMG['POST_ACTIVE'].'"></span>';
    } elseif (($post['published_when']<=$t || $post['published_when']==0) && $post['published_until']>=$t) {
        $post['icon_state'] = 'running';
        $post['icon'] ='<span class="fa fa-fw fa-calendar-check-o nwi-active" title="'.$MOD_NEWS_IMG['POST_ACTIVE'].'"></span>';
    } else {
        $post['icon_state'] = 'off';
        $post['icon'] ='<span class="fa fa-fw fa-calendar-times-o nwi-inactive" title="'.$MOD_NEWS_IMG['POST_INACTIVE'].'"></span>';
    }

    list($previewwidth,
        $previewheight,
        $thumbwidth,
        $thumbheight
    ) = mod_nwi_get_sizes($section_id);

    // posting (preview) image
    if ($post['image'] != "") {
        $imgdata = mod_nwi_img_get($post['image']);
        $post_img = "<img src='".WB_URL.MEDIA_DIRECTORY.'/.news_img/'.$post['image'].MediaUploadArea::version('.news_img/'.$post['image'])."' alt='".htmlspecialchars($post['title'], ENT_QUOTES | ENT_HTML401)."' />";
    } else {
        $post_img = "<img src='".WB_URL."/modules/news_img/images/nopic.png' alt='empty placeholder' style='width:".$previewwidth."px;' />";
    }
    $post['post_img'] = $post_img;

    // the same for the list in the backend: only the URL, '' without a file
    $post['thumb_url'] = $post['image'] != '' && is_file(WB_PATH.MEDIA_DIRECTORY.'/.news_img/'.$post['image'])
        ? WB_URL.MEDIA_DIRECTORY.'/.news_img/'.rawurlencode($post['image']).MediaUploadArea::version('.news_img/'.$post['image'])
        : '';

    // post link
    $post['post_link'] = page_link($post['link']);
    $post['post_link_path'] = str_replace(WB_URL, WB_PATH, $post['post_link']);
    $post['next_link'] = (isset($post['next_link']) && strlen($post['next_link'])>0 ? page_link($post['next_link']) : null);
    $post['prev_link'] = (isset($post['prev_link']) && strlen($post['prev_link'])>0 ? page_link($post['prev_link']) : null);

    if (isset($_GET['p']) and intval($_GET['p']) > 0) {
        $post['post_link'] .= '?p='.intval($_GET['p']);
    }
    if (isset($_GET['g']) and is_numeric($_GET['g'])) {
        if (isset($_GET['p']) and $position > 0) {
            $delim = '&amp;';
        } else {
            $delim = '?';
        }
        $post['post_link'] .= $delim.'g='.$_GET['g'];
        $post['next_link'] = (strlen($post['next_link'])>0 ? $post['next_link'].'?g='.$_GET['g'] : null);
		$post['prev_link'] = (strlen($post['prev_link'])>0 ? $post['prev_link'].'?g='.$_GET['g'] : null);
    }

    // publishing date
    if ($post['published_when'] === '0') {
        $post['published_when'] = time();
    }
    if(!defined('CAT_PATH')) {
        if ($post['published_when'] > $post['posted_when']) {
            $post['post_date'] = date(DATE_FORMAT, $post['published_when']+TIMEZONE);
            $post['post_time'] = date(TIME_FORMAT, $post['published_when']+TIMEZONE);
        } else {
            $post['post_date'] = date(DATE_FORMAT, $post['posted_when']+TIMEZONE);
            $post['post_time'] = date(TIME_FORMAT, $post['posted_when']+TIMEZONE);
        }
        $post['published_date'] = date(DATE_FORMAT, $post['published_when']+TIMEZONE);
        $post['published_time'] = date(TIME_FORMAT, $post['published_when']+TIMEZONE);

        $post['publishing_date'] = date(DATE_FORMAT, ( $post['published_when']==0 ? time()+TIMEZONE : $post['published_when']+TIMEZONE )) . ' ' . $post['published_time'];
        $post['publishing_end_date'] = ( $post['published_until']!=0 ? date(DATE_FORMAT, $post['published_until']+TIMEZONE) : '' );
        if(strlen($post['publishing_end_date'])>0) {
            $post['publishing_end_date'] .= ' ' . date(TIME_FORMAT, $post['published_until']+TIMEZONE);
        }

        if (file_exists($post['post_link_path'])) {
            $post['create_date'] = date(DATE_FORMAT, filemtime($post['post_link_path'])+TIMEZONE);
            $post['create_time'] = date(TIME_FORMAT, filemtime($post['post_link_path'])+TIMEZONE);
        } else {
            $post['create_date'] = $post['published_date'];
            $post['create_time'] = $post['published_time'];
        }
    } else {
        if ($post['published_when'] > $post['posted_when']) {
            $post['post_date'] = CAT_Helper_DateTime::getDate($post['published_when']);
            $post['post_time'] = CAT_Helper_DateTime::getTime($post['published_when']);
        } else {
            $post['post_date'] = CAT_Helper_DateTime::getDate($post['posted_when']);
            $post['post_time'] = CAT_Helper_DateTime::getTime($post['posted_when']);
        }
        $post['published_date'] = CAT_Helper_DateTime::getDate($post['published_when']);
        $post['published_time'] = CAT_Helper_DateTime::getTime($post['published_when']);
        $post['publishing_date'] = ( $post['published_when']==0 ? CAT_Helper_Datetime::getDateTime() : CAT_Helper_Datetime::getDateTime($post['published_when']) );
        $post['publishing_end_date'] = ( $post['published_until']==0 ? '' : CAT_Helper_Datetime::getDateTime($post['published_until']) );

        if (file_exists($post['post_link_path'])) {
            $post['create_date'] = CAT_Helper_DateTime::getDate(filemtime($post['post_link_path']));
            $post['create_time'] = CAT_Helper_DateTime::getTime($post['post_link_path']);
        } else {
            $post['create_date'] = $post['published_date'];
            $post['create_time'] = $post['published_time'];
        }
    }

    // Get group id, title, and image
    $group_id                = $post['group_id'];
    $post['group_title']     = ( isset($group_map[$group_id]) ? $group_map[$group_id]['title'] : null );
    $post['group_image']     = ( isset($group_map[$group_id]) ? $group_map[$group_id]['image'] : null );
    $post['group_image_url'] = WB_URL."/modules/news_img/images/nopic.png";
    $post['display_image']   = ($post['group_image'] == '') ? "none" : "inherit";
    $post['display_group']   = ($group_id == 0) ? 'none' : 'inherit';
    if ($post['group_image'] != "") {
        $post['group_image_url'] = $post['group_image'];
        $post['group_image'] = "<img class='mod_nwi_grouppic' src='".$post['group_image_url']."' alt='".htmlspecialchars($post['group_title'], ENT_QUOTES | ENT_HTML401)."' title='".htmlspecialchars($TEXT['GROUP'].": ".$post['group_title'], ENT_QUOTES | ENT_HTML401)."' />";
    }

    // fallback to group image if there's no preview image
    $post['post_or_group_image'] = (
        ($post['image'] != "")
        ? $post['post_img']
        : $post['group_image']
    );

    // user
    $post['display_name'] = isset($users[$post['posted_by']]) ? $users[$post['posted_by']]['display_name'] : '<i>'.$users[0]['display_name'] .'</i>';
    $post['username'] = isset($users[$post['posted_by']]) ? $users[$post['posted_by']]['username'] : '<i>'.$users[0]['username'] .'</i>';
    $post['email'] = isset($users[$post['posted_by']]) ? $users[$post['posted_by']]['email'] : '<i>'.$users[0]['email'] .'</i>';

    return $post;

}   // end function mod_nwi_post_process()


/**
 * Gallery images of a post: the rows, or with $render each rendered through
 * the section's image_loop.
 *
 * Settings are only read when rendering, and for the post's own section.
 * They used to be read every time from a global $section_id, which only a
 * post's access file sets — on the list page view.php runs inside
 * get_section_content(), the lookup missed and every post logged "Trying
 * to access array offset on null".
 *
 * @param int  $post_id
 * @param bool $render
 * @return array
 **/
function mod_nwi_img_get_by_post(int $post_id, bool $render)
{
    global $database;

    $rows = $database->fetchAll(
        "SELECT * FROM `{TP}mod_news_img_img` WHERE `post_id` = ? ORDER BY `position`, `id` ASC",
        [$post_id]
    );
    if (!$render || empty($rows)) {
        return $rows;
    }

    $sectionId = (int) $database->fetchValue(
        "SELECT `section_id` FROM `{TP}mod_news_img_posts` WHERE `post_id` = ?",
        [$post_id]
    );
    $settings     = mod_nwi_settings_get($sectionId);
    $thumbsizeraw = explode('x', (string) $settings['imgthumbsize']) + ['', ''];
    $baseUrl      = WB_URL . MEDIA_DIRECTORY . '/.news_img/' . $post_id . '/';

    $images = array();
    foreach ($rows as $row) {
        // an edited image keeps its name, so its thumbnail and address have to follow
        $version = MediaUploadArea::version('.news_img/' . $post_id . '/' . $row['picname']);
        if ($version !== '') {
            mod_nwi_img_renew_thumb($sectionId, WB_PATH . MEDIA_DIRECTORY . '/.news_img/' . $post_id . '/', $row['picname']);
        }
        $images[] = str_replace(
            array('[IMAGE]', '[DESCRIPTION]', '[THUMB]', '[THUMBWIDTH]', '[THUMBHEIGHT]', '[WB_URL]'),
            array(
                $baseUrl . $row['picname'] . $version,
                $row['picdesc'],
                $baseUrl . 'thumb/' . $row['picname'] . $version,
                $thumbsizeraw[0],
                $thumbsizeraw[1],
                WB_URL
            ),
            (string) $settings['image_loop']
        );
    }

    return $images;
}

// ========== Other ============================================================

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_sections()
{
    global $database;
    $sections = array();
    $query_sections = $database->query(sprintf(
        "SELECT `section_id`,`page_id` FROM `%ssections` " .
        "WHERE `module`='%s' ORDER BY `page_id`,`section_id` ASC",
        TABLE_PREFIX, 'news_img'
    ));
    if ($query_sections->numRows() > 0) {
        while ($sect = $query_sections->fetchRow()) {
            $sections[] = $sect;
        }
    }
    return $sections;
}   // end function mod_nwi_sections()


/**
 *
 * @access
 * @return
 **/
 function mod_nwi_settings_get($section_id)
{
    global $database;
    $row = $database->fetchRow(
        "SELECT * FROM `{TP}mod_news_img_settings` WHERE `section_id` = ?",
        [$section_id]
    );

    // A section with no settings row yet (add.php's INSERT never ran, or the
    // row was lost some other way) used to make this return nothing, which
    // callers then indexed into directly (mod_nwi_get_order(), mod_nwi_get_sizes(),
    // mod_nwi_posts_getall()) — "Trying to access array offset on null" and,
    // for the *size fields, a null passed into substr_count(). Same defaults
    // add.php seeds for a freshly added section, so behavior matches what a
    // normal install would have produced. fetchRow() returns null on a miss.
    if ($row === null) {
        return [
            'section_id'      => $section_id,
            'view_order'      => 0,
            'posts_per_page'  => 0,
            'resize_preview'  => '125x125',
            'imgthumbsize'    => '100x100',
            'imgmaxwidth'     => '900',
            'imgmaxheight'    => '900',
            'imgmaxsize'      => 0,
            'img_convert'     => '',
            'list_thumbs'     => 'Y',
            'editors'         => null,
            'gallery'         => 'fotorama',
            'use_gallery'     => 'Y',
            'view'            => 'default',
            'mode'            => 'default',
            'use_second_block'=> 'N',
            'show_settings_only_admins' => 'N',
            'header' => '', 'post_loop' => '', 'footer' => '', 'block2' => '',
            'post_header' => '', 'post_content' => '', 'image_loop' => '', 'post_footer' => '',
        ];
    }

    return $row;
}   // end function mod_nwi_settings_get()

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_get_dates()
{
    global $admin;

    // get publishedwhen and publisheduntil
    $publishedwhen = jscalendar_to_timestamp(mod_nwi_escapeString($admin->get_post('publishdate')));
    if ($publishedwhen == '' || $publishedwhen < 1) {
        $publishedwhen=0;
    } else {
        if(!defined('CAT_PATH')) {
            $publishedwhen -= TIMEZONE;
        }
    }

    $publisheduntil = jscalendar_to_timestamp(mod_nwi_escapeString($admin->get_post('enddate')), $publishedwhen);
    if ($publisheduntil == '' || $publisheduntil < 1) {
        $publisheduntil=0;
    } else {
        if(!defined('CAT_PATH')) {
            $publisheduntil -= TIMEZONE;
        }
    }
    return array($publishedwhen, $publisheduntil);
}   // end function mod_nwi_get_dates()


/** The text fields of a post that have an editor: id of the field => label. */
function mod_nwi_editor_fields(): array
{
    return array(
        'short'  => L_('TEXT:SHORT'),
        'long'   => L_('TEXT:LONG'),
        'block2' => L_('TEXT:BLOCK').' 2',
    );
}

/**
 * The editor chosen for each text field of a post: id of the field => a value of
 * WysiwygEditor::choices(), "default" for the default editor of the website or
 * "default:minimal" for its mode of this name. From the JSON column "editors"
 * of the settings; what is not in it has the default given here.
 */
function mod_nwi_editor_choices(array $settings): array
{
    $defaults = array('short' => 'default:minimal', 'long' => 'default', 'block2' => 'default');
    $saved    = json_decode((string) ($settings['editors'] ?? ''), true);
    return array_replace($defaults, array_filter(array_intersect_key(is_array($saved) ? $saved : array(), $defaults), 'is_string'));
}

/** A text field of a post with the editor from the settings (HTML). */
function mod_nwi_editor(string $id, string $content, string $choice): string
{
    $options = WysiwygEditor::choiceOptions($choice);
    // the short text gets more room if somebody has chosen a mode with more buttons;
    // TinyMCE would also show only its small toolbar in a low field
    $low = $id === 'short' && in_array($options['config'], array('', 'minimal'), true);
    return WysiwygEditor::render($id, htmlspecialchars($content), $options + array('height' => $low ? '150px' : ($id === 'short' ? '300px' : '350px')));
}

/**
 * The orders to choose from: value of view_order => language key, icon.
 * In the sequence of the settings; the values are saved, so they stay.
 */
function mod_nwi_orders(): array
{
    return array(
        0 => array('ORDER_CUSTOM', 'fa-list-ol'),
        1 => array('ORDER_START_NEWEST', 'fa-calendar-check-o'),
        6 => array('ORDER_START_OLDEST', 'fa-calendar-check-o'),
        5 => array('ORDER_END_EARLIEST', 'fa-calendar-times-o'),
        2 => array('ORDER_END_LATEST', 'fa-calendar-times-o'),
        3 => array('ORDER_EDITED', 'fa-pencil'),
        4 => array('ORDER_CREATED', 'fa-plus'),
    );
}

/** Column and direction of the order of a section, see mod_nwi_orders(). */
function mod_nwi_get_order(int $section_id)
{
    $settings = mod_nwi_settings_get($section_id);
    return match ((int) $settings['view_order']) {
        1       => array('published_when', 'DESC'),
        2       => array('published_until', 'DESC'),
        3       => array('posted_when', 'DESC'), // set whenever a post is saved
        4       => array('post_id', 'DESC'),
        5       => array('published_until', 'ASC'),
        6       => array('published_when', 'ASC'),
        default => array('position', 'DESC'),
    };
}   // end function mod_nwi_get_order()

/**
 * The same for ORDER BY, the table of posts being `t1`. Posts without the
 * date (0) come last in both directions; equal ones have a fixed order.
 */
function mod_nwi_order_sql(int $section_id): string
{
    list($order_by, $direction) = mod_nwi_get_order($section_id);
    return ($direction === 'ASC' ? "`t1`.`$order_by` = 0, " : '')
        . "`t1`.`$order_by` $direction, `t1`.`post_id` $direction";
}

/**
 * The visible posts before and after a post in the order of its section,
 * within the group of the URL (?g=) if there is one.
 *
 * @return array{0: ?array, 1: ?array}  post_id and link each, null at the ends
 */
function mod_nwi_post_neighbours(int $post_id, int $section_id): array
{
    global $database;
    $params = array($section_id, $post_id, time(), time());
    $group  = '';
    if (isset($_GET['g'])) {
        $group    = ' AND `t1`.`group_id` = ?';
        $params[] = (int) $_GET['g'];
    }
    $result = $database->query(
        "SELECT `t1`.`post_id`, `t1`.`link` FROM `{TP}mod_news_img_posts` AS `t1`"
        . " WHERE `t1`.`section_id` = ? AND (`t1`.`post_id` = ? OR (`t1`.`active` = 1"
        . " AND (`t1`.`published_when` = 0 OR `t1`.`published_when` <= ?)"
        . " AND (`t1`.`published_until` = 0 OR `t1`.`published_until` >= ?)$group))"
        . " ORDER BY ".mod_nwi_order_sql($section_id),
        $params
    );
    $before = null;
    while ($result && $row = $result->fetchRow()) {
        if ((int) $row['post_id'] === $post_id) {
            return array($before, $result->fetchRow() ?: null);
        }
        $before = $row;
    }
    return array(null, null);
}

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_get_query_extra()
{
    global $database;
    $query_extra = '';

    // ----- filter by group? --------------------------------------------------
    if (isset($_GET['g']) and is_numeric($_GET['g'])) {
        $query_extra = " AND group_id = '".$_GET['g']."'";
    }

    // ----- filter by date?  --------------------------------------------------
    if(
           isset($_GET['m'])      && is_numeric($_GET['m'])
        && isset($_GET['y'])      && is_numeric($_GET['y'])
        && isset($_GET['method']) && is_numeric($_GET['method'])
    ) {
        $startdate = mktime(0, 0, 0, $_GET['m'], 1, $_GET['y']);
        $enddate   = mktime(0, 0, 0, $_GET['m']+1, 1, $_GET['y']);
        switch ($_GET['method']) {
        case 0:
            $date_option = "posted_when";
            break;
        case 1:
            $date_option = "published_when";
            break;
        }
        $query_extra .= " AND ".$date_option." >= '$startdate' AND ".$date_option." < '$enddate'";
    }

    // ----- filter by tags? ---------------------------------------------------
    if(isset($_GET['tags']) && strlen($_GET['tags'])) {
        $filter_posts = array();
        $tags = mod_nwi_escape_tags($_GET['tags']);
        $r = $database->query(
            "SELECT `t2`.`post_id` FROM `".TABLE_PREFIX."mod_news_img_tags` as `t1` ".
            "JOIN `".TABLE_PREFIX."mod_news_img_tags_posts` AS `t2` ".
            "ON `t1`.`tag_id`=`t2`.`tag_id` ".
            "WHERE `tag` IN ('".implode("', '", $tags)."') ".
            "GROUP BY `t2`.`post_id`"
        );
        while ($row=$r->fetchRow()) {
            $filter_posts[] = $row['post_id'];
        }
        if (count($filter_posts)>0) {
            $query_extra.= " AND `t1`.`post_id` IN (".implode(',', array_values($filter_posts)).") ";
        }
    }

    return $query_extra;
}   // end function mod_nwi_get_query_extra()

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_get_sizes($section_id)
{
    $settings = mod_nwi_settings_get($section_id);
    // preview images size
    $previewwidth = $previewheight = $thumbwidth = $thumbheight = '';
    if (substr_count($settings['resize_preview'], 'x')>0) {
        list($previewwidth, $previewheight) = explode('x', $settings['resize_preview'], 2);
    }
    if (substr_count($settings['imgthumbsize'], 'x')>0) {
        list($thumbwidth, $thumbheight) = explode('x', $settings['imgthumbsize'], 2);
    }
    return array(
        $previewwidth,
        $previewheight,
        $thumbwidth,
        $thumbheight
    );
}   // end function mod_nwi_get_sizes()



function mod_nwi_escapeString($string)
{
    global $database;
    if(method_exists($database,'escapeString')) {
        return $database->escapeString($string);
    } else {
        if(defined('CAT_PATH')) {
            $quoted = $database->conn()->quote($string);
            $quoted = substr_replace($quoted,'',0,1);
            $quoted = substr_replace($quoted,'',-1,1);
            return $quoted;
        }
    }
}

function mod_nwi_return_bytes($val)
{
    $val  = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $val  = intval($val);
    switch ($last) {
        case 'g':
            $val *= 1024;
            // no break
        case 'm':
            $val *= 1024;
            // no break
        case 'k':
            $val *= 1024;
    }

    return $val;
}

function mod_nwi_create_file(string $filename, ?string $filetime=null, ?string $postID=null, ?string $sectionID=null, ?string $pageID=null)
{
    global $page_id, $section_id, $post_id;

    if(!empty($postID)) {
        $post_id = $postID;
    }
    // on copy/move, the ID of the new sections is passed; in all other cases
    // we use the ID of the current section
    if(empty($sectionID)) {
        $sectionID = $section_id;
    }
    if(empty($pageID)) {
        $pageID = $page_id;
    }

    // We need to create a new file
    // First, delete old file if it exists
    if (file_exists($filename)) {
        $filetime = !empty($filetime) ? $filetime :  filemtime($filename);
        unlink($filename);
    } else {
        $filetime = !empty($filetime) ? $filetime : time();
    }
    // The depth of the page directory in the directory hierarchy
    // '/pages' is at depth 1
    $pages_dir_depth = count(explode('/', PAGES_DIRECTORY))-1;
    // Work-out how many ../'s we need to get to the index page
    $index_location = '../';
    for ($i = 0; $i < $pages_dir_depth; $i++) {
        $index_location .= '../';
    }

    // Write to the filename
    $content = ''.
'<?php
$page_id = '.$pageID.';
$section_id = '.$sectionID.';
$post_id = '.$post_id.';

define("POST_SECTION", $section_id);
define("POST_ID", $post_id);
require("'.$index_location.'index.php");
?>';
    if ($handle = fopen($filename, 'w+')) {
        fwrite($handle, $content);
        fclose($handle);
        if ($filetime) {
            touch($filename, $filetime);
        }
        change_mode($filename);
    }
}

/**
 *
 * @access 
 * @return
 **/
function mod_nwi_escape_tags($tags)
{
    global $database;
    if(empty($tags)) {
        return array();
    }
    $tags = explode(",", $tags);
    foreach($tags as $i => $tag) {
        $tags[$i] = mod_nwi_escapeString($tag);
    }
    return $tags;
}   // end function mod_nwi_escape_tags()


function mod_nwi_replacements()
{
    // all known placeholders
    $vars = array(
        'BACK',                         // back to list link
        'CONTENT',                      // content_short + content_long
        'CONTENT_BLOCK2',               // optional block 2
        'CONTENT_LONG',                 // long content
        'CONTENT_SHORT',                // short content (teaser)
        'CREATED_DATE',                 // post added
        'CREATED_TIME',                 // post added time
        'DISPLAY_GROUP',                // wether to show the group name
        'DISPLAY_IMAGE',                // wether to show the preview image
        'DISPLAY_NAME',                 // user's (who posted) display name
        'DISPLAY_PREVIOUS_NEXT_LINKS',  // wether to show prev/next
        'EMAIL',                        // user's (who posted) email address
        'GROUP_ID',                     // ID of the group the post is linked to
        'GROUP_IMAGE',                  // image of the group
        'GROUP_IMAGE_URL',              // image url
        'GROUP_TITLE',                  // group title
        'IMAGE',                        // preview image
		'IMAGE_URL',					// URL of preview image without <img src>
        'IMAGES',                       // gallery images
        'LINK',                         // "read more" link
		'HREF',							// link to post detail including href=""
		'AOPEN',						// complete <a href=""> if long text or gallery exists
		'ACLOSE',						// closing </a> if long text or gallery exists
        'MODI_DATE',                    // post modification date
        'MODI_TIME',                    // post modification time
        'NEXT_LINK',                    // next link
        'NEXT_PAGE_LINK',               // next page link
        'OF',                           // text "of" ("von")
        'OUT_OF',                       // text "out of" ("von")
        'PAGE_TITLE',                   // page title
        'POST_ID',                      // ID of the post
        'POST_OR_GROUP_IMAGE',          // use group image if there's no preview image
        'PREVIOUS_LINK',                // prev link
        'PREVIOUS_PAGE_LINK',           // prev page link
        'PUBLISHED_DATE',               // published date
        'PUBLISHED_TIME',               // published time
        'SHORT',                        // alias for CONTENT_SHORT
        'SHOW_READ_MORE',               // wether to show "read more" link
        'TAGS',                         // tags		
		'TAGLIST',						// tags without formatting
        'TEXT_AT',                      // text for "at" ("um")
        'TEXT_BACK',                    // text for "back" ("zurück")
        'TEXT_LAST_CHANGED',            // text for "last changed" ("zuletzt geändert")
        'TEXT_NEXT_POST',                // text for "next post" ("nächster Beitrag")
        'TEXT_O_CLOCK',                 // text for "o'clock" ("Uhr")
        'TEXT_ON',                      // text for "on" ("am")
        'TEXT_POSTED_BY',               // text for "posted by" ("verfaßt von")
        'TEXT_PREV_POST',               // text for "previous post" ("voriger Beitrag")
        'TEXT_READ_MORE',               // text for "read more" ("Weiterlesen")
        'TITLE',                        // post title (heading)
        'USER_ID',                      // user's (who posted) ID
        'USERNAME',                     // user's (who posted) username
    );
    $default_replacements = array(
        
    );
    return array($vars,$default_replacements);
}

function mod_nwi_display_news_items(
	$group_id = 0,                  // IDs of news to show, matching defined $group_id_type (default:=0, all news, 0..N, or array(2,4,5,N) to limit news to IDs matching $group_id_type)
	$max_news_items = 10,           // maximum number of news shown (default:= 10, min:=1, max:= 999)
	$max_news_length = -1,          // maximum length of the short news text shown (default:=-1 => full news length)
	$lang_id = 'AUTO',              // language file to load and lang_id used if $lang_filer = true (default:= auto, examples: AUTO, DE, EN)
	$strip_tags = true,             // true:=remove tags from short and long text (default:=true); false:=don´t strip tags
	$allowed_tags = '<p><a><img>',  // tags not striped off (default:='<p><a><img>')
	$custom_placeholder = false,    // false:= none (default), array('MY_VAR_1' => '%TAG%#', ... 'MY_VAR_N' => '#regex_N#' ...)
	$sort_by = 1,                   // 1:=position (default), 2:=posted_when, 3:=published_when, 4:=random order 5:=published_until
	$sort_order = 1,                // 1:=descending (default), 2:=ascending
	$not_older_than = 0,            // 0:=disabled (default), 0-999 (only show news `published_when` date <=x days; 12 hours:=0.5)
    $is_not_older_than = 0,         // alias for not_older_than
	$group_id_type = 'group_id',    // type used by group_id to extract news entries (supported: 'group_id', 'page_id', 'section_id', 'post_id')
	$lang_filter = false,           // flag to enable language filter (default:= false, show only news from a news page, which language fits $lang_id)
    $skip = null,
    $tags = null,
    $groups_on_tags = false,        // wether to use the group_id if $skip or $tags is set
    $view = null,                   // CSS view to use
    $aslist = false
) {
	$output = mod_nwi_get_news_items(
		$options = array(
			'group_id_type'      => $group_id_type,
			'group_id'           => $group_id,
			'max_news_items'     => $max_news_items,
			'max_news_length'    => $max_news_length,
			'strip_tags'         => $strip_tags,
			'allowed_tags'       => $allowed_tags,
			'custom_placeholder' => $custom_placeholder,
			'sort_by'            => $sort_by,
			'sort_order'         => $sort_order,
			'not_older_than'     => $not_older_than,
		        'is_not_older_than'  => $is_not_older_than,
			'lang_id'            => $lang_id,
			'lang_filter'        => $lang_filter,
		        'skip'               => $skip,
			'tags'               => $tags,
			'taglist'	     => $tagList,
            		'groups_on_tags'     => $groups_on_tags,
            		'view'               => $view,
            		'aslist'             => $aslist,
		)
	);
	echo $output;
}

function mod_nwi_get_news_items($options=array())
{
	global $wb, $database, $LANG;

	// default settings
	$defaults = array(
		'group_id_type' => 'group_id',    // type used by group_id to extract news entries (supported: 'group_id', 'page_id', 'section_id', 'post_id')
		'group_id' => 0,                  // IDs of news to show, matching defined $group_id_type (default:=0, all news, 0..N, or array(2,4,5,N) to limit news to IDs matching $group_id_type)
		'start_news_item' => 0,           // start showing news from the Nth news item onwards (default:= 0, min:=-999, max:= 999); Note: -1: last item, -2: 2nd last etc.
		'max_news_items' => 10,           // maximum number of news shown (default:= 10, min:=1, max:= 999)
		'max_news_length' => -1,          // maximum length of the short news text shown (default:=-1 => full news length)
		'strip_tags' => true,             // true:=remove tags from short and long text (default:=true); false:=dont strip tags
		'allowed_tags' => '<p><a><img>',  // tags not striped off (default:='<p><a><img>')
		'sort_by' => 1,                   // 1:=position (default), 2:=posted_when, 3:=published_when, 4:=random order 5:=published_until
		'sort_order' => 1,                // 1:=descending (default), 2:=ascending
		'not_older_than' => 0,            // 0:=disabled (default), 0-999 (only show news `published_when` date <=x days; 12 hours:=0.5)
        'is_not_older_than' => 0,
		'lang_id' => 'AUTO',              // language file to load and lang_id used if $lang_filer = true (default:= auto, examples: AUTO, DE, EN)
		'lang_filter' => false,	          // flag to enable language filter (default:= false, show only news from a news page, which language fits $lang_id)
        'skip' => null,                   // do not show posts with the given list of tags (default:=none)
        'tags' => null,                   // show posts with only the given list of tags		
		'taglist' => null,				  // show tags as simple list
        'groups_on_tags' => false,        // wether to use the group_id if $skip or $tags is set
        'view' => 'default',              // use css from subfolder ('default','faq',...)
        'aslist' => false                 // unordered list of titles
	);

	// merge defaults and options array and remove unsupported keys
	$settings = array_merge($defaults, $options);
	foreach($settings as $key => $value) {
		if(!array_key_exists($key, $defaults)) {
			unset($settings[$key]);
		}
	}

	// export variables into function scope
	extract($settings);

	/**
	 * Sanitize user specified function parameters
	 */
	mod_nwi_sanitize_input($group_id, 'i{0;0;999}');
	mod_nwi_sanitize_input($start_news_item, 'i{0;-999;999}');
	mod_nwi_sanitize_input($max_news_items, 'i{10;1;999}');
	mod_nwi_sanitize_input($max_news_length, 'i{-1;0;250}');
	mod_nwi_sanitize_input($strip_tags, 'b');
	mod_nwi_sanitize_input($allowed_tags, 's{TRIM}');
	mod_nwi_sanitize_input($sort_by, 'i{1;1;5}');
	mod_nwi_sanitize_input($sort_order, 'i{1;1;2}');
	mod_nwi_sanitize_input($not_older_than, 'd{0;0;999}');
    mod_nwi_sanitize_input($is_not_older_than, 'd{0;0;999}');
	mod_nwi_sanitize_input($group_id_type, 'l{group_id;group_id;page_id;section_id;post_id}');
	mod_nwi_sanitize_input($lang_filter, 'b');
    mod_nwi_sanitize_input($skip,'s{TRIM|STRIP|ENTITIES}');
    mod_nwi_sanitize_input($tags,'s{TRIM|STRIP|ENTITIES}');
    mod_nwi_sanitize_input($groups_on_tags,'b');
    mod_nwi_sanitize_input($view,'s{TRIM|STRIP|ENTITIES}');

    $sql_group_id = null;
    $sql_not_older_than = null;
    $sql_lang_filter = null;
    $sql_sort_order = null;
    $sql_limit = null;

    // the "tags" param may be passend by a page link
    if(!strlen($tags) && isset($_GET['tags']) ) {
        $tags = htmlspecialchars($_GET['tags']);
        mod_nwi_sanitize_input($tags,'s{TRIM|STRIP|ENTITIES}');
    }

    // ---------- group handling -----------------------------------------------

    // show all news items if 0 is contained in group_id array
	if (is_array($group_id) && in_array(0, $group_id)) $group_id = 0;

    // check for multiple groups or single group values
	if (is_array($group_id)) {
		// SQL query for multiple groups
		$sql_group_id = "t1.`$group_id_type` IN (" . implode(',', $group_id) . ")";
	} else {
		// SQL query for single or empty groups
		$sql_group_id = ($group_id) ? "t1.`$group_id_type` = '$group_id'" : '1';
	}

    // ---------- time filter --------------------------------------------------
	$server_time = time();
	$sql_not_older_than = '1';
    if($is_not_older_than > 0) {
        $not_older_than = $is_not_older_than;
    }
	if ($not_older_than > 0) {
		$sql_not_older_than = ' (t1.`published_when` >= \'' . ($server_time - ($not_older_than * 24 * 60 * 60)) . '\')';
	}

    // ---------- language filter ----------------------------------------------
    $sql_lang_filter = '1';
	if ($lang_filter) {
        if(!defined('CAT_PATH')) {
		    $page_ids = getPageIdsByLanguage($lang_id);
        } else {
            $pages = CAT_Helper_Page::getPagesForLang($lang_id);
            $page_ids = array();
            foreach($pages as $i => $pg) {
                $pages_ids[] = $pg['page_id'];
            }
        }
		if (count($page_ids) > 0) {
			$sql_lang_filter = 't1.`page_id` in (' . implode(',', $page_ids) . ')';
		}
	}

    // ---------- page visibility ----------------------------------------------
    // only news of pages the visitor may see (private/registered pages and
    // their viewing groups); the droplet can be called with any group_id
    $sql_visible = '1';
    if (isset($wb) && $wb instanceof frontend) {
        $visible_ids = array();
        $news_sections = $database->fetchAll(
            "SELECT s.`section_id`, p.`visibility`, p.`viewing_groups`, p.`viewing_users`
               FROM `{TP}sections` s
               JOIN `{TP}pages` p ON p.`page_id` = s.`page_id`
              WHERE s.`module` = 'news_img'"
        );
        foreach ($news_sections as $sec) {
            if ($wb->page_is_visible($sec)) {
                $visible_ids[] = (int) $sec['section_id'];
            }
        }
        $sql_visible = count($visible_ids)
            ? 't1.`section_id` IN (' . implode(',', $visible_ids) . ')'
            : '0';
    }

    // ---------- tag filter ---------------------------------------------------
    $filter_posts = array();
    $sql_filter_posts = null;
    if(!empty($skip)) {
        $skip_tags = explode(",",urldecode($skip));
        foreach($skip_tags as $i => $t) {
            $skip_tags[$i] = mod_nwi_escapeString($t);
        }
        $r = $database->query(
            "SELECT `t2`.`post_id` FROM `".TABLE_PREFIX."mod_news_img_tags` as `t1` ".
            "JOIN `".TABLE_PREFIX."mod_news_img_tags_posts` AS `t2` ".
            "ON `t1`.`tag_id`=`t2`.`tag_id` ".
            "WHERE `tag` IN ('".implode("', '", $skip_tags)."') ".
            "GROUP BY `t2`.`post_id`"
        );
        while($row=$r->fetchRow()) {
            $filter_posts[] = $row['post_id'];
        }
        if(count($filter_posts)>0) {
            $sql_filter_posts = " AND `t1`.`post_id` NOT IN (".implode(',',array_values($filter_posts)).") ";
        }
    }
    if(!empty($tags)) {
        $tags = explode(",",urldecode($tags));
        foreach($tags as $i => $t) {
            $tags[$i] = mod_nwi_escapeString($t);
        }
        $r = $database->query(
            "SELECT `t2`.`post_id` FROM `".TABLE_PREFIX."mod_news_img_tags` as `t1` ".
            "JOIN `".TABLE_PREFIX."mod_news_img_tags_posts` AS `t2` ".
            "ON `t1`.`tag_id`=`t2`.`tag_id` ".
            "WHERE `tag` IN ('".implode("', '", $tags)."') ".
            "GROUP BY `t2`.`post_id`"
        );
        while($row=$r->fetchRow()) {
            $filter_posts[] = $row['post_id'];
        }
        if(count($filter_posts)>0) {
            $sql_filter_posts = " AND `t1`.`post_id` IN (".implode(',',array_values($filter_posts)).") ";
        } else { // no posts for any tag
            $sql_filter_posts = " AND `t1`.`post_id`='-1'";
        }
        if($groups_on_tags == false) {
            $sql_group_id = '1';
        }
    }

    // ---------- sort order ---------------------------------------------------
    $order_by_options = array('t1.`position`', 't1.`posted_when`', 't1.`published_when`', 'RAND()', 't1.`published_until`'); 
	$sql_order_by = $order_by_options[$sort_by - 1];
	$sql_sort_order = ($sort_order == 1) ? 'DESC' : 'ASC';

    $sql = "SELECT t1.*
		FROM `%smod_news_img_posts` as t1
		WHERE t1.`active`='1'
		AND $sql_group_id
		AND $sql_lang_filter
		AND $sql_visible
		AND (t1.`published_when` = '0' or t1.`published_when` <= '$server_time')
		AND (t1.`published_until` = '0' OR t1.`published_until` >= '$server_time')
		AND $sql_not_older_than
        $sql_filter_posts
		GROUP BY t1.`post_id`
		ORDER BY $sql_order_by $sql_sort_order
	";

    // ---------- limit --------------------------------------------------------
    // start from N-th last news item if $start_news_items is negative
	if ($start_news_item < 0) {
		// find total news items matching SQL query
		$results = $database->query(sprintf($sql,TABLE_PREFIX));
		$total_news = ($results) ? $results->numRows() : 0;
		// adjust start_news_item to the N-th last news item
		$start_news_item = $total_news + $start_news_item;
		if ($start_news_item < 0) $start_news_item = 0;
	}

    $sql .= "
		LIMIT $start_news_item, $max_news_items
	";

    $query_posts = $database->query(sprintf($sql,TABLE_PREFIX));

    if(!empty($query_posts) && $query_posts->numRows()>0) {
        // map group index to title
        list($groups,$pages) = mod_nwi_get_all_groups(0,0);
        $group_map = array();
        foreach($groups as $pg => $sections) {
            foreach($sections as $section_id => $grps) {
                foreach($grps as $i => $g) {
                    $group_map[$g['group_id']] = ( empty($g['title']) ? $TEXT['NONE'] : $g['title'] );
                }
            }
        }
        // get users
        $users = mod_nwi_users_get();
        // add "unknown" user
        $users[0] = array(
            'username' => 'unknown',
            'display_name' => 'unknown',
            'email' => ''
        );
        while($post = $query_posts->fetchRow()) {
            $post['content_short'] = ($strip_tags) ? strip_tags($post['content_short'], $allowed_tags) : $post['content_short'];
			$post['content_long'] = ($strip_tags) ? strip_tags($post['content_long'], $allowed_tags) : $post['content_long'];
			// shorten news text to defined news length (-1 for full text length)
			if ($max_news_length != -1 && strlen($row['content_short']) > $max_news_length) {
				// truncate text if user asked for using CakePHP truncate function
				$post['content_short'] = nia_truncate($post['content_short'], $max_news_length);
			}
            // tags
            $tags = mod_nwi_get_tags_for_post($post['post_id']);						
			$tagListArray = array();
            foreach ($tags as $i => $tag) {
                $tags[$i] = "<span class=\"mod_nwi_tag\" id=\"mod_nwi_tag_".$post['post_id']."_".$i."\""
                          . (strlen($tag['tag_color'])>0 ? " style=\"background-color:".$tag['tag_color']."\"" : "" ) .">"
                          . "<a href=\"".$wb->page_link(PAGE_ID)."?tags=".$tag."\">".$tag."</a></span>";				
				$taglistArray[$i] = $tag['tag'];		  
            }	
			if (is_array($taglistArray)) { $taglist = implode(',',$taglistArray); } else { $taglist=''; }
            // gallery images - wichtig für link "weiterlesen"  SHOW_READ_MORE
            $images = mod_nwi_gallery_images((int) $post['post_id'], (int) $post['section_id']);
            $anz_post_img = count($images);
			$post_href_link = 'href="'. $post['post_link'].'"';
			$post_a_open_tag = '<a '.$post_href_link.'>';
			$post_a_close_tag = '</a>';
            // no "read more" link if no long content
            if ( (strlen($post['content_long']) < 9) && ($anz_post_img < 1)) {
                $post['post_link'] = '#" onclick="javascript:void(0);return false;" style="cursor:no-drop;';
				$post_href_link = '';
				$post_a_open_tag ='';
				$post_a_close_tag ='';
            }
            $posts[] = mod_nwi_post_process($post, $post['section_id'], $users);
        }
    }

    if(!empty($settings['aslist']) && $settings['aslist']==true) {
        $output = array('<ul class="nia_posts">');
        foreach($posts as $p) {
            $output[] = '<li class="nia_post"><a href="'.WB_URL.PAGES_DIRECTORY.$p['link'].PAGE_EXTENSION.'">'.$p['title'].'</a></li>';
        }
        $output[] = '</ul>';
        return implode("\n",$output);
    }

    $tpl_data = mod_nwi_posts_render($section_id,$posts,0);

    $content = mod_nwi_render('view.twig', array(
        'view' => $view,
        'list' => $tpl_data,
    ));

    if(defined('CAT_PATH')) {
        $sql = 'SELECT `drop_file` FROM `%smod_droplets_extension` WHERE  `drop_droplet_name`="%s" AND `drop_page_id`=%d';
        $stmt = $database->query(sprintf($sql,TABLE_PREFIX,'getnewsitems',PAGE_ID));
        $data = $stmt->fetchAll();
        if(is_array($data)) {
            foreach($data as $i => $d) {
                if(pathinfo($d['drop_file'],PATHINFO_BASENAME)=='frontend.css') {
                    if(pathinfo(pathinfo($d['drop_file'],PATHINFO_DIRNAME),PATHINFO_BASENAME) != $view) {
                        CAT_Helper_Droplet::unregister_droplet_css('getNewsItems',PAGE_ID);
                    }
                }
            }
        }
        if(!CAT_Helper_Droplet::is_registered_droplet_css('getNewsItems',PAGE_ID)) {
            CAT_Helper_Droplet::register_droplet_css('getNewsItems',PAGE_ID,'news_img','views/'.$view.'/frontend.css');
        }
    }

    return $content;
}

/**
 * Function to sanitize function input parameters
*/
function mod_nwi_sanitize_input(&$input, $filter)
{
	// $input...        input variable to filter
	// $filter...       filter to apply for input variable
	//	Numeric filter: b|i¦d{default;min;max}
	//	List filter:    l{default;string1;string2;..;stringN}
	//	String filter:  s{TRIM|STRIP|ENTITIES}

	// check if a valid filter was supplied
	if (!preg_match('#(b|i|d|s|l)#i', $filter, $match)) {
		echo 'Filter: <b>' . htmlentities($filter) . '</b> is no valid filter expression.';
		die;
	}

	// convert user input to array (allows to handle single values and array identical)
	$temp = is_array($input) ? $input : array($input);

	// evaluate filter expressions
	$filter_type = strtolower($match[1]);
	switch ($filter_type) {
		case 'b': case 'i': case 'd': // numeric filter ($input can be single value or array)
			// check if optional filter values are supplied (default, min, max)
			$advanced_filter = (preg_match('#(i|d)\{([-.0-9]+);([-.0-9]+);([-.0-9]+)\}#i', $filter, $match));

			// loop over input values
			foreach($temp as $key => $value) {
				// force type casting to either integer or double
				if ($filter_type == 'b') $temp[$key] = (bool) $temp[$key];
				if ($filter_type == 'i') $temp[$key] = (int) $temp[$key];
				if ($filter_type == 'd') $temp[$key] = (float) $temp[$key];

				// check if value is within min/max range, if not use default value
				if ($advanced_filter) {
					$temp[$key] = ($temp[$key] >= $match[3] && $temp[$key] <= $match[4] ) ? $temp[$key] : $match[2];
				}
			}
			break;

		case 'l': // list filter
			// check for correct list filter: l{default;list1;list2;..;listN}
			if (!preg_match('#(l)\{([^;]+?);(.+)\}#i', $filter, $match)) {
				echo 'List filter: <b>' . htmlentities($filter) . '</b> invalid. Usage: <b>l{default;list1;list2;..listN}</b>.';
				die;
			}

			// create array with list values from regular expression
			$list_values = explode(';', $match[3]);

			// loop over input values
			foreach($temp as $key => $value) {
				// check if value is in list (return default value if not in list)
				$temp[$key] = (in_array($value, $list_values) ? $value : $match[2]);
			}
			break;

		case 's': // string filter
			// check for correct string filter: s{TRIM|STRIP|ENTITIES}
			if (!preg_match('#(s)\{(.+)\}#i', $filter, $match)) {
				echo 'String filter: <b>' . htmlentities($filter) . '</b> invalid. Usage: <b>s{STRIP;TRIM;ENTITIES}</b>.';
				die;
			}

			// get filter options from regular expression
			$filter_options = strtoupper($match[2]);

			// loop over input values
			foreach($temp as $key => $value) {
				// check if value is in list (return default value if not in list)
				if (strpos($filter_options, 'STRIP') !== false) $temp[$key] = strip_tags($temp[$key]);
				if (strpos($filter_options, 'TRIM') !== false) $temp[$key] = trim($temp[$key]);
				if (strpos($filter_options, 'ENTITIES') !== false) $temp[$key] = htmlentities($temp[$key]);
			}
			break;
	}

	// revert user input back to array or single value
	$input = is_array($input) ? $temp : $temp[0];
}


if (!function_exists('mod_nwi_get_section_array')) {
    /**
     * @brief  Get Array with all the details of a section by using the section_id.
     *
     * @param integer $iSectionID
     * @return array
     */
    function mod_nwi_get_section_array($iSectionID)
    {
        $aSection = array();
        if (isset($iSectionID) && $iSectionID > 0) {
            global $database;
            $sSql = 'SELECT * FROM `{TP}sections` WHERE `section_id`=%d';
            if ($rSections = $database->query(sprintf($sSql, (int)$iSectionID))) {
                $aSection = $rSections->fetchRow(MYSQLI_ASSOC);
            }
        }
        return $aSection;
    }
}


/**
 * "INSERT IGNORE" is MySQL; SQLite spells it "INSERT OR IGNORE" (and rejects
 * the MySQL form with: near "IGNORE": syntax error).
 */
if (!function_exists('mod_nwi_insert_ignore')) {
    function mod_nwi_insert_ignore(): string
    {
        return (defined('DB_TYPE') && strtolower((string) DB_TYPE) === 'sqlite')
            ? 'INSERT OR IGNORE'
            : 'INSERT IGNORE';
    }
}
