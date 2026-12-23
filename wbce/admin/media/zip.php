<?php
/**
 * WBCE CMS — hands out a ZIP that action.php (do=fetch) has packed for this
 * session, once, and deletes it. 404 for anything else.
 *
 *   zip.php?key=<answer of do=fetch>&name=bilder.zip
 *
 * @since 1.7.0
 */

require '../../config.php';

$admin   = new Admin('Media', 'media_view', false);
$archive = new MediaArchive(MediaLibrary::forUser($admin), session_id());
session_write_close();

$file = $archive->collect(is_string($_GET['key'] ?? null) ? $_GET['key'] : '');
if ($file === null) {
    http_response_code(404);
    exit;
}
try {
    $name = MediaLibrary::cleanName((string) preg_replace('/\.zip$/i', '', is_string($_GET['name'] ?? null) ? $_GET['name'] : ''), true);
} catch (DomainException) {
    $name = 'media';
}

if (function_exists('set_time_limit')) {
    @set_time_limit(0);
}
@ini_set('zlib.output_compression', '0');
while (ob_get_level() > 0 && @ob_end_clean());     // the file must not go through memory

header('Content-Type: application/zip');
header('Content-Length: ' . filesize($file));
header('Content-Disposition: attachment; filename="' . $name . '.zip"');   // cleaned: letters, digits, - _ .
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

ignore_user_abort(true);
readfile($file);
unlink($file);
