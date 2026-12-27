/**
 * media-edit.js — the dialog "Edit image" of the media library (media_edit.twig).
 *
 * Collects steps (turn, mirror, crop, resize, effects) and a format, and shows them on a
 * canvas. The server does them again with the original and saves a copy: MediaEditor.php,
 * where the steps are described. Sizes are always those of the real image; the
 * canvas may hold a smaller one.
 *
 *   const open = WbceMediaEditor(dialog, cfg, save);
 *   open('bilder/foto.jpg', url);
 *
 * With {replace: true} as the third argument "Save" puts the result in the place of the
 * image, and data.replace is 1. Else only a copy can be saved.
 *
 * With cfg.over the result takes the place of the image instead (upload field,
 * include/MediaUploader): name and format stay, and url is that of the original. What the
 * field makes of the image comes as the third argument, {width, height, crop}; 0 = any.
 */
window.WbceMediaEditor = (dialog, cfg, save) => {
'use strict';
if (!dialog) return null;

const PREVIEW = 1600;                         // longest side of the canvas in px
const BLUR_SIDE = 1200;                       // as in MediaEditor.php
const DETAIL = 3200;                          // the same at most when zoomed in
const LARGER = 2, PIXELS = 24e6;               // enlarging: as MediaEditor::ENLARGE and PIXELS
const QUICK = 800;                            // the same while something is blurred: that takes long
const $ = s => dialog.querySelector(s);
const canvas = $('canvas'), frame = $('.mt-crop'), stage = $('.mt-stage'), ok = $('[type=submit]');
const okOver = $('[data-replace]');               // "Save" beside "Save as copy"
const inW = $('#mt-edit-w'), inH = $('#mt-edit-h'), out = $('.mt-out'), say = $('.mt-say');

const inFx = $('#mt-fx'), inN = $('#mt-fx-n'), fxs = $('.mt-fxs');
const zoomN = $('#mt-zoom'), zoomFit = $('.mt-zoom output button');
const fxList = window.WbeSelect?.init(inFx, { useSearch: false });
const inCut = $('#mt-cut');                   // fixed sizes to crop to, if there are any
const cutList = inCut && window.WbeSelect?.init(inCut, { useSearch: false });
const joined = new WeakSet();                 // "size" steps that belong to the crop before them

// crop and fx: shown, but not a step yet; at most one of them at a time.
// crop.to: {w, h, value}, the fixed size it will get
let file, image = null, steps = [], format = '', crop = null, fx = null, ratio = 0, busy = false;
let sure = false;                             // "Save" was clicked once, while the trash is off
let locked = false, shape = null, most = '';   // proportions kept; those of a distorted image; the limit that was hit
let area = {};                                // with cfg.over: {width, height, crop}
let zoom = 0, detail = PREVIEW, sharper = 0, pinch = null, shown = '';

const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
/** The height that belongs to a new width, rounded like MediaEditor::follow(). */
const follow = (w, size) => Math.max(1, Math.round(w * size[1] / size[0]));

/** Size after a turn; upside down (180) it stays. */
const turned = ([w, h], angle) => angle % 180 ? [h, w] : [w, h];

/** Size of the image after the steps. */
function measure(list = steps) {
    let size = [image.naturalWidth, image.naturalHeight];
    for (const [act, a, b, w, h] of list) {
        if (act === 'turn') size = turned(size, a);
        else if (act === 'crop') size = [w, h];
        else if (act === 'size') size = sized([act, a, b], size);
    }
    return size;
}
/** What a "size" step makes of an image of this size; without a height in proportion. */
const sized = ([, w, h], size) => [w, h ?? follow(w, size)];
const all = () => crop ? [...steps, ['crop', crop.x, crop.y, crop.w, crop.h], ...resized(crop)] : fx && fx[1] !== 0 ? [...steps, fx] : steps;

/** The step from a crop frame to its fixed size, if it needs one. */
function resized({ w, h, to }) {
    if (!to || w === to.w && h === to.h) return [];
    const step = to.h === follow(to.w, [w, h]) ? ['size', to.w] : ['size', to.w, to.h];
    joined.add(step);
    return [step];
}

function sheet(w, h) {
    const c = document.createElement('canvas');
    c.width = Math.max(1, Math.round(w)); c.height = Math.max(1, Math.round(h));
    return [c, c.getContext('2d')];
}
/** The image with all steps but the crop frame, small enough for the screen. */
function build() {
    const list = fx ? all() : steps, side = !list.some(s => s[0] === 'blur') ? detail : detail > PREVIEW ? BLUR_SIDE : QUICK;
    let size = measure([]), k = Math.min(1, side / Math.max(...size));
    let [c, g] = sheet(size[0] * k, size[1] * k);
    g.drawImage(image, 0, 0, c.width, c.height);
    for (const [act, a, y, w, h] of list) {
        if (act === 'size') {
            const to = sized([act, a, y], size);
            if (Math.abs(to[1] - a * size[1] / size[0]) > 1) {         // distorted: k is one number for both directions
                const high = c.width * to[1] / a, less = Math.min(1, Math.max(c.width, c.height) / high);
                const [o, p] = sheet(c.width * less, high * less);
                p.imageSmoothingQuality = 'high';
                p.drawImage(c, 0, 0, o.width, o.height);
                c = o; k *= less;
            }
            k *= size[0] / a; size = to;
            continue;
        }
        if (act in EFFECT) {
            if (k > 1) {                      // shrunk before: work with the pixels there will be
                const [o, p] = sheet(...size);
                p.imageSmoothingQuality = 'high';
                p.drawImage(c, 0, 0, o.width, o.height);
                c = o; k = 1;
            }
            const p = c.getContext('2d'), data = p.getImageData(0, 0, c.width, c.height);
            EFFECT[act](data, a, y, k, Math.min(1, BLUR_SIDE / Math.max(...size)));
            p.putImageData(data, 0, 0);
            continue;
        }
        const [o, p] = act === 'turn' ? sheet(...turned([c.width, c.height], a)) : act === 'crop' ? sheet(w * k, h * k) : sheet(c.width, c.height);
        if (act === 'turn') {
            p.translate(o.width / 2, o.height / 2); p.rotate(a * Math.PI / 180);
            p.drawImage(c, -c.width / 2, -c.height / 2);
            size = turned(size, a);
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

/* ── Effects: the same sums as PHP's imagefilter() ─────────────────────────── */

/** Every colour value on its own. */
function curve({ data }, f) {
    const to = Uint8ClampedArray.from({ length: 256 }, (_, v) => Math.trunc(f(v)));
    for (let i = 0; i < data.length; i += 4) { data[i] = to[data[i]]; data[i + 1] = to[data[i + 1]]; data[i + 2] = to[data[i + 2]]; }
}
function gray({ data }, r = 0, g = 0) {
    for (let i = 0; i < data.length; i += 4) {
        const v = Math.trunc(.299 * data[i] + .587 * data[i + 1] + .114 * data[i + 2]);
        data[i] = v + r; data[i + 1] = v + g; data[i + 2] = v;
    }
}
/** Mix every pixel with its neighbours: mix(old, left, right, at, above, below) → value. */
function around({ data, width: w, height: h }, times, mix) {
    for (; times > .02; times--) {
        const old = data.slice(), part = Math.min(1, times);
        for (let y = 0, i = 0; y < h; y++) {
            const up = y ? -4 * w : 0, down = y < h - 1 ? 4 * w : 0;
            for (let x = 0; x < w; x++, i += 4) {
                const left = x ? -4 : 0, right = x < w - 1 ? 4 : 0;
                for (let c = i; c < i + 3; c++) {
                    const v = Math.max(0, Math.min(255, mix(old, left, right, c, up, down)));
                    data[c] = old[c] + (v - old[c]) * part;
                }
            }
        }
    }
}
const soft = (o, l, r, c, u, d) => (o[c + u + l] + o[c + u + r] + o[c + d + l] + o[c + d + r] + 2 * (o[c + u] + o[c + d] + o[c + l] + o[c + r]) + 4 * o[c]) / 16;
const rough = (o, l, r, c, u, d) => 9 * o[c] - (o[c + u + l] + o[c + u] + o[c + u + r] + o[c + l] + o[c + r] + o[c + d + l] + o[c + d] + o[c + d + r]);
/** SimpleImage::sharpen(): the difference to the neighbours, times this. */
const sharp = n => { const by = n / (100 - n) / 8; return (o, l, r, c, u, d) => o[c] + by * (rough(o, l, r, c, u, d) - o[c]); };
/**
 * k = pixels of the canvas per pixel of the image. A pass reaches one pixel far, so on a
 * smaller canvas k² of it do the same. The server blurs large images at the scale "at".
 */
const EFFECT = {
    brighten:   (d, n) => curve(d, v => v + Math.trunc(2.55 * n + 1e-6)),
    darken:     (d, n) => curve(d, v => v - Math.trunc(2.55 * n + 1e-6)),
    contrast:   (d, n) => curve(d, v => ((v / 255 - .5) * ((100 + n) / 100) ** 2 + .5) * 255),
    desaturate: d => gray(d),
    sepia:      d => gray(d, 70, 35),
    sketch:     (d, a, b, k) => around(d, k * k, rough),
    sharpen:    (d, n, b, k) => around(d, k * k, sharp(n)),
    blur:       (d, n, b, k, at) => around(d, n * (k / at) ** 2, soft),
};

function show() {
    const c = build();
    const g = canvas.getContext('2d'), alpha = format === 'jpg' && hasAlpha(c);
    canvas.width = c.width; canvas.height = c.height;
    if (alpha) { g.fillStyle = '#fff'; g.fillRect(0, 0, c.width, c.height); }     // as it will be saved
    g.drawImage(c, 0, 0);
    warn(alpha ? cfg.noAlpha : '');
    if (shown !== (shown = String(measure()))) zoom = 0;      // turned, cropped or shrunk: show all of it
    fit();
    info();
}
const warn = text => { const p = $('.mt-alpha'); if (p) p.textContent = text; };
/** What the field makes of an image of this size, as MediaEditor::fitting() does. */
function fitted([w, h]) {
    const W = area.width || Infinity, H = area.height || Infinity;
    if (w <= W && h <= H) return [w, h];
    const k = Math.min(1, area.crop ? Math.max(W / w, H / h) : Math.min(W / w, H / h));
    return [Math.min(W, Math.max(1, Math.round(w * k))), Math.min(H, Math.max(1, Math.round(h * k)))];
}
function hasAlpha(c) {
    if (/^\.(jpe?g|bmp)$/.test(file.ext)) return false;
    const { data } = c.getContext('2d').getImageData(0, 0, c.width, c.height);
    for (let i = 3; i < data.length; i += 4) if (data[i] < 255) return true;
    return false;
}

/* ── Zoom: 1 = a pixel of the image is a pixel of the page; 0 = as large as fits ── */

const LARGEST = 4;
/** What fits into the stage; small images are not blown up. */
function fitting() {
    const css = getComputedStyle(stage), [w, h] = measure();
    // - 1: offsetWidth may be rounded up, and then there would be a scrollbar
    return Math.min(1, (stage.offsetWidth - 1 - 2 * parseFloat(css.paddingLeft)) / w, (stage.offsetHeight - 1 - 2 * parseFloat(css.paddingTop)) / h);
}
function fit() {
    const [w, h] = measure(), least = fitting(), k = zoom || least;
    canvas.style.width = Math.floor(w * k) + 'px'; canvas.style.height = Math.floor(h * k) + 'px';
    zoomN.value = Math.log(k / least) / Math.log(LARGEST / least) * 100;
    zoomFit.textContent = Math.round(k * 100) + ' %';
    stage.classList.toggle('zoomed', !!zoom);
    // a magnified image needs more pixels than the canvas has
    clearTimeout(sharper);
    const need = Math.min(DETAIL, detail * w * k * devicePixelRatio / canvas.width);
    if (need > detail * 1.05 && detail < Math.max(...measure([]))) sharper = setTimeout(() => { if (image) { detail = need; show(); } }, 150);
}
/** Zoom so that the point x, y of the window stays where it is; without one, the middle. */
function zoomTo(k, x, y) {
    if (!image) return;
    const least = fitting(), at = stage.getBoundingClientRect(), old = canvas.getBoundingClientRect();
    x ??= at.left + at.width / 2; y ??= at.top + at.height / 2;
    zoom = k <= least * 1.005 ? 0 : Math.min(k, LARGEST);
    fit();
    const now = canvas.getBoundingClientRect();
    stage.scrollLeft += now.left + (x - old.left) / old.width * now.width - x;
    stage.scrollTop += now.top + (y - old.top) / old.height * now.height - y;
}
const zoomNow = () => zoom || fitting();
const inStage = e => { const r = stage.getBoundingClientRect(); return e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom; };

zoomN.addEventListener('input', () => { if (image) { const least = fitting(); zoomTo(least * (LARGEST / least) ** (zoomN.value / 100)); } });
zoomFit.addEventListener('click', () => zoomTo(zoom ? 0 : 1));
dialog.querySelectorAll('[data-zoom]').forEach(b => b.addEventListener('click', () => zoomTo(zoomNow() * b.dataset.zoom)));
dialog.addEventListener('wheel', e => {       // also what a touchpad sends for two fingers
    if (!e.ctrlKey && !e.metaKey) return;
    e.preventDefault();
    const by = Math.exp(-clamp(e.deltaY * (e.deltaMode ? 33 : 1), -25, 25) * .01);
    if (inStage(e)) zoomTo(zoomNow() * by, e.clientX, e.clientY); else zoomTo(zoomNow() * by);
}, { passive: false });
dialog.addEventListener('keydown', e => {
    const by = { '+': 1.25, '=': 1.25, '-': .8, '0': 0 }[e.key];
    if (by === undefined || !(e.ctrlKey || e.metaKey) || e.altKey) return;
    e.preventDefault();
    zoomTo(zoomNow() * by);
});
/* two fingers */
const spread = t => Math.hypot(t[0].clientX - t[1].clientX, t[0].clientY - t[1].clientY);
stage.addEventListener('touchstart', e => {
    if (e.touches.length !== 2 || !image) return;
    e.preventDefault();
    pinch = { from: zoomNow(), wide: spread(e.touches) };
}, { passive: false });
stage.addEventListener('touchmove', e => {
    if (!pinch || e.touches.length !== 2) return;
    e.preventDefault();
    const [a, b] = e.touches;
    zoomTo(pinch.from * spread(e.touches) / pinch.wide, (a.clientX + b.clientX) / 2, (a.clientY + b.clientY) / 2);
}, { passive: false });
for (const end of ['touchend', 'touchcancel']) stage.addEventListener(end, e => { if (!e.touches.length) pinch = null; });
/* the mouse pulls the magnified image */
stage.addEventListener('pointerdown', e => {
    if (e.button || e.pointerType !== 'mouse' || !zoom || frame.contains(e.target) || e.offsetX > stage.clientWidth && e.target === stage) return;
    e.preventDefault();
    stage.setPointerCapture(e.pointerId);
    const left = stage.scrollLeft + e.clientX, top = stage.scrollTop + e.clientY;
    const move = m => { stage.scrollLeft = left - m.clientX; stage.scrollTop = top - m.clientY; };
    stage.addEventListener('pointermove', move);
    stage.addEventListener('lostpointercapture', () => stage.removeEventListener('pointermove', move), { once: true });
});

function info() {
    const [w, h] = measure(), [ow, oh] = measure(all()), changed = all().length > 0;
    const own = file.ext.slice(1).replace('jpeg', 'jpg');
    showFx();
    frame.hidden = !crop;
    if (crop) Object.assign(frame.style, { left: crop.x / w * 100 + '%', top: crop.y / h * 100 + '%', width: crop.w / w * 100 + '%', height: crop.h / h * 100 + '%' });
    dialog.querySelectorAll('.mt-cropbar button').forEach(b => { b.disabled = b.dataset.do.endsWith('fx') ? !fx : !crop; });   // hidden they would shift what is below
    dialog.querySelectorAll('[data-ratio]').forEach(b => b.classList.toggle('on', !!crop && !crop.to && toRatio(b.dataset.ratio) === ratio));
    showCuts([w, h]);
    inW.value = ow; inH.value = oh;
    showSize([ow, oh]);
    dialog.querySelectorAll('[data-format]').forEach(b => {
        const on = b.dataset.format === (format || own);
        b.classList.toggle('on', on); b.setAttribute('aria-pressed', on);
    });
    const ext = format ? '.' + format : file.ext;
    const copy = (changed ? `${file.stem}-${ow}x${oh}` : file.name) + ext, over = cfg.over || replaces();
    out.children[0].textContent = !(changed || format) ? cfg.noChange : over ? file.name + ext : copy;
    const [fw, fh] = fitted([ow, oh]);
    out.children[1].textContent = `${ow} × ${oh} px` + (fw !== ow || fh !== oh ? ` → ${fw} × ${fh} px` : '')
        + (changed && replaces() ? '\n' + cfg.copyName.replace('%s', () => copy) : '');
    $('[data-do=undo]').disabled = !(changed || fx);
    ok.disabled = busy || !(changed || format || cfg.over);      // unchanged: the original again
    if (okOver) {
        okOver.hidden = !replaces();
        okOver.disabled = busy || !changed;
        ok.classList.toggle('primary', !replaces());
    }
}
/** Whether "Save" can replace the image; another format is always another file. */
const replaces = () => !!okOver && !!area.replace && !format;
/** The fixed sizes; those that would need more than twice the pixels cannot be chosen. */
function showCuts(size) {
    if (!inCut) return;
    const value = crop?.to?.value ?? '', key = [value, size].join();
    if (inCut.dataset.key === key) return;    // info() runs while the frame is pulled
    inCut.dataset.key = key;
    for (const o of inCut.options) o.disabled = o.value !== '' && !reaches(size, cutOf(o));
    inCut.value = value;
    cutList?.rebuildOptions();
}
const cutOf = o => ({ w: +o.dataset.w, h: +o.dataset.h, value: o.value });
/** The largest frame with these proportions. */
function widest([W, H], { w, h }) {
    const k = Math.min(W / w, H / h);
    return [clamp(Math.round(w * k), 1, W), clamp(Math.round(h * k), 1, H)];
}
function reaches(size, to) {
    const [w, h] = widest(size, to);
    return to.w <= w && to.h <= h || to.w <= LARGER * w && to.h <= LARGER * h && to.w * to.h <= PIXELS;
}
/** Lock, reset, limits of the fields and the hint below them. */
function showSize([w, h]) {
    const own = measure(unsized(all())), max = locked ? largest(own, proportions()) : [longest(own, h, 0), longest(own, w, 1)];
    inW.max = max[0]; inH.max = max[1];
    const lock = $('[data-do=lock]'), hint = $('.mt-size p');
    lock.setAttribute('aria-pressed', locked);
    lock.firstElementChild.className = 'mi mi-lock' + (locked ? '' : '-open');
    $('[data-do=unsize]').hidden = !all().some(s => s[0] === 'size');
    hint.textContent = [most && hint.dataset.most.replace('%s', () => most),
        (w > own[0] || h > own[1]) && hint.dataset.larger.replace('%s', () => own.join(' × '))].filter(Boolean).join(' ');
}
/** The list and the slider as fx says. */
function showFx() {
    const name = fx?.[0] ?? '', n = fx?.[1];
    if (inFx.value !== name) { inFx.value = name; fxList?.refresh(); }
    fxs.classList.toggle('off', typeof n !== 'number');
    fxs.querySelectorAll('span').forEach(s => s.classList.toggle('on', s.dataset.fx === name));
    if (typeof n !== 'number') return;
    const { min, max } = inFx.selectedOptions[0].dataset;
    inN.min = min; inN.max = max; inN.value = n;
    fxs.querySelector('output').textContent = fx[0] === 'blur' ? n : (min < 0 && n > 0 ? '+' : '') + n + ' %';
}
function tell(text = image && replaces() ? cfg.replaceIt : say.dataset.text, bad = false) {
    sure = false;
    say.textContent = text;
    say.classList.toggle('bad', bad);
}

/* ── Steps ────────────────────────────────────────────────────────────────── */

const toRatio = text => { const [a, b] = text.split(':'); return b ? a / b : 0; };
const keep = () => { steps = all(); crop = fx = null; };

/** Turns and mirrors that cancel each other out leave no step behind. */
function add(step) {
    keep();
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
    turn:   turnRatios,
    crop:    keep,
    no_crop: () => { crop = null; },
    fx:      keep,
    no_fx:   () => { fx = null; },
    lock:    () => { locked = !locked; shape = null; },
    unsize:  () => { keep(); steps = unsized(steps); },
    undo:    () => { if (crop || fx) crop = fx = null; else if (joined.has(steps.pop())) steps.pop(); },
};
/** Start with 80 % of the image, in the middle. */
function startCrop(text) {
    if (fx) keep();
    const [w, h] = measure();
    ratio = toRatio(text);
    let cw = w * .8, ch = h * .8;
    if (ratio) { cw = Math.min(cw, ch * ratio); ch = cw / ratio; }
    cw = Math.max(1, Math.round(cw)); ch = Math.max(1, Math.round(ch));
    crop = { x: Math.floor((w - cw) / 2), y: Math.floor((h - ch) / 2), w: cw, h: ch };
}
/** A frame for a fixed size, as large as the image allows. */
function startCut(to) {
    if (fx || crop && !crop.to) keep();
    const size = measure(), [w, h] = widest(size, to);
    ratio = to.w / to.h;
    crop = { x: Math.floor((size[0] - w) / 2), y: Math.floor((size[1] - h) / 2), w, h, to };
}
/** 4:3 becomes 3:4 and back; a frame that is already there turns with it. */
function turnRatios() {
    const active = crop && !crop.to && ratio && [...dialog.querySelectorAll('[data-ratio]')].find(b => toRatio(b.dataset.ratio) === ratio);
    dialog.querySelectorAll('[data-ratio*=":"]:not(.mt-own)').forEach(b => { b.textContent = b.dataset.ratio = b.dataset.ratio.split(':').reverse().join(':'); });
    const on = $('[data-do=turn]').getAttribute('aria-pressed') !== 'true';
    $('[data-do=turn]').setAttribute('aria-pressed', on);
    $('[data-do=turn]').classList.toggle('on', on);
    if (!active) return;
    ratio = toRatio(active.dataset.ratio);
    const [w, h] = measure(), k = Math.min(1, w / crop.h, h / crop.w);
    const cw = Math.max(1, Math.round(crop.h * k)), ch = Math.max(1, Math.round(crop.w * k));
    crop = {
        x: clamp(Math.round(crop.x + (crop.w - cw) / 2), 0, w - cw),
        y: clamp(Math.round(crop.y + (crop.h - ch) / 2), 0, h - ch), w: cw, h: ch,
    };
}
/** The steps without those that change the size; what is cropped after one of them is cropped from the full image. */
function unsized(list) {
    let now = measure([]), own = now;         // with and without the new sizes
    const left = [];
    for (const step of list) {
        const [act, x, y, w, h] = step;
        if (act === 'size') { now = sized(step, now); continue; }
        if (act === 'turn') { now = turned(now, x); own = turned(own, x); }
        if (act !== 'crop') { left.push(step); continue; }
        const kx = own[0] / now[0], ky = own[1] / now[1];
        const cw = clamp(Math.round(w * kx), 1, own[0]), ch = clamp(Math.round(h * ky), 1, own[1]);
        left.push(['crop', clamp(Math.round(x * kx), 0, own[0] - cw), clamp(Math.round(y * ky), 0, own[1] - ch), cw, ch]);
        now = [w, h]; own = [cw, ch];
    }
    return left;
}
/** Width and height whose proportions the lock keeps: those of the image, or as it was distorted. */
function proportions() {
    const list = all(), key = JSON.stringify(unsized(list)), own = measure(unsized(list)), now = measure(list);
    const same = Math.abs(now[1] - now[0] * own[1] / own[0]) <= 1 || Math.abs(now[0] - now[1] * own[0] / own[1]) <= 1;
    if (same) return own;
    if (shape?.key !== key) shape = { key, size: now };       // kept: a small size in between would round it away
    return shape.size;
}
/** The largest size with these proportions. */
function largest(own, [w, h]) {
    const k = Math.max(Math.min(own[0] / w, own[1] / h), Math.min(LARGER * own[0] / w, LARGER * own[1] / h, Math.sqrt(PIXELS / (w * h))));
    return [Math.max(1, Math.floor(w * k + 1e-6)), Math.max(1, Math.floor(h * k + 1e-6))];
}
/** The largest width (i = 0) or height (1) beside the other one. */
const longest = (own, other, i) => Math.max(other > own[1 - i] ? 1 : own[i], Math.min(LARGER * own[i], Math.floor(PIXELS / other)));

function resize(input) {
    const i = input === inW ? 0 : 1, wish = Math.round(input.value);
    if (!(wish > 0)) return show();
    keep();
    const keeps = proportions(), old = measure();
    steps = unsized(steps);                   // one new size, made from all the pixels there are
    const own = measure(), max = locked ? largest(own, keeps) : i ? [old[0], longest(own, old[0], 1)] : [longest(own, old[1], 0), old[1]];
    const to = [...old];
    to[i] = Math.min(wish, max[i]);
    if (locked) to[1 - i] = clamp(Math.round(to[i] * keeps[1 - i] / keeps[i]), 1, max[1 - i]);
    if (to[0] !== own[0] || to[1] !== own[1]) steps.push(to[1] === follow(to[0], own) ? ['size', to[0]] : ['size', ...to]);
    most = wish > max[i] ? (locked ? max.join(' × ') : String(max[i])) : '';
    show();
    most = '';
}

dialog.addEventListener('click', e => {
    const b = e.target.closest('[data-do], [data-ratio], [data-format]');
    if (!b || !image || busy) return;
    if (b.dataset.format) format = b.getAttribute('aria-pressed') === 'true' || file.ext.replace('jpeg', 'jpg') === '.' + b.dataset.format ? '' : b.dataset.format;
    else if (b.dataset.do) DO[b.dataset.do](); else startCrop(b.dataset.ratio);
    tell(); show();
});
/** Another effect replaces the one that is not applied yet. */
inFx.addEventListener('change', () => {
    if (!image || busy) return showFx();
    if (crop) keep();
    const name = inFx.value, { start } = inFx.selectedOptions[0].dataset;
    fx = !name ? null : start ? [name, +start] : [name];
    tell(); show();
});
inCut?.addEventListener('change', () => {
    if (!image || busy) return;
    if (inCut.value) startCut(cutOf(inCut.selectedOptions[0])); else if (crop?.to) crop = null;
    tell(); show();
});
let due = 0;
inN.addEventListener('input', () => {
    if (!fx || busy) return;
    fx = [fx[0], +inN.value];
    showFx();
    cancelAnimationFrame(due);
    due = requestAnimationFrame(() => { if (image) show(); });
});
inW.addEventListener('change', () => image && !busy && resize(inW));
inH.addEventListener('change', () => image && !busy && resize(inH));

/* The arrows in the fields: a click is one step, pulling up or down changes the number (as in VES). */
dialog.querySelectorAll('.mt-scrub').forEach(arrows => arrows.addEventListener('pointerdown', e => {
    if (e.button || !image || busy) return;
    e.preventDefault();
    arrows.setPointerCapture(e.pointerId);
    const input = arrows.previousElementSibling, mine = image, box = arrows.getBoundingClientRect();
    const up = e.clientY < box.top + box.height / 2;
    let value = Math.round(input.value) || 1, y = e.clientY, pulled = false, frame = 0;
    const set = () => { if (image === mine && !busy) { input.value = Math.max(1, Math.round(value)); resize(input); } };
    const move = m => {
        if (!pulled && Math.abs(m.clientY - y) <= 6) return;       // a click is never quite still
        pulled = true;
        arrows.parentNode.classList.add('pull');
        value = clamp(value + (y - m.clientY) * (m.shiftKey ? 10 : 1), 1, +input.max || Infinity);
        y = m.clientY;
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(set);
    };
    const end = u => {
        ['pointermove', 'pointerup', 'pointercancel'].forEach(n => arrows.removeEventListener(n, n === 'pointermove' ? move : end));
        arrows.parentNode.classList.remove('pull');
        cancelAnimationFrame(frame);
        if (!pulled && u.type === 'pointerup') value += (up ? 1 : -1) * (u.shiftKey ? 10 : 1);
        if (pulled || u.type === 'pointerup') set();
    };
    arrows.addEventListener('pointermove', move);
    arrows.addEventListener('pointerup', end);
    arrows.addEventListener('pointercancel', end);
}));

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
    // a fixed size may be at most twice as large as the frame
    const { to } = from, min = Math.min(16, W, H), minW = to ? Math.max(min, Math.min(from.w, Math.ceil(to.w / LARGER))) : min;
    let w = clamp(from.w + (west ? -dx : dx), Math.min(minW, maxW), maxW), h = clamp(from.h + (north ? -dy : dy), Math.min(min, maxH), maxH);
    if (ratio) {
        w = Math.min(w, maxH * ratio);
        h = w / ratio;
    }
    w = Math.max(1, Math.round(w)); h = clamp(Math.round(h), 1, maxH);
    crop = { x: west ? from.x + from.w - w : from.x, y: north ? from.y + from.h - h : from.y, w, h, to };
    info();
}
frame.addEventListener('pointerdown', e => {
    if (e.button || busy) return;
    e.preventDefault();
    frame.focus({ focusVisible: false });
    frame.setPointerCapture(e.pointerId);
    const from = crop, corner = e.target.dataset.h, k = measure()[0] / canvas.getBoundingClientRect().width;
    const move = m => crop && !pinch && drag(from, corner, (m.clientX - e.clientX) * k, (m.clientY - e.clientY) * k);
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
    const over = !!okOver && e.submitter === okOver;
    if ((over ? okOver : ok).disabled) return;
    if (over && cfg.replaceAsk && !sure) {
        tell(cfg.replaceAsk, true);
        sure = true;
        return;
    }
    const mine = file, [width, height] = measure([]);
    busy = ok.disabled = true;
    if (okOver) okOver.disabled = true;
    tell();
    stage.classList.add('run');
    const answer = await save(file.path, { width, height, steps: JSON.stringify(all()), format, ...(over && { replace: 1 }) });
    if (file !== mine) return;                // closed and another image opened
    busy = false;
    stage.classList.remove('run');
    if (!answer || answer.ok) return dialog.close();
    tell(answer.message, true);
    info();
});
// Enter in a size field sets the size; it does not save
[inW, inH].forEach(i => i.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); if (image && !busy) resize(i); } }));

