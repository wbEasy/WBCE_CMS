# MediaPicker

The one way to let someone pick a file of the media library. Editors, dialogs and
modules call it; only `MediaPickerConfig.php` knows what opens: the core's media library in a `<dialog>`,
or elFinder in a popup as long as `modules/elfinder/` exists. The dialog lies above every
other dialog on the page, so it may be opened from inside one.

## Image field

```php
I::loadPlugin('include/MediaPicker');
```

```html
<input type="text" name="og_image" value="…" data-media-picker>
```

The script adds the button, a thumbnail, a hover preview and a lightbox. Fields added
after page load: `WbceMediaPicker.scan(container)`. After setting `.value` from code:
`WbceMediaPicker.refresh(input)`.

## Your own button

```js
if (window.WbceMediaPicker && WbceMediaPicker.available()) {
    WbceMediaPicker.open({
        current: img.src,               // optional: opens the folder of this file
        onSelect(url, title) { … }      // absolute URL and file name
    });
}
```

Several files at once: `multiple: true`, then `onSelect(files)` gets a list of
`{url, title}`. They always come from the media library, also while elFinder is installed.

`open()` returns `false` when the user has no right to see media (`media_view`). Only one pick is open at a time:
a new `open()` replaces an earlier one that was closed without a choice.

## Pages without the asset queue

- Printed by PHP: `echo MediaPickerConfig::scriptTags();`
- Loaded by a script: fetch `include/MediaPicker/defaults.php`, store the answer in
  `window.WbceMediaPickerConfig`, then load `MediaPicker.js`.

Do not open `modules/elfinder/ef/elfinder_postmessage.php` or `admin/media/index.php?pick=1`
yourself. The first is gone on sites without elFinder.
