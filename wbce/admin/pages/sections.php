<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

// Include config file
require '../../config.php';

// Make sure people are allowed to access this page
if (MANAGE_SECTIONS != 'enabled') {
    header('Location: ' . ADMIN_URL . '/pages/index.php');
    exit(0);
}

$debug = false; // to show position and section_id
if (!defined('DEBUG')) {
    define('DEBUG', $debug);
}
// Include the WB functions file
require_once WB_PATH . '/framework/functions.php';
// Create new admin object
require_once WB_PATH . '/framework/class.admin.php';
$admin = new admin('Pages', 'pages_modify', false);

$action = 'show';
$admin_header = true;
// Get page id
$requestMethod = '_' . strtoupper($_SERVER['REQUEST_METHOD']);
$page_id = intval((isset(${$requestMethod}['page_id'])) ? ${$requestMethod}['page_id'] : 0);
$action = ($page_id ? 'show' : $action);
$backlink = ADMIN_URL . '/pages/sections.php?page_id=' . $page_id;

// Admin right on the page before anything else: 'add' and 'delete' below
// change this page, and used to run before the check further down.
$aPagePerms = $database->fetchRow(
    'SELECT `admin_groups`, `admin_users` FROM `{TP}pages` WHERE `page_id` = ?',
    [$page_id]
);
if ($aPagePerms === null) {
    $admin->print_header();
    $admin->print_error($MESSAGE['PAGES_NOT_FOUND'], ADMIN_URL . '/pages/index.php');
}
if (!$admin->isPageAdmin((string) $aPagePerms['admin_groups'], (string) $aPagePerms['admin_users'])) {
    $admin->print_header();
    $admin->print_error($MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'], ADMIN_URL . '/pages/index.php');
}

// Get section id if there is one — the delete link carries a one-time key
// issued for this section ('section' purpose, see VAR_SECTION_IDKEY below);
// any other key of the session is refused, and the section must sit on
// this page.
$section_id = null;
if (isset(${$requestMethod}['section_id'])) {
    $section_id = (int) $admin->checkIDKEY('section_id', 0, $_SERVER['REQUEST_METHOD'], false, 'section');
    $iSectionPage = $section_id
        ? (int) $database->fetchValue('SELECT `page_id` FROM `{TP}sections` WHERE `section_id` = ?', [$section_id])
        : 0;
    if ($section_id === 0 || $iSectionPage !== $page_id) {
        $admin->print_header();
        $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $backlink);
    }
}
$action = ($section_id ? 'delete' : $action);
// Get module if there is one
$module = ((isset(${$requestMethod}['module'])) ? ${$requestMethod}['module'] : '');
$action = (!empty($module) ? 'add' : $action);

#debug_dump($section_id);
switch ($action) {
    case 'delete':
        $action = 'show';
        $sModDir = $database->fetchValue('SELECT `module` FROM `{TP}sections` WHERE `section_id` = ?', [$section_id]);
        if ($sModDir && ($section_id > 0)) {
            // Include the modules delete file if it exists
            $sDeleteFile = WB_PATH . '/modules/' . $sModDir . '/delete.php';
            if (file_exists($sDeleteFile)) {
                require $sDeleteFile;
            }
            // no "LIMIT 1": MySQL-only, and the primary key hits one row anyway
            $database->query('DELETE FROM `{TP}sections` WHERE `section_id` = ?', [$section_id]);
            if ($database->hasError()) {
                if ($admin_header) {
                    $admin->print_header();
                }
                $admin->print_error($database->getError(), $backlink);
            } else {
                require_once WB_PATH . '/framework/class.order.php';
                $order = new order('{TP}sections', 'position', 'section_id', 'page_id');
                $order->clean($page_id);
                $format = $TEXT['SECTION'] . ' %d  %s %s ' . strtolower($TEXT['DELETED']);
                $message = sprintf($format, $section_id, '', strtolower($TEXT['SUCCESS']));
                if ($admin_header) {
                    $admin->print_header();
                }
                $admin_header = false;
                unset($_POST);
                $admin->print_success($message, $backlink);
            }
        } else {
            if ($admin_header) {
                $admin->print_header();
            }
            $admin->print_error($module . ' ' . strtolower($TEXT['NOT_FOUND']), $backlink);
        }
        break;

    case 'add':
        if (!$admin->checkFTAN()) {
            $admin->print_header();
            $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $backlink);
        }
        $action = 'show';
        $module = preg_replace('/\W/', '', $module); // fix secunia 2010-91-4
        // Same rule as the module list of the add form below: an installed
        // page module the user is not denied
        $bModuleAllowed = $module !== ''
            && $database->fetchValue(
                "SELECT COUNT(*) FROM `{TP}addons` WHERE `type` = 'module' AND `directory` = ? AND `function` LIKE '%page%'",
                [$module]
            ) > 0
            && $admin->get_permission($module, 'module');
        if (!$bModuleAllowed) {
            $admin->print_header();
            $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $backlink);
        }
        require_once WB_PATH . '/framework/class.order.php';
        // Get new order
        $order = new order('{TP}sections', 'position', 'section_id', 'page_id');
        $position = $order->get_new($page_id);
        // Insert module into DB
        $aInsert = array(
            'page_id' => (int)$page_id,
            'module' => $module,
            'position' => (int)$position,
            'block' => 1,
        );
        if ($database->insertRow('{TP}sections', $aInsert)) {
            // Get the section id
            $section_id = $database->getLastInsertId();
            // Include the selected modules add file if it exists
            $sAddFile = WB_PATH . '/modules/' . $module . '/add.php';
            if (file_exists($sAddFile)) {
                require $sAddFile;
            }
            $alerts = new Alerts();
            $alerts->sessionToast($TEXT['SUCCESS'], 'success');
            header('Location: ' . ADMIN_URL . '/pages/sections.php?page_id=' . $page_id);
            exit;
        } elseif ($database->hasError()) {
            if ($admin_header) {
                $admin->print_header();
            }
            $admin->print_error($database->getError());
        }
        break;

    default:
        break;
}