dialog.addEventListener('close', () => { file = image = crop = fx = null; steps = []; format = ''; canvas.width = canvas.height = 0; });
addEventListener('resize', () => { if (dialog.open && image) fit(); });

return async (path, url, wanted = {}) => {
    const name = path.split('/').pop(), dot = name.lastIndexOf('.');
    const mine = file = { path, name: name.slice(0, dot), stem: name.slice(0, dot), ext: name.slice(dot).toLowerCase() };
    image = crop = fx = null; steps = []; format = ''; busy = false; zoom = 0; detail = PREVIEW; shown = '';
    locked = false; shape = null; most = '';
    warn('');
    area = wanted;
    const own = $('.mt-own');                 // the shape the field cuts to
    if (own) {
        own.hidden = !area.crop;
        own.dataset.ratio = area.crop ? `${area.width}:${area.height}` : '';
        own.textContent = `${area.width} × ${area.height}`;
    }
    $('#mt-edit-title').textContent = cfg.editing.replace('%s', () => name);
    showFx();
    frame.hidden = true; ok.disabled = true;
    if (okOver) { okOver.hidden = !area.replace; okOver.disabled = true; ok.classList.toggle('primary', !area.replace); }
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
    tell();
    // foto-800x600.jpg shrunk again is foto-400x300.jpg
    const old = `-${img.naturalWidth}x${img.naturalHeight}`;
    if (file.stem.endsWith(old) && file.stem !== old) file.stem = file.stem.slice(0, -old.length);
    show();
};
};
