/**
 * media-edit.js — the dialog "Edit image" of the media library.
 *
 * Collects steps (turn, mirror, crop, shrink) and a format, and shows them on a canvas. The
 * server does them again with the original and saves a copy: MediaEditor.php,
 * where the steps are described. Sizes are always those of the real image; the
 * canvas may hold a smaller one.
 *
 *   const open = WbceMediaEditor(dialog, cfg, save);
 *   open('bilder/foto.jpg', url);
 */
window.WbceMediaEditor = (dialog, cfg, save) => {
'use strict';
if (!dialog) return null;

const PREVIEW = 1600;                         // longest side of the canvas in px
const $ = s => dialog.querySelector(s);
const canvas = $('canvas'), frame = $('.mt-crop'), stage = $('.mt-stage'), ok = $('[type=submit]');
const inW = $('#mt-edit-w'), inH = $('#mt-edit-h'), out = $('.mt-out'), say = $('.mt-say');

let file, image = null, steps = [], format = '', crop = null, ratio = 0, busy = false;

const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
/** The height that belongs to a new width, rounded like MediaEditor::follow(). */
const follow = (w, size) => Math.max(1, Math.round(w * size[1] / size[0]));

/** Size of the image after the steps. */
function measure(list = steps) {
    let size = [image.naturalWidth, image.naturalHeight];
    for (const [act, a, , w, h] of list) {
        if (act === 'turn') size = [size[1], size[0]];
        else if (act === 'crop') size = [w, h];
        else if (act === 'size') size = [a, follow(a, size)];
    }
    return size;
}
const all = () => crop ? [...steps, ['crop', crop.x, crop.y, crop.w, crop.h]] : steps;

function sheet(w, h) {
    const c = document.createElement('canvas');
    c.width = Math.max(1, Math.round(w)); c.height = Math.max(1, Math.round(h));
    return [c, c.getContext('2d')];
}
/** The image with all steps, small enough for the screen. */
function build() {
    let size = measure([]), k = Math.min(1, PREVIEW / Math.max(...size));
    let [c, g] = sheet(size[0] * k, size[1] * k);
    g.drawImage(image, 0, 0, c.width, c.height);
    for (const [act, a, y, w, h] of steps) {
        if (act === 'size') { const n = follow(a, size); k *= size[0] / a; size = [a, n]; continue; }
        const [o, p] = act === 'turn' ? sheet(c.height, c.width) : act === 'crop' ? sheet(w * k, h * k) : sheet(c.width, c.height);
        if (act === 'turn') {
            p.translate(o.width / 2, o.height / 2); p.rotate(a * Math.PI / 180);
            p.drawImage(c, -c.width / 2, -c.height / 2);
            size = [size[1], size[0]];
        } else if (act === 'flip') {
            p.translate(a === 'x' ? o.width : 0, a === 'y' ? o.height : 0); p.scale(a === 'x' ? -1 : 1, a === 'y' ? -1 : 1);
            p.drawImage(c, 0, 0);
        } else {
            p.drawImage(c, a * k, y * k, w * k, h * k, 0, 0, o.width, o.height);
            size = [w, h];
        }
        c = o;
    }
    return c;
}

function show() {
    const c = build();
    const g = canvas.getContext('2d'), alpha = format === 'jpg' && hasAlpha(c);
    canvas.width = c.width; canvas.height = c.height;
    if (alpha) { g.fillStyle = '#fff'; g.fillRect(0, 0, c.width, c.height); }     // as it will be saved
    g.drawImage(c, 0, 0);
    $('.mt-alpha').textContent = alpha ? cfg.noAlpha : '';
    fit();
    info();
}
function hasAlpha(c) {
    if (/^\.(jpe?g|bmp)$/.test(file.ext)) return false;
    const { data } = c.getContext('2d').getImageData(0, 0, c.width, c.height);
    for (let i = 3; i < data.length; i += 4) if (data[i] < 255) return true;
    return false;
}
/** As large as the stage allows; small images are not blown up. */
function fit() {
    const css = getComputedStyle(stage), [w, h] = measure();
    const k = Math.min(1, (stage.clientWidth - 2 * parseFloat(css.paddingLeft)) / w, (stage.clientHeight - 2 * parseFloat(css.paddingTop)) / h);
    canvas.style.width = w * k + 'px'; canvas.style.height = h * k + 'px';
}
function info() {
    const [w, h] = measure(), [ow, oh] = measure(all()), changed = all().length > 0;
    const own = file.ext.slice(1).replace('jpeg', 'jpg');
    frame.hidden = !crop;
    if (crop) Object.assign(frame.style, { left: crop.x / w * 100 + '%', top: crop.y / h * 100 + '%', width: crop.w / w * 100 + '%', height: crop.h / h * 100 + '%' });
    dialog.querySelectorAll('.mt-cropbar button').forEach(b => { b.disabled = !crop; });   // hidden they would shift what is below
    dialog.querySelectorAll('[data-ratio]').forEach(b => b.classList.toggle('on', !!crop && toRatio(b.dataset.ratio) === ratio));
    inW.value = ow; inH.value = oh;
    dialog.querySelectorAll('[data-format]').forEach(b => {
        const on = b.dataset.format === (format || own);
        b.classList.toggle('on', on); b.setAttribute('aria-pressed', on);
    });
    const ext = format ? '.' + format : file.ext;
    out.children[0].textContent = changed ? `${file.stem}-${ow}x${oh}${ext}` : format ? file.name + ext : cfg.noChange;
    out.children[1].textContent = `${ow} × ${oh} px`;
    $('[data-do=undo]').disabled = !changed;
    ok.disabled = busy || !(changed || format);
}
function tell(text = say.dataset.text, bad = false) {
    say.textContent = text;
    say.classList.toggle('bad', bad);
}

/* ── Steps ────────────────────────────────────────────────────────────────── */

const toRatio = text => { const [a, b] = text.split(':'); return b ? a / b : 0; };
const keepCrop = () => { steps = all(); crop = null; };

/** Turns and mirrors that cancel each other out leave no step behind. */
function add(step) {
    keepCrop();
    const last = steps.at(-1);
    if (last?.[0] === step[0] && step[0] === 'turn') {
        steps.pop();
        const sum = (last[1] + step[1]) % 360;
        if (sum) steps.push(['turn', sum]);
    } else if (last?.[0] === 'flip' && last[1] === step[1]) steps.pop();
    else steps.push(step);
}
const DO = {
    left:   () => add(['turn', 270]),
    right:  () => add(['turn', 90]),
    flip_x: () => add(['flip', 'x']),
    flip_y: () => add(['flip', 'y']),
    crop:    keepCrop,
    no_crop: () => { crop = null; },
    undo:    () => { if (crop) crop = null; else steps.pop(); },
};
/** Start with 80 % of the image, in the middle. */
function startCrop(text) {
    const [w, h] = measure();
    ratio = toRatio(text);
    let cw = w * .8, ch = h * .8;
    if (ratio) { cw = Math.min(cw, ch * ratio); ch = cw / ratio; }
    cw = Math.max(1, Math.round(cw)); ch = Math.max(1, Math.round(ch));
    crop = { x: Math.floor((w - cw) / 2), y: Math.floor((h - ch) / 2), w: cw, h: ch };
}
function shrink(input) {
    keepCrop();
    if (steps.at(-1)?.[0] === 'size') steps.pop();      // a new size replaces the last one
    const size = measure(), wish = Math.round(input.value);
    const w = wish > 0 ? clamp(Math.round(input === inW ? wish : wish * size[0] / size[1]), 1, size[0]) : size[0];
    if (w !== size[0]) steps.push(['size', w]);
    show();
}

dialog.addEventListener('click', e => {
    const b = e.target.closest('[data-do], [data-ratio], [data-format]');
    if (!b || !image || busy) return;
    if (b.dataset.format) format = b.getAttribute('aria-pressed') === 'true' || file.ext.replace('jpeg', 'jpg') === '.' + b.dataset.format ? '' : b.dataset.format;
    else if (b.dataset.do) DO[b.dataset.do](); else startCrop(b.dataset.ratio);
    tell(); show();
});
inW.addEventListener('change', () => image && shrink(inW));
inH.addEventListener('change', () => image && shrink(inH));

/* ── Crop frame: whole pixels of the image, mouse, touch or arrow keys ─────── */

/** Move by dx, dy, or change the size at a corner ("nw", "ne", "sw", "se"). */
function drag(from, corner, dx, dy) {
    const [W, H] = measure();
    if (!corner) {
        crop = { ...from, x: clamp(Math.round(from.x + dx), 0, W - from.w), y: clamp(Math.round(from.y + dy), 0, H - from.h) };
        return info();
    }
    const west = corner[1] === 'w', north = corner[0] === 'n';
    const maxW = west ? from.x + from.w : W - from.x, maxH = north ? from.y + from.h : H - from.y;
    const min = Math.min(16, W, H);
    let w = clamp(from.w + (west ? -dx : dx), Math.min(min, maxW), maxW), h = clamp(from.h + (north ? -dy : dy), Math.min(min, maxH), maxH);
    if (ratio) {
        w = Math.min(w, maxH * ratio);
        h = w / ratio;
    }
    w = Math.max(1, Math.round(w)); h = clamp(Math.round(h), 1, maxH);
    crop = { x: west ? from.x + from.w - w : from.x, y: north ? from.y + from.h - h : from.y, w, h };
    info();
}
frame.addEventListener('pointerdown', e => {
    if (e.button || busy) return;
    e.preventDefault();
    frame.focus({ focusVisible: false });
    frame.setPointerCapture(e.pointerId);
    const from = crop, corner = e.target.dataset.h, k = measure()[0] / canvas.getBoundingClientRect().width;
    const move = m => crop && drag(from, corner, (m.clientX - e.clientX) * k, (m.clientY - e.clientY) * k);
    const end = () => { frame.removeEventListener('pointermove', move); };
    frame.addEventListener('pointermove', move);
    frame.addEventListener('lostpointercapture', end, { once: true });
});
frame.addEventListener('dblclick', () => { if (!busy) { DO.crop(); show(); } });
frame.addEventListener('keydown', e => {
    const way = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1] }[e.key];
    if (!way || !crop || busy) return;
    e.preventDefault();
    const by = Math.max(1, Math.round(measure()[0] / 100));
    let [dx, dy] = way.map(v => v * by);
    if (e.shiftKey && ratio && !dx) dx = dy * ratio;      // up and down count as well
    drag(crop, e.shiftKey ? 'se' : '', dx, dy);
});

