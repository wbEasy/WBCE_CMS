/**
 * include/MediaPicker/MediaPicker.js
 *
 * Image picker for any text input that holds an image URL. Progressive
 * enhancement: the input keeps its name, its value and its own validation —
 * everything here is built AROUND it, so a form that posts the field still
 * posts exactly the same field.
 *
 *     <input type="text" name="og_image" value="…" data-media-picker>
 *
 * Four things, in the order someone meets them:
 *   button      opens the media library and waits for its postMessage; left out
 *               for users without media rights — see MediaPickerConfig.php
 *   thumbnail   the current value, small, as soon as there IS one
 *   hover       a larger floating preview while the pointer is on the thumb
 *   lightbox    the full image on click, closed by Escape, backdrop or button
 *
 * Nothing is loaded until a value exists: an empty field costs one button.
 *
 * API for a button of one's own (editors, dialogs):
 *     WbceMediaPicker.available()       may the user open the media library?
 *     WbceMediaPicker.open({ current, onSelect(url, title) })
 *     WbceMediaPicker.open({ multiple: true, onSelect(files) })   files: [{url, title}, …]
 *
 * API for forms rendered after page load (fetch, a modal):
 *     WbceMediaPicker.scan(container)   enhance inputs inside container
 *     WbceMediaPicker.refresh(input)    re-read the value (after setting it
 *                                       from code — an assignment to .value
 *                                       fires no event)
 *
 * License: GPL v2, like the rest of WBCE.
 */
