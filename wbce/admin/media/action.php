<?php
/**
 * WBCE CMS — everything the media library changes. POST, answers with JSON:
 *
 *   do=upload  dir, name, id, offset, total, chunk (file)  one piece of a file
 *   do=mkdir   dir, name                                   a new folder
 *   do=rename  items[] (one), name
 *   do=move    items[], dir
 *   do=copy    items[], dir
 *   do=delete  items[]
 *   do=edit    items[] (one), width, height, steps (JSON), format  a changed copy, see MediaEditor
 *   do=usage   items[]                                     only looks, changes nothing
 *   do=unzip   items[] (one)                               into a new folder next to it; answers with
 *                                                          path, files, skipped, see MediaArchive::unpack()
 *   do=zip     items[], dir                                pack and save there
 *   do=fetch   items[]                                     pack for a download: key and name for zip.php
 *
 *   {"ok": true, "path": "bilder/foto.jpg"}      done
 *   {"ok": true, "offset": 4194304}              upload: send on from here
 *   {"ok": false, "message": "…"}                refused, text for the user
 *
 * rename, move and delete stop at files that are in use: {"ok": false, "used":
 * true, "html": "…", "free": […], "force": true|false}. Only the SuperAdmin may
 * go on, with force=1. For more than one item the answer has "paths", and
 * "message" if some of them failed.
 *
 * Rights for the folder (user rights, home folder, module folders) are decided
 * by MediaLibrary.
 *
 * @since 1.7.0
 */

require '../../config.php';
require_once __DIR__ . '/MediaView.php';

$admin = new Admin('Media', 'media_view', false);

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !$admin->checkFTAN()) {
    BackendAjax::deny(BackendAjax::TOKEN_EXPIRED);
}
Lang::loadLanguage(__DIR__);
$library = MediaLibrary::forUser($admin);
$owner   = session_id();
session_write_close();                       // pieces of several files at once

$text = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
$thumbs = new MediaThumbs($library);
$archive = new MediaArchive($library, $owner);
$items  = array_values(array_unique(array_filter((array) ($_POST['items'] ?? []), 'is_string')));

/** Where the items, and all that is in them, are used; as shown in the dialogs. */
$usage = static function () use ($admin, $library, $items, $database): array {
    set_time_limit(120);
    $all = [];
    foreach ($items as $item) {
        $all[$item] = $library->contents($item);
    }
    $places = (new MediaUsage($database))->find(array_merge([], ...array_values($all)), $items);
    $locked = static fn (string $path): bool => in_array(MediaUsage::USED, array_column($places[$path] ?? [], 'level'), true);
    $free   = array_filter($items, static fn (string $item): bool => !array_filter($all[$item], $locked));

    ob_start();
    $admin->getThemeFile('media_usage.twig', MediaView::usage($places, count(array_merge([], ...array_values($all)))));
    return [
        'used'  => count($free) < count($items),
        'free'  => array_values($free),
        'force' => $admin->isSuperAdmin(),
        'html'  => (string) ob_get_clean(),
    ];
};

/** Do $change with every item unless one is in use. */
$change = static function (callable $change) use ($admin, $library, $thumbs, $items, $usage, $text): array {
    if (!$items) {
        throw new DomainException('ERR_GONE');
    }
    if ($text('do') !== 'copy' && !($text('force') === '1' && $admin->isSuperAdmin())) {
        $found = $usage();
        if ($found['used']) {
            return ['ok' => false] + $found;
        }
    }
    $paths = $errors = [];
    foreach ($items as $item) {
        try {
            $before  = $text('do') === 'copy' ? [] : $library->contents($item);
            $paths[] = $change($item);
            array_map($thumbs->remove(...), $before);
        } catch (DomainException $e) {
            $errors[$e->getMessage()][] = basename($item);
        }
    }
    $message = implode("\n", array_map(
        static fn (string $key, array $names): string => (count($items) > 1 ? implode(', ', $names) . ': ' : '') . L_('MEDIA_LIBRARY:' . $key),
        array_keys($errors),
        $errors
    ));
    return ['ok' => (bool) $paths, 'paths' => $paths, 'message' => $message];
};

try {
    $answer = match ($text('do')) {
        'upload' => (new MediaUpload($library, $owner))->receive(
            $text('id'),
            $text('dir'),
            $text('name'),
            (int) $text('offset'),
            (int) $text('total'),
            $_FILES['chunk'] ?? []
        ),
        'mkdir'  => ['path' => $library->createFolder($text('dir'), $text('name'))],
        'rename' => $change(static fn (string $item): string => $library->rename($item, $text('name'))),
        'move'   => $change(static fn (string $item): string => $library->move($item, $text('dir'))),
        'copy'   => $change(static fn (string $item): string => $library->copy($item, $text('dir'))),
        'delete' => $change(static function (string $item) use ($library): string {
            $library->delete($item);
            return $item;
        }),
        'edit'   => ['paths' => [(new MediaEditor($library))->saveCopy(
            $items[0] ?? '',
            [(int) $text('width'), (int) $text('height')],
            (array) json_decode($text('steps'), true),
            $text('format') ?: null
        )]],
        'usage'  => $usage(),
        'unzip'  => $archive->unpack($items[0] ?? ''),
        'zip'    => ['paths' => [$archive->create($items, $text('dir'))]],
        'fetch'  => ['key' => $archive->offer($items), 'name' => $archive->nameFor($items, $text('dir'))],
        default  => throw new DomainException('ERR_UPLOAD'),
    };
    $answer += ['ok' => true];
} catch (DomainException $e) {
    $answer = ['ok' => false, 'message' => L_('MEDIA_LIBRARY:' . $e->getMessage())];
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($answer, JSON_INVALID_UTF8_SUBSTITUTE);