/* ── Open and save ────────────────────────────────────────────────────────── */

$('form').addEventListener('submit', async e => {
    e.preventDefault();
    if (ok.disabled) return;
    const mine = file, [width, height] = measure([]);
    busy = ok.disabled = true;
    tell();
    stage.classList.add('run');
    const answer = await save(file.path, { width, height, steps: JSON.stringify(all()), format });
    if (file !== mine) return;                // closed and another image opened
    busy = false;
    stage.classList.remove('run');
    if (!answer || answer.ok) return dialog.close();
    tell(answer.message, true);
    info();
});
// Enter in a size field sets the size; it does not save
[inW, inH].forEach(i => i.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); if (image) shrink(i); } }));

dialog.addEventListener('close', () => { file = image = crop = null; steps = []; format = ''; canvas.width = canvas.height = 0; });
addEventListener('resize', () => { if (dialog.open && image) fit(); });

return async (path, url) => {
    const name = path.split('/').pop(), dot = name.lastIndexOf('.');
    const mine = file = { path, name: name.slice(0, dot), stem: name.slice(0, dot), ext: name.slice(dot).toLowerCase() };
    image = crop = null; steps = []; format = ''; busy = false;
    $('.mt-alpha').textContent = '';
    $('#mt-edit-title').textContent = cfg.editing.replace('%s', () => name);
    frame.hidden = true; ok.disabled = true;
    canvas.width = canvas.height = 0;
    tell();
    stage.classList.add('run');
    dialog.showModal();
    const img = new Image();
    img.src = url;
    const loaded = await img.decode().then(() => true, () => false);
    if (file !== mine) return;
    stage.classList.remove('run');
    if (!loaded) return tell(cfg.noImage, true);
    image = img;
    // foto-800x600.jpg shrunk again is foto-400x300.jpg
    const old = `-${img.naturalWidth}x${img.naturalHeight}`;
    if (file.stem.endsWith(old) && file.stem !== old) file.stem = file.stem.slice(0, -old.length);
    show();
};
};
