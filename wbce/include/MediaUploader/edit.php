<?php
/**
 * include/MediaUploader/edit.php — edits an image of a MediaUploadArea that keeps
 * originals. POST: key, path, do, token.
 *
 *   do=open  {"ok": true, "url": "…", "width": 600, "height": 400, "crop": true}
 *            the original, and what the area makes of it. With dialog=1 also
 *            "html", the editor's dialog, and "cfg" for media-edit.js
 *   do=save  width, height, steps (JSON), see MediaEditor
 *            {"ok": true, "url": "…"}     the image, under the same name
 *   {"ok": false, "message": "…"}         refused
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

try {
    if ($text('do') === 'save') {
        session_write_close();
        $steps  = json_decode($text('steps'), true, 4);
        $answer = ['ok' => true, 'url' => $area->edit(
            $text('path'),
            [(int) $text('width'), (int) $text('height')],
            is_array($steps) ? $steps : [null]       // refused; [] would be the original again
        )];
    } else {
        $answer = ['ok' => true] + $area->source($text('path'));
        if ($text('dialog') !== '') {
            ob_start();
            $admin->getThemeFile('media_edit.twig', ['over' => true]);
            $answer += ['html' => (string) ob_get_clean(), 'cfg' => [
                'over'     => true,
                'editing'  => L_('MEDIA_LIBRARY:EDIT_X'),
                'noChange' => L_('MEDIA_LIBRARY:NO_CHANGE'),
                'noImage'  => L_('MEDIA_LIBRARY:ERR_EDIT'),
            ]];
        }
    }
} catch (DomainException $e) {
    $answer = ['ok' => false, 'message' => L_('MEDIA_LIBRARY:' . $e->getMessage())];
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($answer);
