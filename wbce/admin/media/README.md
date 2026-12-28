# Media library

The core's file manager for `media/`, since WBCE 1.7.0. It replaces elFinder, which
is no longer part of the core and is available as an add-on.

**While the add-on is installed (`modules/elfinder/` exists), elFinder is in charge** —
on the media page and in the picker. Uninstall it, and the media library takes over.
Nothing has to be migrated: both work on the same files.

| You want to …                                   | Go to                                             |
|-------------------------------------------------|---------------------------------------------------|
| let someone pick a file in your form or editor  | [The picker](#the-picker)                         |
| let someone upload in your module               | [Uploading from a module](#uploading-from-a-module) |
| keep your module's files from being tidied away | [Module folders](#module-folders)                 |
| list, rename, copy, edit media files in PHP     | [PHP classes](#php-classes)                       |
| know what the page itself does                  | [The page](#the-page)                             |

## Principles

- **The file system is the only source.** No table, no IDs, no index to rebuild. A
  file that arrives by FTP is simply there.
- **Nothing is overwritten.** A name that is taken gets a number; editing an image
  makes a copy.
- **Files in use are protected.** Before renaming, moving and deleting, the library
  looks for the file in the database, the templates and the intro page.
- **Rights are decided in one place**, `MediaLibrary`, on every request.

* * *

## The picker

One script for every field, editor and dialog: `include/MediaPicker/`. The library
opens in a `<dialog>` above everything else on the page, so it may be opened from
inside another dialog.

Do not open `admin/media/index.php?pick=1` or the elFinder page yourself. Which one is
right depends on the site, and only the picker knows.

### An image field

```php
I::loadPlugin('include/MediaPicker');
```

```html
<input type="text" name="image" value="<?= h($image) ?>" data-media-picker>
```

The script adds a button, a thumbnail with hover preview and lightbox, and a clear
button. The field keeps its name and posts as before. It holds the **absolute URL** of
the file.

| Attribute                     | Effect                                                         |
|-------------------------------|----------------------------------------------------------------|
| `data-media-picker`           | turns the input into a picker field                            |
| `data-media-picker-clear="0"` | no clear button                                                |
| `data-media-picker-base="…"`  | base for showing a relative value; default `WB_URL`            |

After a pick or a clear the input fires `input` and `change`, both bubbling.

### Your own button

```js
if (window.WbceMediaPicker?.available()) {
    WbceMediaPicker.open({
        current: img.src,
        onSelect(url, title) {
            img.src = url;
        },
    });
}
```

| Option     | Type       | Meaning                                                                     |
|------------|------------|-----------------------------------------------------------------------------|
| `onSelect` | `function` | required; called with `(url, title)`: absolute URL and file name            |
| `current`  | `string`   | optional; URL of the file in use. Its folder opens and the file is selected |
| `multiple` | `boolean`  | optional; several files at once, see below                                  |

Without `current` the folder shown last opens.

**Several files at once.** With `multiple: true`, `onSelect` gets **one list** instead of
`(url, title)`, also when only one file was picked:

```js
WbceMediaPicker.open({
    multiple: true,
    onSelect(files) {
        for (const { url, title } of files) addToGallery(url, title);
    },
});
```

- The order is the one shown in the library. Folders in the selection are left out.
- The files come from one folder, or from one search. Add to your list instead of
  replacing it, so the user can go on in another folder.
- Several files always come from the media library, also while elFinder is installed.
  Without the right `media_view` elFinder opens, and the list has one entry.
- `data-media-picker` fields hold one file; there is no such field for several.

| Method                | Meaning                                                                                   |
|-----------------------|-------------------------------------------------------------------------------------------|
| `open(options)`       | opens the picker; `false` if the user may not see media or `onSelect` is missing          |
| `available()`         | whether this user can pick at all                                                         |
| `scan(container)`     | turns `data-media-picker` inputs into fields after the page has loaded (fetch, a dialog)  |
| `attach(input)`       | the same for one input                                                                    |
| `refresh(input)`      | shows the new value after your code has set `input.value`                                 |

Good to know:

- Closing without a choice calls nothing. There is no cancel callback.
- One pick at a time: a new `open()` replaces the one before.
- **Every file type can be picked.** There is no option to limit it. If you need an
  image, check the ending in `onSelect`, and check it again on the server.
- Whoever has the right can upload, crop and create folders in the picker too. A file
  uploaded there is selected at once, with `multiple` every uploaded file.

### Is picking possible? (PHP)

`I::loadPlugin()` returns the address of the picker, `''` if this user has none. The
same without loading anything:

```php
require_once WB_PATH . '/include/MediaPicker/MediaPickerConfig.php';
$canPick = MediaPickerConfig::available();
```

Without the right `media_view`, fields show their thumbnail but no button.

### Pages without the asset queue

- Printed by PHP: `echo MediaPickerConfig::scriptTags();`
- Loaded by a script: fetch `include/MediaPicker/defaults.php`, store the answer in
  `window.WbceMediaPickerConfig`, then load `MediaPicker.js`. The address answers only
  users who may edit pages or the intro page.

Neither brings the stylesheet. `open()` does not need it; `data-media-picker` fields do
(`media-picker.css`).

* * *

## Uploading from a module

| Way                                       | Fits when                                                             |
|-------------------------------------------|-----------------------------------------------------------------------|
| [The upload area](#the-upload-area)       | images that belong to your module: gallery, cover, team photo         |
| [The picker](#the-picker)                 | the file belongs to the user's media. Nothing to write                |
| [`addFile()`](#your-own-form-the-users-folder) | your own form puts files into a folder the user may use          |
| [`moduleFolder()`](#module-folders)       | you write the files of your module yourself, or they are no images    |

### The upload area

A ready-made field for one image or several, by button or drag and drop. The images are
turned upright, shrunk and converted on the server and land in your module's own folder.
The form posts their paths. Endpoint, rights, progress and messages come with it.

Put the settings in one place, since both files need them:

```php
// modules/my_module/upload_area.php
defined('WB_PATH') or die('No direct access');

return new MediaUploadArea([
    'module'     => 'my_module',
    'section_id' => $section_id,
    'folder'     => "my_module/$section_id",
    'max_files'  => 10,
    'max_width'  => 1920,
    'max_height' => 1080,
    'format'     => 'webp',
]);
```

```php
// modify.php, inside the form ($saved: list of paths)
$area = require __DIR__ . '/upload_area.php';
echo $area->render('images', $saved, 'Gallery');
```

```php
// save.php, after the checks for rights and FTAN
$area  = require __DIR__ . '/upload_area.php';
$paths = $area->paths($_POST['images'] ?? []);

$database->query('UPDATE `{TP}mod_my_module` SET `images` = ? WHERE `section_id` = ?', [json_encode($paths), $section_id]);
if (!$database->hasError()) {
    $area->removeUnused($paths);
}
```

```php
// view.php
foreach ($saved as $path) {
    echo '<img src="' . h(MediaLibrary::url($path)) . '" alt="">';
}
```

| Option                    | Default                       | Meaning                                                                                 |
|---------------------------|-------------------------------|-----------------------------------------------------------------------------------------|
| `module`                  | required                      | directory of your module                                                                |
| `folder`                  | required                      | target folder below `media/`. Created and marked as yours ([Module folders](#module-folders)) |
| `section_id`              | `0`                           | **required for page modules**: decides who may upload                                   |
| `max_files`               | `1`                           | largest number of images. With `1` a new image replaces the old one                     |
| `max_width`, `max_height` | `0` = any                     | larger images are shrunk in proportion, smaller ones never enlarged                     |
| `crop`                    | `false`                       | fill `max_width` × `max_height` and cut off the rest, left and right alike and at the bottom. Needs both |
| `max_size`                | `0` = any                     | largest file that may be sent, in bytes                                                 |
| `captions`                | `false`                       | a text for each image, at most 255 characters                                           |
| `rename`                  | `false`                       | the names of the files can be changed in the field                                      |
| `preview`                 | `false`                       | the image is shown larger at the mouse pointer                                          |
| `original`                | `0` = no                      | keep the original too, so that the image can be edited. Its longest side in pixels at most; `true` = 2560. See below |
| `format`                  | `''` = keep                   | `webp`, `avif`, `png` or `jpg`. As JPG, transparent parts become white                  |
| `quality`                 | `0` = 88, AVIF 75             | 1–100 for JPG, WebP and AVIF                                                            |
| `types`                   | `jpg, png, gif, webp, avif`   | what may be uploaded, as a list or a text; `bmp` and `svg` are possible too              |
| `full_access`             | `''` = nobody                 | `superadmin` or `admin` may change the folder in the media library. Counts when the folder is first marked |

A wrong option throws an `InvalidArgumentException`, so mistakes show at once.

| Method                           | Meaning                                                                                    |
|----------------------------------|--------------------------------------------------------------------------------------------|
| `render($name, $paths, $label)`  | HTML of the field; brings its CSS and JS                                                   |
| `paths($posted)`                 | the posted paths, checked: existing images of this folder, no more than `max_files`        |
| `items($_POST, $name)`           | instead of `paths()` with `captions` or `rename`, see below                                |
| `removeUnused($paths)`           | deletes the other images in the folder that are older than a day; returns how many         |
| `mayUpload($admin)`              | whether this user may upload here                                                          |
| `MediaUploadArea::version($path)` | `?t=…` for an edited image, else `''`; belongs behind its address, see below              |

**Descriptions and file names.** With `captions` or `rename`, `items()` takes the place of
`paths()`. It renames the files and returns a list of `['path' => …, 'text' => …, 'from' => …]`:

```php
$images = $area->items($_POST, 'images');        // save.php; "from" is the path before
echo $area->render('images', $images);           // modify.php takes the same list
```

- **Save what `items()` returns.** The files have their new names by then.
- The ending stays, the name is cleaned as in an upload, and a name that is taken gets a number.
- The other places that use the image are not searched. If your module keeps thumbnails
  or the path in a second table, change those too: `from` tells which.
- The field needs a plain name, without `[ ]`.

**Editing images.** With `original`, images have a pencil. It opens the image editor of
the media library: turn, mirror, crop, resize, effects.

- `star.webp` gets the original `star__original.webp` beside it: upright, in the same format, not
  larger than `original` says (never smaller than `max_width` and `max_height`).
- Every edit starts from the original. The result is made to fit like an upload and takes the place
  of `star.webp` **at once**, not only when the form is saved. Name and path stay.
- Saving without a change brings the original back, made to fit.
- An image without an original (older ones) becomes its own original with the first edit.
- `items()`, `removeUnused()` and renaming in the media library take the original along. If your
  module deletes, moves or copies images itself, `MediaLibrary::originalPath($path)` tells where it is.
- `paths()` does not take originals, and uploads lose the ending `__original`.
- The address stays the same, so browsers may show the old image for a while. In `view.php`:
  `MediaLibrary::url($path) . MediaUploadArea::version($path)`. Thumbnails your module has made
  itself have to be made anew when the image is newer.
- Originals are in the public media directory. Who guesses the name can open them, with all that
  was cropped away.
- No editing for SVG and animated images, nor for AVIF before PHP 8.2.

Good to know:

- With `max_files` 1 the field is a single row: name, thumbnail, icons to edit (with
  `original`) and to remove the image. To change it, remove it or drop a new one on the row. With more it shows tiles, across the whole width of its container.
- A click on an image opens it in the [litebox](../../include/litebox/README.md), which the
  field loads itself.
- Several images are sorted by dragging, or with the arrow keys on the grip. The paths
  arrive in that order; nothing to switch on.
- A gallery sends up to three form fields per image. PHP cuts off a form after
  `max_input_vars` (1000) fields. If you allow hundreds of images, put a hidden field
  behind the area and change nothing if it is missing.
- **Always send the posted value through `paths()`.** It comes from the browser.
- The field posts `images[]`, with `max_files` 1 a plain `image` (`''` = none). `paths()`
  takes both and always returns a list. If all images were removed, `images` is missing.
- Paths are relative to the media directory (`my_module/42/photo.webp`). `paths()` only
  knows the area's own folder: images saved elsewhere before are dropped.
- **Who may upload:** with `section_id`, whoever may edit that page and use the module; no
  media right is needed. Without it, the right `media_upload`. Others see the images only.
- The options stay on the server. The browser gets a key, so folder, size and format cannot
  be changed there.
- **The original is not kept**, unless you set `original`. An image that fits already is saved as it came, with its
  EXIF data. Animated images are never changed; for SVG see
  [MediaSvg](#mediasvg).
- If something cannot be converted, the image is saved as it came, and the user is told.
- Images are uploaded before the form is saved. `removeUnused()` clears away what was
  removed or never saved. **Use it only if the folder belongs to this one area**:
  everything else in it counts as unused. Without it, such images stay; users cannot delete
  them, because the folder is marked (administrators can, with `full_access`).
- After each change the field fires a bubbling `change`. A form is not sent while images
  are on their way.
- An area that comes into the page later is found by itself with htmx, else call
  `WbceMediaUploader.scan(container)`. Its script and CSS have to be on the page then.

`action.php` is the page's own endpoint. It may change without notice; modules use the
classes behind it.

### Your own form, the user's folder

`addFile()` checks the user's rights and home folder, cleans the name, refuses blocked
types and never overwrites. The form needs `enctype="multipart/form-data"` and
`$admin->getFTAN()`. In `save.php`:

```php
require '../../config.php';
$admin_header = false;
require WB_PATH . '/modules/admin.php';          // rights for the page

if (!$admin->checkFTAN()) {
    $admin->print_header();
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], ADMIN_URL . '/pages/modify.php?page_id=' . $page_id);
}
if (!$section_id || (int) $section['page_id'] !== $page_id || $section['module'] !== 'my_module') {
    $admin->print_header();
    $admin->print_error($MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'], ADMIN_URL . '/pages/index.php');
}

$file = $_FILES['photo'] ?? null;
if (is_string($file['tmp_name'] ?? null) && $file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
    try {
        $path = MediaLibrary::forUser($admin)->addFile('photos', $file['name'], $file['tmp_name']);
        $url  = MediaLibrary::url($path);        // photos/my-photo.jpg → https://…/media/photos/my-photo.jpg
    } catch (DomainException $e) {
        Lang::loadLanguage(ADMIN_PATH . '/media');
        $error = L_('MEDIA_LIBRARY:' . $e->getMessage());
    }
}
```

Use the returned path, not the name you sent: it may have been changed. The folder has to
exist; `createFolder()` makes one.

### Large files in pieces

`MediaUpload` puts a file together from pieces, so the server's upload limits do not
matter and an interrupted upload can go on. Your endpoint checks rights and FTAN, then
hands over each request:

```php
$upload = new MediaUpload(MediaLibrary::forUser($admin), session_id());
$answer = $upload->receive($id, $folder, $name, $offset, $total, $_FILES['chunk'] ?? []);
```

| Value     | Meaning                                                                            |
|-----------|------------------------------------------------------------------------------------|
| `$id`     | chosen by the browser, one per file: 8–64 characters from `A–Z a–z 0–9 _ -`        |
| `$offset` | where this piece starts, in bytes                                                  |
| `$total`  | size of the whole file                                                             |
| `$answer` | `['path' => null, 'offset' => 4194304]`: send on from there; `path` is set when done |

`MediaUpload::chunkSize()` tells the browser how large a piece may be. Always go on from
the `offset` in the answer. Pieces of abandoned uploads are deleted after a day. Errors
are `DomainException`s, as with `addFile()`.

* * *

## Module folders

A module that builds its paths from IDs (`my_module/42/7/photo.jpg`) is invisible to the
usage search. It gets its folder from the library, which marks it with a `.dirinfo`
file:

```php
$dir = MediaLibrary::moduleFolder("my_module/$sectionId", 'my_module');
if ($dir !== null) {
    move_uploaded_file($file['tmp_name'], $dir . '/' . MediaLibrary::cleanName($file['name']));
}
```

- Users can look at the files but not change them, not even the SuperAdmin. The module
  itself is free to do as it likes.
- To let administrators change them: `moduleFolder(…, fullAccess: 'admin')`, or
  `'superadmin'` for user 1 only. The mark then says `full_access = "admin"`.
- `cleanName()` throws a `DomainException` for blocked types.
- `move_uploaded_file()` overwrites. Pick a free name yourself.
- `addFile()` with `forUser()` does **not** work here: the mark takes the user's rights
  away, except from those with full access. With `forModule()` it does, and it finds a free name and cleans it:

```php
$path = MediaLibrary::forModule("my_module/$sectionId", 'my_module')?->addFile("my_module/$sectionId", $file['name'], $file['tmp_name']);
```

  `forModule()` does not ask for any rights: check them first. It knows only this folder.
  It takes `fullAccess` too.

All about marks, upgrades and when *not* to mark:
[docs/reference/MediaLibrary.md](../../docs/reference/MediaLibrary.md).

* * *

## PHP classes

In `framework/Media/`, loaded automatically. **Paths are relative to the media
directory**, with `/` and without a leading slash; `''` is the media directory itself.

### MediaLibrary

```php
$lib = MediaLibrary::forUser($admin);            // rights and home folder of the user
$new = $lib->browse('photos/team', ['sort' => 'new'])['files'] ?? [];
```

| Method                                 | Returns                                                                     |
|----------------------------------------|-----------------------------------------------------------------------------|
| `browse($path, $filter)`               | `folders`, `files`, `size`; `null` if this user has no such folder          |
| `tree($types)`                         | the folder tree from the user's top folder down                             |
| `types()`                              | all extensions there are, with count and kind                               |
| `summary($path, $types)`               | number, size and last change, subfolders included                           |
| `file($path)`, `folder($path)`         | one entry or canonical path; `null` if there is none for this user          |
| `absolute($path)`                      | path on the server, `null` likewise                                         |
| `dimensions($entry)`                   | `[width, height]` as the browser shows the image                            |
| `may($right, $path)`                   | whether the user may do this in the folder                                  |
| `mayChange($right, $path)`             | the same for the file or folder itself: `rename`, `delete`                  |
| `home()`                               | the user's top folder, `''` = all of `media/`; `null` = no access           |
| `moduleOf($path)`                      | the module a folder belongs to: `owner`, `label`, `allow`, `folder`, and `full` (this user may do everything there); or `null` |
| `contents($path)`                      | paths of the file or folder and of everything in it                         |
| `checkUpload($folder, $name)`          | nothing; throws if `addFile()` would refuse this name or folder             |
| `createFolder($parent, $name)`         | path of the new folder                                                      |
| `addFile($folder, $name, $source)`     | path of the file; `$source` is moved                                        |
| `rename($path, $name)`                 | new path; a file keeps its ending                                           |
| `move($path, $folder)`, `copy(…)`      | new path                                                                    |
| `delete($path)`                        | nothing; a folder goes with everything in it, **for good**. With a way back: [MediaTrash](#mediatrash) |
| `createFreeFolder($parent, $name)`     | path of the new folder; a taken name gets a number                          |
| `createFolders($parent, $paths)`       | a whole tree: path as given => path in the library                         |

Static: `url($path)`, `pathOf($url)` (its opposite), `cleanName($name)`,
`moduleFolder()`, `claimFolder()`, `forModule()` ([Module folders](#module-folders)),
`elfinderInstalled()`.

`browse()` filters, all optional:

| Key             | Meaning                                                                         |
|-----------------|---------------------------------------------------------------------------------|
| `q`             | part of the file name                                                           |
| `from`, `until` | modification time as a timestamp; `from` included, `until` not                  |
| `types`         | list of extensions; `''` stands for files without one                           |
| `show`          | paths that are listed whatever their type                                       |
| `sort`          | `name`, `za`, `new`, `old`, `big`, `small`, `type`                              |

`q`, `from` and `until` search all subfolders. A file is an array with `path`, `name`,
`stem`, `ext`, `kind`, `size` and `mtime`.

Rights are `view`, `upload`, `rename`, `delete` and `create`. Moving needs `rename`, plus
`upload` (a file) or `create` (a folder) at the destination.

**Errors:** everything that writes throws a `DomainException`. Its message is a key of
`MEDIA_LIBRARY` in [languages.php](languages.php), such as `ERR_RIGHTS` or `ERR_TYPE`.

**`rename()`, `move()` and `delete()` do not look for uses.** Ask `MediaUsage` first.

### MediaUsage

```php
$places = (new MediaUsage($database))->find(['photos/team.jpg']);
$inUse  = in_array(MediaUsage::USED, array_column($places['photos/team.jpg'] ?? [], 'level'), true);
```

`USED` protects a file. `MAYBE` (only part of the path fits) and `OLD` (in a version
history) are hints. Nothing found means "no use found", not "unused". For a folder, search
for everything in it: `find($lib->contents($path))`.

### MediaEditor

```php
$copy = (new MediaEditor($lib))->saveCopy('photos/team.jpg', [4000, 3000], [
    ['turn', 90],                    // clockwise: 90, 180, 270
    ['flip', 'x'],                   // x = left and right, y = top and bottom
    ['crop', 0, 500, 3000, 2250],    // left, top, width, height
    ['size', 800],                   // new width, the height follows; ['size', 800, 450] distorts
    ['contrast', 25],                // an effect, see below
]);                                  // photos/team-800x600.jpg

(new MediaEditor($lib))->saveCopy('photos/logo.png', [400, 200], [], 'webp');  // photos/logo.webp
```

The second argument is the current size from `dimensions()`. Each step counts in the
pixels the steps before it have left. Not for SVG and animated images.
The copy has no EXIF data.

`size` can enlarge, which only blurs: up to twice the longest side of the image and 24 million
pixels, if the memory of the server allows it. Uploads are only ever made smaller. In the editor the
lock, open at first, keeps the proportions, and the arrow above the fields takes the new size back. The arrows in the fields
can be clicked or pulled, as in VES.

| Effect                                  | Values                                                             |
| --------------------------------------- | ------------------------------------------------------------------ |
| `['brighten', 20]`, `['darken', 20]`    | 1 to 100 percent                                                   |
| `['contrast', 25]`                      | -100 to 100; more than 0 is stronger (SimpleImage counts the other way round) |
| `['blur', 6]`                           | passes, 1 to 20                                                    |
| `['sharpen', 50]`                       | 1 to 90 percent                                                    |
| `['sketch']`, `['sepia']`, `['desaturate']` | none                                                           |

They are those of `claviska/SimpleImage`. Images larger than 1200 px are blurred at that size
and enlarged again, otherwise the blur would hardly be seen and take very long. The editor
shows the effects live; `media-edit.js` does the same sums in the browser.

Zoom in the editor: slider, Ctrl and mouse wheel, Ctrl and + or − (Ctrl and 0: whole image) or two
fingers. It only changes the view, never the saved copy.

The optional fourth argument converts: `webp`, `avif`, `png` or `jpg`, with or without steps.
`MediaEditor::fit($file, $name, $width, $height, $format, $quality)` makes a received file
ready before it is saved; the upload area uses it.

`canEdit($entry)` tells whether an image can be edited here; `$entry` comes from
`$lib->file()`. `MediaEditor::formats()` lists what this server can write. As JPG, transparent parts become
white.

`saveOver($path, $size, $steps, $width, $height, $quality, $crop)` edits an image that has to keep
its name: it does the steps with the original (`source($entry)`, `team__original.jpg`) and puts the
result, made to fit, in the place of `team.jpg`. The upload area uses it.

### MediaArchive

```php
$zip  = new MediaArchive($lib, session_id());
$done = $zip->unpack('photos/holiday.zip');          // see below
$path = $zip->create(['photos/team'], 'photos');     // photos/team.zip
```

| Method                      | Meaning                                                                        |
|-----------------------------|--------------------------------------------------------------------------------|
| `unpack($path)`             | `path` of the new folder next to the ZIP (`null` = nothing allowed in it), `files` with `from` and `to`, `skipped` with `name` and `why` |
| `create($items, $folder)`   | packs files and folders and saves the ZIP in this folder                       |
| `offer($items)`             | packs for a download, outside `media/`; returns a key                          |
| `collect($key)`             | the file on the server for this key and session, `null` if there is none       |
| `MediaArchive::available()` | whether this server can handle ZIP files                                       |

What an archive may bring in is decided as for uploads, see [ZIP archives](#zip-archives).
**Never call `extractTo()` on a file from outside**: it checks neither types nor rights.

### MediaTrash

```php
$trash = new MediaTrash($lib, session_id());
$key   = $trash->put('photos/team.jpg');         // instead of $lib->delete()
$path  = $trash->restore($key);
```

`items()` lists what this user may restore, `remove($key)` deletes for good. Ask
`MediaTrash::enabled()` first: if it is off, use `delete()`.

### MediaSvg

`MediaLibrary` passes every new SVG through this class, whether uploaded, unpacked or
fetched. Only elements that draw stay: script, `foreignObject`, event attributes, links
with `javascript:` and addresses of other servers in images and CSS are removed. A missing
`xmlns` or `viewBox` is added. What cannot be read as an SVG is refused (`ERR_NO_IMAGE`);
in a ZIP it is left out. Files that are in the media folder already are not touched.

If a module stores uploads without `MediaLibrary`, it has to do this itself:

```php
try {
    MediaSvg::prepare($_FILES['logo']['tmp_name']);     // the file is replaced
} catch (DomainException $e) {
    // ERR_NO_IMAGE, ERR_TOO_LARGE or ERR_WRITE
}
```

`MediaSvg::size($file)` returns width and height, or null.

### MediaFetch

```php
if (MediaFetch::available()) {
    $path = (new MediaFetch($lib))->fetch('https://example.com/team.jpg', 'photos');
}
```

Use it whenever an address comes from a user, instead of your own `curl` or
`file_get_contents()`: see [the checks](#files-from-an-internet-address).

### MediaThumbs

```php
$file = $lib->file('photos/team.jpg');
$src  = $file === null ? '' : (new MediaThumbs($lib))->url($file);
```

The address of a preview of up to 520 px, for the backend: `''` for anything but images.
It is made on the first request, as AVIF, else WebP; where neither works, the image itself
is shown. Previews live in `temp/media_thumbs/`, which can be emptied at any time.

Not for the website: a preview that does not exist yet needs a logged-in user.

* * *

## The page

### What users can do

Look at files as tiles or as a list, search by name, filter by period and by file type,
sort, upload by button or drag and drop, create folders, find uses, rename, move, copy and
delete, turn, mirror, crop, resize and convert images (WebP, AVIF, PNG, JPG), unpack and
create ZIP archives, download folders as ZIP, upload whole folders, let the server fetch
files from an internet address, look at videos, sound and PDF in the lightbox, restore
deleted files and undo steps. The keyboard button lists all shortcuts.

Office files are not shown: a viewer of Google or Microsoft would have to fetch them, so
the file would leave the site.

### Rights

The five rights of a group (`media_view`, `media_upload`, `media_rename`, `media_delete`,
`media_create`), the user's home folder as a hard border, and module folders. Only the
SuperAdmin may change a file that is in use, after a warning.

Module folders are closed to everybody, unless the module lets administrators in
([Module folders](#module-folders)). A notice in the folder says what applies. "Find uses"
is not offered there, since only the module knows which files it needs. Everywhere else
the result says what the search cannot find: paths a module or script puts together.

Blocked file types come from the setting `rename_files_on_upload`. Files a web server may
run (`php`, `phtml`, `cgi`, `htaccess`, …) are refused whatever it says.

### Settings

The button beside "Shortcuts", for users with the right `settings_advanced`; not in the
picker. They apply to all users and are one JSON object in `{TP}settings`, `media_cfg`:

| Name            | Default             | Meaning                                                                    |
|-----------------|---------------------|----------------------------------------------------------------------------|
| `trash`         | `true`              | `false`: files are deleted at once, **and nothing can be undone**          |
| `trash_days`    | `30`                | days until something is deleted for good; `0` = until the trash is emptied |
| `ask_replace`   | `true`              | `false`: an upload replaces a file with the same name without asking       |
| `fetch_url`     | both groups: `true` | who may fetch files from internet addresses                                |
| `zip_create`    | both groups: `true` | who may create ZIP archives, to keep or to download                        |
| `zip_unpack`    | both groups: `true` | who may unpack ZIP files; without it they are only stored                  |
| `crop_sizes_on` | `false`             | offer fixed sizes when an image is cropped                                 |
| `crop_sizes`    | three examples      | the sizes: a list of `{"w": 1200, "h": 750, "name": "", "on": true}`       |

The groups are `{"admins": true, "others": true}`: `Admin::isAdmin()`, and everybody else who
may use the media library. The other rights, like uploading into a folder, are needed as well.

```php
MediaConfig::get('trash');                                 // what is missing in media_cfg has its default
MediaConfig::allows('zip_create', $library->isAdmin());
MediaConfig::cropSizes();                                  // those to offer; [] while switched off
MediaConfig::save(['trash_days' => 14]);                   // the others stay; check the rights yourself
```

`fetch_url` and the two for ZIP concern the media library only: modules may use `MediaFetch`
and `MediaArchive` in any case.

**Fixed crop sizes** appear as a list beside "Crop" in the image editor, not in the editor of
upload fields, which have a size of their own. The frame has the proportions of the size; the
result has exactly its pixels (a `crop` and a `size` step). Sizes that would need more than
twice the pixels the image has are greyed out.

### Trash and undo

Deleted files go to `var/media_trash/`, one folder per item with a random name, and are
deleted for good after 30 days. Whoever may delete in a folder sees what was deleted there
and can restore it. A missing folder is created again, a taken name gets a number.

Both can be changed in the [settings](#settings). After switching the trash off, what is in it
stays on the disk, and nothing clears it away until the trash is on again.

Undo is a button in the notice, Ctrl+Z or the menu on the empty area; up to 20 steps, until
the page is left:

- **Delete, move, rename** are taken back without a question. Nothing is lost by it.
- **Replace** (upload, edited image) is taken back without a question: the old file gets its place
  again, the new one goes into the trash.
- **Copy, new folder, edited copy, ZIP, unpack, upload** are taken back after a question,
  because something disappears: what the step has made goes into the trash.
- Rights and uses are checked again. There is no redo.

### Hidden folders

The SuperAdmin (user 1) hides a folder with "Folder settings" and leaves a note why. The
SuperAdmin still sees it, paler and with a crossed-out eye; the note is shown in the folder and in
the panel. Nobody else finds it, other administrators neither. For the file behind this see
[MediaLibrary](../../docs/reference/MediaLibrary.md#hidden-folders).

- A folder that contains a hidden one cannot be deleted, renamed or moved by those who do not see it.
  Administrators are told that there is a hidden folder in it.
- A copy stays hidden. A ZIP file made from it is an ordinary file that everybody sees.
- Nobody can hide their own top folder, and a user whose home folder is inside a hidden one keeps it.

### Replacing a file

If an upload has the name of a file in the folder, a dialog asks: replace, keep both (the new one
gets a number) or skip, for one file or for all. The setting `ask_replace` turns the question off.
In the image editor "Save" replaces the image and "Save as copy" does not; another format is always
a new file.

- The path stays, so pages that use the file show the new one, and nobody has to look for uses.
  Browsers of visitors may show the old one for a while.
- The old file goes into the trash. While that is off it is lost; the dialogs say so.
- It takes the rights to upload **and** to delete there. Without them the new file gets a number.
- Images with an original beside them (`star__original.webp`) are not replaced.
- Whole folders, copies, ZIP, files from the internet and the upload fields of modules never replace anything.

```php
$key  = $trash->replace('photos/team.jpg', $file);  // moves $file there; '' while the trash is off
$path = $trash->revert($key);                       // the old one again
```

### Whole folders

Dropped, or chosen with the arrow beside "Upload" (not on iPhones). The rights to upload and
to create folders are needed. A name that is taken gets a number. Every file is checked like
any upload; hidden files are left out and listed. At most 5,000 folders, 20 nested.

### Files from an internet address

The server fetches them, so an address may only lead to the public internet:

- only `http` and `https` on their usual ports, no name or password in the address
- every address the host name leads to has to be public; the connection goes to the one that
  was checked. The same again for each of up to 5 redirects
- at most 256 MB and 5 minutes, and the same blocked types as for uploads
- web pages are refused. The ending follows the content (`download.php?id=7` → `.pdf`)

It needs the PHP extension `curl` and does not go through a proxy.

### ZIP archives

**Unpack** puts the content into a new folder next to the archive and never overwrites. It
needs the rights to upload and to create folders there.

- Every file is checked as if it was uploaded alone, with the same blocked types (setting
  `rename_files_on_upload`). Those, hidden files and links are left out. Afterwards a list
  shows what was unpacked, what was not and why.
- The whole archive is refused if a path leads out of its folder, if it has a password, or
  if it holds too much: over 10,000 files, 2 GB, 20 nested folders, or more than 100 MB
  that are over 100 times the size of the archive (a "ZIP bomb").
- No more than the announced size is read, and the checksum has to fit. If anything fails, nothing is left behind.
- Archives inside the archive stay packed. Empty folders are dropped.

**Create ZIP** saves the selection in the folder shown, where it has an address like every
other file. **Download as ZIP** does not: it is packed in `var/`, handed out once to the
same session and deleted. Several selected files are downloaded as one ZIP. Archives hold
only what the user sees in the library, under the same limits.

The PHP extension `zip` is used where it exists. Without it `framework/WbceZipper.php` does
the work; it only needs `zlib`. If that is missing too, the actions do not show up.

### Home folders

A user's home folder is stored in `users.home_folder` (Users → edit). Nothing is written
into the folder. Everyone who sees more than that folder finds it marked: green, with an
outlined icon. In the folder and below it a notice says whose it is. Names are shown to
administrators and to users with the right `users_view`; others only read that it belongs
to a user. `UserManager::homeFolderOwners()` returns the list.

### Files

| File                                | Purpose                                                              |
|-------------------------------------|----------------------------------------------------------------------|
| `index.php`                         | the page; with `?pick=1` the bare page inside the picker             |
| `browse.php`                        | the parts of the page htmx fetches; reads only                       |
| `action.php`                        | everything that changes something: POST with FTAN, answers with JSON |
| `thumb.php`                         | makes a preview on its first request                                 |
| `zip.php`                           | hands out a ZIP packed for download, once                            |
| `MediaView.php`                     | values for the templates                                             |
| `media.js`, `media-edit.js`         | selection, keyboard, uploads, dialogs; the image editor              |
| `media-edit.css`                    | styles of the image editor, and of all dialogs and buttons; also used by the upload area |
| `media.css`                         | the other styles; every class starts with `mt-`                      |
| `media-icons.css`                   | the icons, `<i class="mi mi-upload"></i>`: Tabler Icons (MIT); file types: Font Awesome |
| `languages.php`                     | texts in English and German, group `MEDIA_LIBRARY`                   |
| `framework/Media/`                  | the classes that do the work                                         |
| `include/MediaPicker/`              | the picker for fields and editors                                    |
| `include/MediaUploader/`            | script, styles, texts and endpoints of the upload area               |
| `templates/theme_fallbacks/templates/media*.twig` | the markup                                             |

### What is kept where

| Where                 | What                                                                     |
|-----------------------|--------------------------------------------------------------------------|
| `wbce_media`          | cookie, one year: view, order, folders and details shown or not, sizes   |
| `wbce_media_types`    | cookie, one year: file types to show                                     |
| `wbce_media_dir`      | cookie, until the browser is closed: folder shown last, for the picker   |
| `MEDIA_UPLOAD_AREAS`  | session: the settings of the upload areas on the user's pages            |
| `temp/media_thumbs/`  | previews                                                                 |
| `var/media_uploads/`  | pieces of uploads that are not complete yet                              |
| `var/media_trash/`    | deleted files, and for a day what was moved and renamed, for undoing it   |
| `var/media_archives/` | ZIP archives in the making and for download, at most an hour             |

### Tests

`tests/Framework/Media*Test.php`, and `HomeFolderTest.php` for home folders; in the
repository only:

```bash
php phpunit.phar --filter "^(Media|HomeFolder)" tests/Framework
```