switch ($action) {
    default:
        if ($admin_header) {
            $admin->print_header();
        }
        // page right: checked at the top, before any action

        // Get page details
        $rPageDetails = $database->query('SELECT * FROM `{TP}pages` WHERE `page_id` = ?', [$page_id]);

        if ($database->hasError()) {
            // $admin->print_header();
            $admin->print_error($database->getError());
        }
        if ($rPageDetails->numRows() == 0) {
            // $admin->print_header();
            $admin->print_error($MESSAGE['PAGES_NOT_FOUND']);
        }
        $aPage = $rPageDetails->fetchRow(MYSQLI_ASSOC);

        // Set module permissions
        $module_permissions = $_SESSION['MODULE_PERMISSIONS'];

        // Unset block var
        unset($block);
        // Include template info file (if it exists)
        if ($aPage['template'] != '') {
            $template_location = WB_PATH . '/templates/' . $aPage['template'] . '/info.php';
        } else {
            $template_location = WB_PATH . '/templates/' . DEFAULT_TEMPLATE . '/info.php';
        }
        if (file_exists($template_location)) {
            require $template_location;
        }
        // Check if $menu is set
        if (!isset($block[1]) || $block[1] == '') {
            // Make our own menu list
            $block[1] = $TEXT['MAIN'];
        }

        // Include Flatpickr setup
        $fp_use_time = true; // enable timepicker
        if (file_exists($f = INCLUDE_PATH . '/date_time_picker/wbce_setup.php')) {
            require_once $f;
        }

        // Get display name of person who last modified the page
        $user = $admin->get_user_details($aPage['modified_by']);

        // Convert the unix ts for modified_when to human a readable form
        if ($aPage['modified_when'] != 0) {
            $modified_ts = DateTimeFormat::time($aPage['modified_when']) . ', ' . DateTimeFormat::date($aPage['modified_when']);
        } else {
            $modified_ts = 'Unknown';
        }

        $rSections = $database->query(
            'SELECT * FROM `{TP}sections` WHERE `page_id` = ? ORDER BY `position` ASC',
            [$page_id]
        );
        $iSectionsCount = $rSections->numRows();

        // with jsadmin's section drag & drop there are no move arrows
        $bDragDrop = false;
        $_jsadminPhp = WB_PATH . '/modules/jsadmin/jsadmin.php';
        if (file_exists($_jsadminPhp)) {
            require_once $_jsadminPhp;
            $bDragDrop = (bool) get_setting('mod_jsadmin_ajax_order_sections', '1');
        }

        // titles and names are stored as HTML entities, the template escapes
        $plain = static fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // ISO wall time in the user's zone, shown via flatpickr's altInput
        $isoTime = static function (int $ts): string {
            return $ts === 0 ? '' : DateTimeFormat::toUser($ts)->format('Y-m-d H:i:s');
        };
        // in the backend a section always has an anchor, even with SEC_ANCHOR empty
        $sSecAnchor = '#' . (defined('SEC_ANCHOR') && SEC_ANCHOR ? SEC_ANCHOR : 'sec_anchor_');

        $aSections = [];
        while ($section = $rSections->fetchRow(MYSQLI_ASSOC)) {
            if (is_numeric(array_search($section['module'], $module_permissions))) {
                continue;
            }
            $iSection  = (int) $section['section_id'];
            $bInstalled = $database->fetchValue('SELECT `name` FROM `{TP}addons` WHERE `directory` = ?', [$section['module']])
                && file_exists(WB_PATH . '/modules/' . $section['module']);
            $sMoveQuery = '?page_id=' . $page_id . '&section_id=' . $iSection . '&movekey=' . $admin->pagesMoveKey();

            $aSections[] = [
                'id'          => $iSection,
                'installed'   => $bInstalled,
                'module_name' => $bInstalled ? $plain((string) $admin->get_module_name($section['module'])) : $section['module'],
                'edit_url'    => ADMIN_URL . '/pages/modify.php?page_id=' . $page_id
                    . ((defined('EDIT_ONE_SECTION') && EDIT_ONE_SECTION) ? '&wysiwyg=' . $iSection : '')
                    . $sSecAnchor . $iSection,
                'block'       => (int) $section['block'],
                'name'        => $plain((string) $section['namesection']),
                'start'       => $isoTime((int) $section['publ_start']),
                'end'         => $isoTime((int) $section['publ_end']),
                'up_url'      => $section['position'] != 1 ? ADMIN_URL . '/pages/move_up.php' . $sMoveQuery : '',
                'down_url'    => $section['position'] != $iSectionsCount ? ADMIN_URL . '/pages/move_down.php' . $sMoveQuery : '',
                'delete_url'  => ADMIN_URL . '/pages/sections.php?page_id=' . $page_id
                    . '&section_id=' . $admin->getIDKEY($section['section_id'], 'section'),
            ];
        }

        // modules for the "Add Section" form; none on a menu link page
        $aModules = [];
        $iMenuLinks = (int) $database->fetchValue(
            "SELECT COUNT(*) FROM `{TP}sections` WHERE `page_id` = ? AND `module` = 'menu_link'",
            [$page_id]
        );
        if ($iMenuLinks === 0) {
            $sWhereAnd = " AND `directory` != 'menu_link' ";
            if (defined("MENU_LINK_TRANSFORMER") && MENU_LINK_TRANSFORMER == true) {
                $sWhereAnd = "";
            }
            $rResult = $database->query(
                "SELECT `directory` FROM `{TP}addons` WHERE `type` = 'module' AND `function` LIKE '%page%'"
                . $sWhereAnd . ' ORDER BY `name`'
            );
            while ($module = $rResult->fetchRow(MYSQLI_ASSOC)) {
                if (!is_numeric(array_search($module['directory'], $module_permissions))) {
                    $aModules[] = [
                        'value' => $module['directory'],
                        'name'  => $plain((string) $admin->get_module_name($module['directory'])),
                    ];
                }
            }
        }

        I::insertCssFile(get_url_from_path($admin->correct_theme_source('../css/pages_sections.css')), 'HEAD');

        $admin->getThemeFile('pages_sections.twig', [
            'PAGE_ID'        => $page_id,
            'PAGE_TITLE'     => $plain((string) $aPage['page_title']),
            'MODIFIED'       => [
                'name'     => $plain((string) ($user['display_name'] ?? '')),
                'username' => (string) ($user['username'] ?? ''),
                'when'     => $modified_ts,
            ],
            'MODIFY_URL'     => ADMIN_URL . '/pages/modify.php?page_id=' . $page_id,
            // settings.php refuses the user without pages_settings
            'SETTINGS_URL'   => $admin->get_permission('pages_settings') ? ADMIN_URL . '/pages/settings.php?page_id=' . $page_id : '',
            'SAVE_URL'       => ADMIN_URL . '/pages/sections_save.php?page_id=' . $page_id,
            'ADD_URL'        => ADMIN_URL . '/pages/sections.php?page_id=' . $page_id,
            'FTAN'           => $admin->getFTAN(),
            'SHOW_BLOCKS'    => (bool) SECTION_BLOCKS,
            'BLOCKS'         => array_map(static fn ($name): string => strip_tags((string) $name), $block),
            'DND'            => $bDragDrop,
            'SECTIONS'       => $aSections,
            'MODULES'        => $aModules,
            'DEFAULT_MODULE' => !empty($_SESSION['DEFAULT_MODULE']) ? $_SESSION['DEFAULT_MODULE'] : 'wysiwyg',
            // HEX_TAG keeps "</script>" out of the inline block
            'FP_CONFIG'      => json_encode(DateTimeFormat::pickerConfig($fp_use_time, [
                'allowInput'    => true,
                'disableMobile' => true,
            ]), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'CALENDAR_JS'    => ADMIN_URL . '/pages/page_calendar.js',
        ]);

        // include the required file for Javascript admin
        $sFile = WB_PATH . '/modules/jsadmin/jsadmin_backend_include.php';
        if (file_exists($sFile)) {
            include $sFile;
        }
        break;
}

// Print admin footer
$admin->print_footer();
