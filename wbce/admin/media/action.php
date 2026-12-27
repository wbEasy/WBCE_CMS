<?php
/**
 * WBCE CMS — everything the media library changes. POST, answers with JSON:
 *
 *   do=upload  dir, name, id, offset, total, chunk (file), replace  one piece of a file; replace=1: in the
 *                                                          place of one with the same name, see MediaUpload
 *   do=taken   dir, names (JSON list)                      which of these names an upload would replace;
 *                                                          only looks: {name: {path, size, time}}
 *   do=mkdir   dir, name                                   a new folder
 *   do=folders dir, paths (JSON list)                      a tree of new folders, for folders that are
 *                                                          uploaded; answers with folders: {path: new path}
 *   do=url     dir, url                                    let the server fetch a file, see MediaFetch
 *   do=rename  items[] (one), name
 *   do=move    items[], dir
 *   do=copy    items[], dir
 *   do=delete  items[]                                     into the trash, if it is on
 *   do=back    undo                                        undo a rename or move
 *   do=restore keys[]                                      put items of the trash back
 *   do=purge   keys[]                                      delete them for good
 *   do=edit    items[] (one), width, height, steps (JSON), format, replace  a changed copy, or with
 *                                                          replace=1 in its place, see MediaEditor
 *   do=folder  items[] (one)                             its settings, see MediaLibrary::setupOf()
 *   do=setup   items[] (one), hidden, note, allow (JSON), label  change them; administrators only
 *   do=revert  keys[]                                      undo replacing: give the old files their place back
 *   do=usage   items[]                                     only looks, changes nothing
 *   do=unzip   items[] (one)                               into a new folder next to it; answers with
 *                                                          path, files, skipped, see MediaArchive::unpack()
 *   do=zip     items[], dir                                pack and save there
 *   do=fetch   items[]                                     pack for a download: key and name for zip.php
 *   do=config  config (JSON object)                        change settings, see MediaConfig; only with the
 *                                                          right "settings_advanced"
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
 * While the trash is on (MediaTrash::enabled()), rename and move answer with
 * "undo" for do=back, delete with "trash", the keys for do=restore. What has
 * replaced a file answers with "trash" too, for do=revert: upload with one key,
 * edit with a list.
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
$trash  = new MediaTrash($library, $owner);
$list   = static fn (string $key): array => array_values(array_unique(array_filter((array) ($_POST[$key] ?? []), 'is_string')));
$items  = $list('items');
$before = [];                                // path now => path before, of what was moved or renamed
if ($text('do') === 'back') {
    $before = MediaTrash::enabled() ? $trash->moves($text('undo')) : [];
    $items  = array_map('strval', array_keys($before));
}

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

    $modules = array_unique(array_map(static fn (string $item): string => $library->moduleOf($item)['label'] ?? '', $items));

    ob_start();
    $admin->getThemeFile('media_usage.twig', MediaView::usage(
        $places,
        count(array_merge([], ...array_values($all))),
        count($modules) === 1 ? reset($modules) : ''
    ));
    return [
        'used'  => count($free) < count($items),
        'free'  => array_values($free),
        'force' => $admin->isSuperAdmin(),
        'html'  => (string) ob_get_clean(),
    ];
};

/** What went wrong, for the user. @param array<string, list<string>> $errors key of MEDIA_LIBRARY => names */
$report = static fn (array $errors, int $items): string => implode("\n", array_map(
    static fn (string $key, array $names): string => ($items > 1 ? implode(', ', $names) . ': ' : '') . L_('MEDIA_LIBRARY:' . $key),
    array_keys($errors),
    $errors
));

/** Do $change with every item unless one is in use. */
$change = static function (callable $change) use ($admin, $library, $thumbs, $items, $usage, $text, $report): array {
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
            $old     = $text('do') === 'copy' ? [] : $library->contents($item);
            $paths[] = $change($item);
            array_map($thumbs->remove(...), $old);
        } catch (DomainException $e) {
            $errors[$e->getMessage()][] = basename($item);
        }
    }
    return ['ok' => (bool) $paths, 'paths' => $paths, 'message' => $report($errors, count($items))];
};

/** The same, and note where the items were. */
$undoable = static function (callable $move) use ($change, $trash): array {
    $moves  = [];
    $answer = $change(static function (string $item) use ($move, &$moves): string {
        $new = $move($item);
        if ($new !== $item) {
            $moves[$new] = $item;
        }
        return $new;
    });
    return $answer + ($moves && MediaTrash::enabled() ? ['undo' => $trash->note($moves)] : []);
};

/** Do something with items of the trash; $do returns a path. */
$fromTrash = static function (callable $do) use ($list, $report): array {
    $paths = $errors = [];
    foreach ($list('keys') as $key) {
        try {
            $paths[] = $do($key);
        } catch (DomainException $e) {
            $errors[$e->getMessage()][] = '';
        }
    }
    return ['ok' => (bool) $paths, 'paths' => $paths, 'message' => $report($errors, 1)];
};

