<?php
/**
 * WBCE CMS — makes the preview of an image on its first request and sends the
 * browser to it, or to the image itself if none can be made (see MediaThumbs).
 * 404 for anything else.
 *
 * @since 1.7.0
 */

require '../../config.php';

$admin   = new Admin('Media', 'media_view', false);
$library = MediaLibrary::forUser($admin);

// A folder asks for many previews at once; the session lock would line them up
session_write_close();

$entry = $library->file((string) ($_GET['f'] ?? ''));
$url   = $entry === null ? null : (new MediaThumbs($library))->make($entry);

header('Cache-Control: no-store');
if ($url === null) {
    http_response_code(404);
    exit;
}
header('Location: ' . $url, true, 302);