// A second copy on the page (asset queue + scriptTags()) must not replace the
// first one, which may already be waiting for a pick.
window.WbceMediaPicker = window.WbceMediaPicker || (function () {
    'use strict';

    const SEEN = 'data-media-picker-ready';
    let shown   = null;   // the media library that is open: {dialog, frame, onSelect}
    let pending = null;   // elFinder instead: callback of the popup that is open, if any
    let popup   = null;   // that popup's window
    let box     = null;   // the single lightbox, built once and reused
    let hover   = null;   // the single hover preview, likewise

    const cfg = () => window.WbceMediaPickerConfig || {};
    const t   = (key, fallback) => (cfg().i18n && cfg().i18n[key]) || fallback;

    const reducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /**
     * A stored value may be relative — the <img> needs something absolute.
     *
     * Deliberately the SAME rule as MetaManagerOutput::absolute() in PHP: a
     * value starting with '/' hangs off the ORIGIN (it was copied from an
     * address bar and already carries the installation's folder), one without
     * hangs off the base. Keep the two in step — the whole point of the
     * thumbnail is that it shows what the emitter will actually write, so a
     * '/media/…' value on a subdirectory install SHOULD come up broken here:
     * it would be a dead og:image, and this is where someone can still see it.
     *
     * The one addition is data: URIs, which PHP never meets in a stored value.
     */
    function absolute(value, input) {
        const v = (value || '').trim();
        if (v === '') return '';
        if (/^(https?:)?\/\//i.test(v) || v.charAt(0) === '/' || /^data:/i.test(v)) return v;
        const base = input.getAttribute('data-media-picker-base') || cfg().base || '';
        return base.replace(/\/+$/, '') + '/' + v.replace(/^\/+/, '');
    }

    // ── The library ─────────────────────────────────────────────────────────

    window.addEventListener('message', function (event) {
        if (event.origin !== window.location.origin) return;
        const data = event.data;
        if (!data || typeof data.wbceMediaPick !== 'boolean') return;
        if (shown && event.source === shown.frame.contentWindow) {
            const cb = shown.onSelect;
            shown.dialog.close();
            if (data.wbceMediaPick) cb(data);
            return;
        }
        // Only our own popup: a module that opens the file manager by itself must
        // not trigger a pick that was cancelled here. The source can be null when
        // the popup has closed before the message arrives.
        if (!data.wbceMediaPick || !pending || (event.source && event.source !== popup)) return;
        const cb = pending;
        pending = null;
        cb(data);
    });

    function available() {
        return !!cfg().bridge;
    }

    /**
     * Let the user pick a file. One pick at a time: a new call replaces an
     * earlier one that was closed without a choice.
     *
     * @param {Object}   options
     * @param {Function} options.onSelect  called with (url, title); url is absolute.
     *                                     With "multiple": with a list of {url, title}
     * @param {boolean}  [options.multiple] several files at once: always from the media
     *                                     library, also while elFinder is installed
     * @param {string}   [options.current] URL of the file in use: its folder opens
     *                                     and the file is highlighted
     * @returns {boolean} false when the user has no media library
     */
    function open(options) {
        const o = options || {};
        if (!available() || typeof o.onSelect !== 'function') return false;
        // elFinder gives one file only; without the right to see the media library
        // it still does, and the list has one entry
        const own  = !cfg().popup || (o.multiple && !!cfg().library);
        let target = own && cfg().library ? cfg().library : cfg().bridge;
        if (o.current) {
            target += (target.indexOf('?') === -1 ? '?' : '&') + 'select=' + encodeURIComponent(o.current);
        }
        if (o.multiple) target += (target.indexOf('?') === -1 ? '?' : '&') + 'multiple=1';
        const picked = function (data) {
            if (o.multiple) o.onSelect(data.files || [{ url: data.url, title: data.title }]);
            else o.onSelect(data.url, data.title);
        };
        if (own) openDialog(target, picked); else openPopup(target, picked);
        return true;
    }

    /**
     * The media library in a <dialog>. A modal dialog lies above everything on
     * the page, also above the dialogs of the editors that open the picker from
     * inside (TinyMCE, MicroModal), and leaves them as they are.
     */
    function openDialog(target, onSelect) {
        if (shown) shown.dialog.close();
        if (!document.getElementById('wmp-dialog-css')) {
            // here and not in media-picker.css: editors load only this script
            const style = document.createElement('style');
            style.id = 'wmp-dialog-css';
            style.textContent = DIALOG_CSS;
            document.head.appendChild(style);
        }
        const dialog = document.createElement('dialog');
        dialog.className = 'wmp-dialog';
        dialog.setAttribute('aria-label', t('title', 'Media'));
        dialog.innerHTML = '<div class="wmp-bar"><span></span><button type="button">×</button></div><iframe></iframe>';
        dialog.querySelector('span').textContent = t('title', 'Media');
        const button = dialog.querySelector('button'), frame = dialog.querySelector('iframe');
        button.title = t('close', 'Close');
        button.setAttribute('aria-label', button.title);
        button.addEventListener('click', function () { dialog.close(); });
        frame.title = t('title', 'Media');
        frame.src = target;

        // The dialog of an editor below must not take a click or key as its own.
        // Escape still closes this one: that is the browser's doing.
        ['pointerdown', 'mousedown', 'click', 'keydown', 'focusin'].forEach(function (type) {
            dialog.addEventListener(type, function (e) { e.stopPropagation(); });
        });
        dialog.addEventListener('close', function () {
            shown = null;
            // files still on their way: out of sight, but only gone when they have arrived
            (function clear() {
                let busy = false;
                try { busy = !!frame.contentWindow.wbceMediaBusy(); } catch (e) { /* another page in there */ }
                if (busy) setTimeout(clear, 500); else dialog.remove();
            }());
        });
        document.body.appendChild(dialog);
        shown = { dialog: dialog, frame: frame, onSelect: onSelect };
        dialog.showModal();
    }

    /** elFinder, as long as it is installed: in a window of its own. */
    function openPopup(target, onSelect) {
        pending = onSelect;
        const w = 900, h = 600;
        popup = window.open(
            target, 'WbceMediaPicker',
            'width=' + w + ',height=' + h
            + ',left=' + Math.max(0, Math.round((screen.width - w) / 2))
            + ',top='  + Math.max(0, Math.round((screen.height - h) / 2))
            + ',resizable=yes,scrollbars=yes'
        );
        if (popup) popup.focus();
    }

    // Everything set, nothing inherited: the page around may be a website.
    const DIALOG_CSS = `
.wmp-dialog { box-sizing: border-box; position: fixed; inset: 0; margin: auto; padding: 0; border: 0; border-radius: 6px; overflow: hidden;
    width: min(1240px, calc(100vw - 32px)); height: min(820px, calc(100vh - 32px)); max-width: none; max-height: none;
    background: #fff; color: #1e2530; box-shadow: 0 14px 50px rgba(20, 30, 45, .45); }
.wmp-dialog[open] { display: flex; flex-direction: column; }
.wmp-dialog::backdrop { background: rgba(30, 38, 50, .55); }
.wmp-dialog .wmp-bar { flex: none; display: flex; align-items: center; height: 40px; padding: 0 6px 0 16px;
    background: linear-gradient(180deg, #677D96, #556C87); color: #fff; font: 600 14px/1 system-ui, sans-serif; }
.wmp-dialog .wmp-bar span { flex: 1; }
.wmp-dialog .wmp-bar button { box-sizing: border-box; width: 30px; height: 30px; min-width: 0; min-height: 0; margin: 0; padding: 0; border: 0;
    border-radius: 4px; background: none; box-shadow: none; color: #fff; font: 18px/1 system-ui, sans-serif; cursor: pointer; }
.wmp-dialog .wmp-bar button:hover { background: rgba(255, 255, 255, .2); }
.wmp-dialog iframe { flex: 1; display: block; width: 100%; min-height: 0; border: 0; }
@media (max-width: 640px) { .wmp-dialog { width: 100vw; height: 100dvh; border-radius: 0; } }`;

    // ── Lightbox ────────────────────────────────────────────────────────────

    function lightbox(src, alt) {
        if (!box) {
            box = document.createElement('div');
            box.className = 'wmp-box';
            box.setAttribute('role', 'dialog');
            box.setAttribute('aria-modal', 'true');
            box.innerHTML =
                '<button type="button" class="wmp-box-close" aria-label=""></button>'
                + '<figure class="wmp-box-fig"><img alt=""><figcaption></figcaption></figure>';
            box.addEventListener('click', function (e) {
                // Backdrop only — a click on the image itself must not close it.
                if (e.target === box || e.target.classList.contains('wmp-box-close')) close();
            });
            document.body.appendChild(box);
        }

        const img = box.querySelector('img');
        const cap = box.querySelector('figcaption');
        const btn = box.querySelector('.wmp-box-close');

        btn.setAttribute('aria-label', t('close', 'Close'));
        btn.setAttribute('title', t('close', 'Close'));
        img.alt = alt || '';
        img.src = src;
        cap.textContent = src.replace(/^.*\//, '');

        box.classList.toggle('wmp-instant', reducedMotion());
        box.classList.add('wmp-open');
        document.addEventListener('keydown', onKey);
        btn.focus();
    }

    function onKey(e) { if (e.key === 'Escape') close(); }

    function close() {
        if (!box) return;
        box.classList.remove('wmp-open');
        document.removeEventListener('keydown', onKey);
        // Stop the download and free the memory of a large image.
        box.querySelector('img').removeAttribute('src');
        if (box.returnFocusTo && document.contains(box.returnFocusTo)) box.returnFocusTo.focus();
    }

    // ── Hover preview ───────────────────────────────────────────────────────

    function showHover(src, anchor) {
        if (!hover) {
            hover = document.createElement('div');
            hover.className = 'wmp-hover';
            hover.innerHTML = '<img alt="">';
            document.body.appendChild(hover);
        }
        hover.querySelector('img').src = src;
        hover.classList.add('wmp-open');

        // Clamped to the viewport: the thumbnail may sit at the very bottom
        // of a long settings page, where a preview below it would be cut off.
        const r = anchor.getBoundingClientRect();
        const w = 260, gap = 10;
        let left = r.left;
        if (left + w > window.innerWidth - gap) left = window.innerWidth - w - gap;
        hover.style.left = Math.max(gap, left) + 'px';

        const below = window.innerHeight - r.bottom;
        if (below > 220 || below > r.top) {
            hover.style.top = (r.bottom + gap) + 'px';
            hover.style.bottom = 'auto';
        } else {
            hover.style.bottom = (window.innerHeight - r.top + gap) + 'px';
            hover.style.top = 'auto';
        }
    }

    function hideHover() {
        if (hover) { hover.classList.remove('wmp-open'); hover.querySelector('img').removeAttribute('src'); }
    }

    // ── One field ───────────────────────────────────────────────────────────

    function attach(input) {
        if (!input || input.getAttribute(SEEN) === '1') return;
        input.setAttribute(SEEN, '1');

        const wrap = document.createElement('div');
        wrap.className = 'wmp';
        input.parentNode.insertBefore(wrap, input);

        const row = document.createElement('div');
        row.className = 'wmp-row';
        wrap.appendChild(row);
        row.appendChild(input);                      // the original input, untouched

        const thumb = document.createElement('button');
        thumb.type = 'button';
        thumb.className = 'wmp-thumb';
        thumb.hidden = true;
        thumb.innerHTML = '<img alt=""><span class="wmp-err"></span>';
        row.appendChild(thumb);

        const tools = document.createElement('span');
        tools.className = 'wmp-tools';
        row.appendChild(tools);

        let pick = null;
        if (available()) {
            pick = document.createElement('button');
            pick.type = 'button';
            pick.className = 'btn btn-sm wmp-pick';
            tools.appendChild(pick);
            pick.addEventListener('click', function () {
                open({ current: absolute(input.value, input), onSelect: function (url) {
                    input.value = url;
                    // So anything else listening on the field (a dirty-form
                    // guard, a live preview) learns about it too.
                    input.dispatchEvent(new Event('input',  { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    render();
                } });
            });
        }

        let clear = null;
        if (input.getAttribute('data-media-picker-clear') !== '0') {
            clear = document.createElement('button');
            clear.type = 'button';
            clear.className = 'btn btn-sm wmp-clear';
            clear.innerHTML = '&times;';
            clear.hidden = true;
            tools.appendChild(clear);
            clear.addEventListener('click', function () {
                input.value = '';
                input.dispatchEvent(new Event('input',  { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                render();
                input.focus();
            });
        }

        const img = thumb.querySelector('img');
        const err = thumb.querySelector('.wmp-err');

        img.addEventListener('error', function () {
            thumb.classList.add('wmp-broken');
            // A 38px square cannot hold a sentence legibly - it would read as
            // noise. The mark says "something is wrong here", the tooltip and
            // the accessible name say what.
            err.textContent = '!';
            thumb.title = t('missing', 'Image cannot be loaded');
            thumb.setAttribute('aria-label', t('missing', 'Image cannot be loaded'));
        });
        img.addEventListener('load', function () {
            thumb.classList.remove('wmp-broken');
            err.textContent = '';
            thumb.title = t('enlarge', 'Click to enlarge');
            thumb.setAttribute('aria-label', t('enlarge', 'Click to enlarge'));
        });

        thumb.addEventListener('mouseenter', function () {
            if (!thumb.classList.contains('wmp-broken')) showHover(img.src, thumb);
        });
        thumb.addEventListener('mouseleave', hideHover);
        thumb.addEventListener('focus', function () {
            if (!thumb.classList.contains('wmp-broken')) showHover(img.src, thumb);
        });
        thumb.addEventListener('blur', hideHover);
        thumb.addEventListener('click', function () {
            if (thumb.classList.contains('wmp-broken')) { input.focus(); return; }
            lightbox(img.src, input.value);
            // After lightbox(), which builds the box on first use — close()
            // reads this to put the focus back where the reader left it.
            box.returnFocusTo = thumb;
        });

        function render() {
            const url = absolute(input.value, input);
            if (url === '') {
                thumb.hidden = true;
                img.removeAttribute('src');
                hideHover();
                if (clear) clear.hidden = true;
                if (pick) { pick.textContent = t('choose', 'Choose image…'); pick.title = ''; }
                return;
            }
            if (img.getAttribute('src') !== url) img.src = url;
            thumb.hidden = false;
            if (clear) { clear.hidden = false; clear.title = t('clear', 'Remove image'); }
            if (pick)  { pick.textContent = t('change', 'Change image'); }
        }

        input.addEventListener('input', render);
        input.addEventListener('change', render);
        input._wmpRender = render;
        render();
    }

    // ── Public ──────────────────────────────────────────────────────────────

    function scan(root) {
        (root || document).querySelectorAll('input[data-media-picker]').forEach(attach);
    }

    function refresh(input) {
        if (input && typeof input._wmpRender === 'function') input._wmpRender();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { scan(); });
    } else {
        scan();
    }

    return { open: open, available: available, scan: scan, refresh: refresh, attach: attach };
})();
