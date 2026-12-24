<?php
/**
 * WBCE CMS — htmx endpoint of the media library: the parts of the page
 *
 *   part=view     files of a folder with path and notice (default)
 *   part=details  the panel for one file or folder (f)
 *   part=time     the calendar popover for a folder
 *   part=types    the popover with the file types there are
 *   part=tree     the folder tree
 *   part=trash    what is in the trash
 *
 * Reads only; changes nothing.
 *
 * @since 1.7.0
 */

require '../../config.php';
require_once __DIR__ . '/MediaView.php';

$admin = new Admin('Media', 'media_view', false);

// Opened directly (a bookmark, a new tab): show the page instead
if (!BackendAjax::isHtmx()) {
    header('Location: ' . ADMIN_URL . '/media/index.php?dir=' . rawurlencode((string) ($_GET['dir'] ?? '')));
    exit;
}

$media = MediaView::forUser($admin);
header('Cache-Control: no-store');

switch ($_GET['part'] ?? 'view') {
    case 'details':
        $admin->getThemeFile('media_details.twig', $media->details((string) ($_GET['f'] ?? '')));
        break;

    case 'time':
        $admin->getThemeFile('media_time.twig', $media->months((string) ($_GET['dir'] ?? '')));
        break;

    case 'types':
        $admin->getThemeFile('media_types.twig', $media->typeList());
        break;

    case 'trash':
        $admin->getThemeFile('media_trash.twig', $media->trash());
        break;

    case 'tree':
        $admin->getThemeFile('media_tree.twig', $media->tree());
        break;

    default:
        $data = $media->view($_GET);
        if ($data['missing']) {
            (new Alerts(useSession: false))->toast(L_('MEDIA_LIBRARY:FOLDER_GONE'), 'warning');
        }
        // later pages of a long folder: only the items, added to the list
        $admin->getThemeFile($data['page'] > 1 ? 'media_items.twig' : 'media_view.twig', $data);
}