/** Go on only if a setting (MediaConfig) allows it to this user. */
$needs = static fn (string $setting): bool => MediaConfig::allows($setting, $library->isAdmin()) ?: throw new DomainException('ERR_OFF');

try {
    $answer = match ($text('do')) {
        'upload' => (static function () use ($library, $owner, $trash, $thumbs, $text): array {
            $answer = (new MediaUpload($library, $owner))->receive(
                $text('id'),
                $text('dir'),
                $text('name'),
                (int) $text('offset'),
                (int) $text('total'),
                $_FILES['chunk'] ?? [],
                null,
                $text('replace') === '1' ? $trash : null
            );
            if ($answer['replaced'] ?? false) {
                $thumbs->remove($answer['path']);
            }
            return $answer;
        })(),
        'taken'  => (static function () use ($library, $text): array {
            $taken = [];
            foreach (array_filter((array) json_decode($text('names'), true), 'is_string') as $name) {
                try {
                    $old = $library->namesake($text('dir'), $name);
                } catch (DomainException) {          // the upload will say why
                    continue;
                }
                if ($old !== null && $library->mayReplace($old['path'])) {
                    $taken[$name] = ['path' => $old['path'], 'size' => $old['size'], 'time' => $old['mtime']];
                }
            }
            return ['taken' => (object) $taken];
        })(),
        'mkdir'  => ['path' => $library->createFolder($text('dir'), $text('name'))],
        'folders' => ['folders' => (object) $library->createFolders(
            $text('dir'),
            array_filter((array) json_decode($text('paths'), true), 'is_string')
        )],
        'url'    => $needs('fetch_url') ? ['path' => (new MediaFetch($library))->fetch($text('url'), $text('dir'))] : [],
        'rename' => $undoable(static fn (string $item): string => $library->rename($item, $text('name'))),
        'move'   => $undoable(static fn (string $item): string => $library->move($item, $text('dir'))),
        'copy'   => $change(static fn (string $item): string => $library->copy($item, $text('dir'))),
        'delete' => (static function () use ($change, $library, $trash): array {
            $keys   = [];
            $answer = $change(static function (string $item) use ($library, $trash, &$keys): string {
                if (MediaTrash::enabled()) {
                    $keys[] = $trash->put($item);
                } else {
                    $library->delete($item);
                }
                return $item;
            });
            return $answer + ($keys ? ['trash' => $keys] : []);
        })(),
        'back'   => (static function () use ($change, $library, $trash, $before, $text): array {
            $answer = $change(static fn (string $item): string => $library->moveBack($item, $before[$item]));
            if ($answer['ok']) {
                $trash->forget($text('undo'));
            }
            return $answer;
        })(),
        'restore' => $fromTrash($trash->restore(...)),
        'purge'  => $fromTrash(static function (string $key) use ($trash): string {
            $trash->remove($key);
            return $key;
        }),
        'revert' => $fromTrash(static function (string $key) use ($trash, $thumbs): string {
            $path = $trash->revert($key);
            $thumbs->remove($path);
            return $path;
        }),
        'edit'   => (static function () use ($library, $trash, $thumbs, $items, $text): array {
            $editor = new MediaEditor($library);
            $path   = $items[0] ?? '';
            $size   = [(int) $text('width'), (int) $text('height')];
            $steps  = (array) json_decode($text('steps'), true);
            if ($text('replace') !== '1') {
                return ['paths' => [$editor->saveCopy($path, $size, $steps, $text('format') ?: null)]];
            }
            $key = $editor->replace($path, $size, $steps, $trash);
            $thumbs->remove($path);
            return ['paths' => [$path], 'trash' => array_filter([$key])];
        })(),
        'folder' => $library->setupOf($items[0] ?? '') ?? throw new DomainException('ERR_RIGHTS'),
        'setup'  => (static function () use ($library, $items, $text): array {
            $path  = $items[0] ?? '';
            $allow = json_decode($text('allow'), true);
            $library->setUp($path, $text('hidden') === '1', $text('note'), is_array($allow) ? array_filter($allow, 'is_string') : null, isset($_POST['label']) ? $text('label') : null);
            return ['paths' => [$path]];
        })(),
        'usage'  => $usage(),
        'unzip'  => $needs('zip_unpack') ? $archive->unpack($items[0] ?? '') : [],
        'zip'    => $needs('zip_create') ? ['paths' => [$archive->create($items, $text('dir'))]] : [],
        'fetch'  => !$needs('zip_create') ? [] : ['key' => $archive->offer($items), 'name' => $archive->nameFor($items, $text('dir'))],
        'config' => match (true) {
            !$admin->get_permission('settings_advanced')                      => throw new DomainException('ERR_CONFIG_RIGHT'),
            !MediaConfig::save((array) json_decode($text('config'), true))    => throw new DomainException('ERR_CONFIG'),
            default                                                           => [],
        },
        default  => throw new DomainException('ERR_UPLOAD'),
    };
    $answer += ['ok' => true];
} catch (DomainException $e) {
    $answer = ['ok' => false, 'message' => L_('MEDIA_LIBRARY:' . $e->getMessage())];
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($answer, JSON_INVALID_UTF8_SUBSTITUTE);
