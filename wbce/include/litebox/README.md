# litebox

[Deutsch](README_DE.md)

A small lightbox without dependencies (no jQuery, no image files).
Images are fitted into the viewport and can be zoomed to their original size with a click.
Videos and sound are played, pages and YouTube videos are shown in an iframe.

## Why litebox?

litebox was developed by **Christian M. Stefan** ([wbEasy.de](https://www.wbEasy.de)): a lightweight lightbox
made to fit the needs of **WBCE CMS**, above all those of the new media library.
It can of course be used in the frontend as well.

Much of it is built so that moving on from the ageing jQuery Colorbox is easy. Links written for the
Colorbox filter of WBCE keep working, such as `class="cb"` for an image or `class="cb" rel="group1"` for
a gallery. What differs is described in [Coming from jQuery Colorbox](#coming-from-jquery-colorbox).

## Files

| File             | Purpose                                     |
| ---------------- | ------------------------------------------- |
| `litebox.js`     | readable source, loaded by WBCE             |
| `litebox.css`    | appearance                                  |
| `plugin.json`    | list of files for `I::loadPlugin()`         |

## Loading it in WBCE

In a module or template, before the page is sent:

```php
I::loadPlugin('include/litebox');
```

It may be called several times, the files are loaded once. No call to initialise it is needed.
Links that are added to the page later work as well.

**Outside of WBCE** put the two files into the `<head>`:

```html
<link rel="stylesheet" href="litebox/litebox.css">
<script src="litebox/litebox.js" defer></script>
```

## Usage

```html
<!-- Single image -->
<a class="cb" href="large.jpg" title="Caption"><img src="small.jpg" alt=""></a>

<!-- Gallery: same rel value -->
<a class="cb" rel="holiday" href="1.jpg">One</a>
<a class="cb" rel="holiday" href="2.jpg">Two</a>

<!-- Slideshow (6 seconds) -->
<a rel="cslide" href="1.jpg">One</a>
<a rel="cslide" href="2.jpg">Two</a>

<!-- YouTube and iframe -->
<a class="youtube" href="https://youtu.be/VIDEO_ID">Video</a>
<a class="iframe" href="page.html">Page</a>
```

Other triggers: `class="colorbox"`, `tp_editlink`, `itemz_editlink`, `rel="cfade"`, `rel="csingle"`.
All of them apply to `<a>` elements.

With Ctrl, Shift or the middle mouse button the link opens in a new tab or window, as usual.

### Video and sound

A link to `mp4`, `webm`, `m4v`, `mov`, `ogv`, `mp3`, `wav`, `ogg`, `m4a`, `flac` or `aac` opens a player.
It starts by itself when it was clicked, not while paging. Space: play and pause. What the browser cannot
play is said so; "Open in a new tab" remains. For a PDF use `iframe`.

### Iframes

Pages of your own domain normally work. Other sites may forbid being embedded
(`X-Frame-Options`, `Content-Security-Policy`); the frame then stays empty. That is what the
button "Open in a new tab" is for. While you work inside the iframe, keys like Esc go to the page in it.

YouTube links are embedded through `youtube-nocookie.com`, and only after the click.

If YouTube shows "Error 153", the browser did not say which website the video is embedded in. That happens
if the page was opened straight from the disk (`file://`), or if an extension or setting suppresses the referrer.

## Opening it from a script

For lists that are not made of links:

```js
litebox.open([
    { href: '1.jpg', title: 'One' },
    { href: '2.jpg', title: 'Two' },
    { href: 'page.html', title: 'Page', iframe: true }
], 1);                                  // starts with the second entry
```

| Property | Meaning                      |
| -------- | ---------------------------- |
| `href`   | address of the image or page |
| `title`  | caption                      |
| `iframe` | `true`: show it in an iframe |
| `slide`  | `true`: slideshow            |
| `type`   | `video`, `audio` or `image`; without it the ending of `href` decides |

Instead of the list you can pass a function that returns it. It is asked again on every step, so the
list may grow. The third argument tells you what is shown:

```js
litebox.open(() => list, 0, {
    show:  (item, index) => { /* is shown */ },
    close: (item, index) => { /* was shown last */ }
});
```

The media library works like this (`showOriginal()` in `admin/media/media.js`).

## Your own buttons

`buttons` puts more buttons into the bar, left of the one for a new tab:

```js
litebox.open(list, 0, {
    buttons: [{
        icon:  '<i class="fa fa-crop"></i>',                // HTML, not escaped
        title: 'Edit image',
        click: (item, index) => { litebox.close(); edit(item.href); },
        show:  (item, index) => item.href.endsWith('.jpg')      // optional: only for these
    }]
});
```

An icon in the style of the bar: `<i class="lbx-i my-icon"></i>` and in the CSS
`.my-icon { --lbx-i: url("data:image/svg+xml,…"); }`. The bar gives it its colour.

## Preview at the mouse pointer

While the mouse is over a link, its image can be shown as a tooltip that follows the pointer.
A click opens it in the litebox as usual. It is switched off by default.

```html
<a class="cb" data-preview href="large.jpg" title="Caption"><img src="small.jpg" alt=""></a>
```

```js
litebox.preview = true;       // for all links of the page; data-preview="false" excludes one
```

- Works for images only, not for videos, iframes and `litebox.open()`, and not on touch screens.
- `data-preview` also works at links that open nothing in the litebox, `<a data-preview href="large.jpg">`.
- The `title` of the link is shown below the image, instead of the browser's own tooltip.
- The preview loads the image the link points to. With many very large images better leave it off.

## Showing transparency

Transparent images normally stand on white. With `showTranspBg` there is a chequerboard behind them:

```js
litebox.showTranspBg = true;                       // for the whole page, links included
litebox.open(list, 0, { showTranspBg: true });     // for this call only, takes precedence
```

The preview at the mouse pointer follows `litebox.showTranspBg`.
Nothing changes for images without transparency. The media library has it switched on.

## Texts

German if `<html lang>` starts with `de`, else English. Set other languages before it is opened first:

```js
Object.assign(litebox.texts, {
    play: 'Start/Stop', prev: 'Précédent', next: 'Suivant',
    tab: 'Ouvrir dans un nouvel onglet', close: 'Fermer', error: 'Image introuvable', media: 'Lecture impossible',
    in: 'Agrandir', out: 'Réduire', range: 'Zoom', size: 'Ajusté ou taille réelle'
});
```

## Coming from jQuery Colorbox

The calls **in the HTML** are compatible with the Colorbox filter of WBCE: `class="cb"`, `class="colorbox"`, `iframe`, `youtube`, the edit links and the `rel` groups. Existing links do not have to be changed.

- `rel="group1"` alone opens nothing, nor did it in Colorbox. It groups links that already have a trigger
  such as `class="cb"`. Only `cslide`, `cfade` and `csingle` work without a class.
- The filter "jQuery Colorbox" of the OutputFilter Dashboard loads itself when it finds such links.
  litebox is loaded in the template with `I::loadPlugin('include/litebox')`; switch the filter off then.

The **JavaScript API** of Colorbox is not compatible:

| Colorbox                     | litebox                                                                   |
| ---------------------------- | ------------------------------------------------------------------------- |
| `$('a.foo').colorbox({...})` | write a trigger into the HTML (e.g. `class="cb"`) or use `litebox.open()` |
| `$.colorbox.close()`         | `litebox.close()`                                                         |
| Events (`cbox_*`)            | `show` and `close` of `litebox.open()`                                    |
| Options, `data-cbox-*`       | not available                                                             |
| Themes, `#cbox…` CSS         | its own `litebox.css`                                                     |
| Inline and AJAX content      | not available                                                             |

Also: galleries always loop, and only `rel="cslide"` makes a slideshow.

## Controls

- Mouse over a link, if switched on: preview at the pointer
- Click on a large image: original size; click again: fitted
- Zoom, up to 400 %: slider (not on small screens), Ctrl and mouse wheel, Ctrl and + or − (Ctrl and 0: fitted), or two fingers
- Click on the percentage: original size or fitted
- Zoomed: drag with the mouse or scroll with a finger
- Paging: arrow keys, buttons or swiping
- Arrow out of the box: original in a new tab
- Close: Esc, ×, click next to the image

## Closing it from a script

```js
litebox.close();        // on the same page
parent.litebox.close(); // from inside an iframe (same domain)
```

## Requirements

Current browsers with `<dialog>` and CSS container queries (from about Chrome 105, Firefox 110, Safari 16).

## Customising

The appearance is in `litebox.css`, e.g. the dark background in `#litebox { background: ... }`.
Transparent images are shown on white; change it in `.lbx-stage img { background: ... }`,
the chequerboard in `.lbx-stage.transp img`. The preview at the mouse pointer is `#lbx-tip`.

## Author and license

© 2026 Christian M. Stefan, [wbEasy.de](https://www.wbEasy.de). MIT License, see `litebox.js` for the text.

Icons: [Tabler Icons](https://tabler.io/icons), MIT License.