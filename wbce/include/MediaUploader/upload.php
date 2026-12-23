<?php
/**
 * include/MediaUploader/upload.php — takes the images of a MediaUploadArea, one
 * piece per request. POST: key, name, id, offset, total, chunk (file), token.
 *
 *   {"ok": true, "offset": 4194304, "path": null}             send on from here
 *   {"ok": true, "path": "…", "url": "…", "converted": true}  saved
 *   {"ok": false, "message": "…"}                             refused
 *
 * Folder, size and format come from the session, never from the request.
 *
 * License: GPL v2, like the rest of WBCE.
 *
 * @since 1.7.0
 */
require_once dirname(__DIR__, 2) . '/config.php';

$admin = new Admin('Start', 'start', false, false);
if (!$admin->is_authenticated()) {
    BackendAjax::deny(BackendAjax::SESSION_EXPIRED);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !$admin->checkFTAN()) {
    BackendAjax::deny(BackendAjax::TOKEN_EXPIRED);
}
$text = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
$area = MediaUploadArea::fromKey($text('key'));
if ($area === null) {
    BackendAjax::deny(BackendAjax::TOKEN_EXPIRED);
}
if (!$area->mayUpload($admin)) {
    BackendAjax::deny(BackendAjax::FORBIDDEN);
}
Lang::loadLanguage(ADMIN_PATH . '/media');
$owner = session_id();
session_write_close();                       // several images at once

try {
    $answer = ['ok' => true] + $area->receive(
        $owner,
        $text('id'),
        $text('name'),
        (int) $text('offset'),
        (int) $text('total'),
        $_FILES['chunk'] ?? []
    );
} catch (DomainException $e) {
    $answer = ['ok' => false, 'message' => L_('MEDIA_LIBRARY:' . $e->getMessage())];
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($answer);
