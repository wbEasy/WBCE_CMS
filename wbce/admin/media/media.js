/**
 * media.js — the media library in the browser.
 *
 * htmx fetches everything that is shown (browse.php). This script holds what
 * only the browser knows: selection with mouse and keyboard, context menu,
 * open branches of the tree, the address bar and the user's view settings.
 *
 * The form #mt-q is the state. set() changes fields of it and fires "mt:load";
 * htmx then replaces #mt-view.
 */
(() => {
'use strict';

const $  = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const root = $('#mt'), form = $('#mt-q');
if (!root || !form) return;

const cfg   = JSON.parse(root.dataset.config);
const cols  = $('#mt-cols');
const field = form.elements;
const files = () => $('#mt-files');
const items = () => $$('.mt-item', files());
const selected = () => items().filter(e => e.classList.contains('sel'));

/**
 * The backend's notice; it takes HTML, and file names may contain some.
 *
 * @param {?object} last  the step it tells about, for a button to undo it
 */
function toast(text, type, duration, last = null) {
    const safe = document.createElement('i');
    safe.textContent = text;
    window.showToast?.(safe.innerHTML.replaceAll('\n', '<br>'), type, last ? 9000 : duration);
    const close = last && $('#toast-container .toast .toast-close');       // the newest is on top
    if (!close) return;
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'mt-undo'; b.textContent = cfg.undo;
    b.onclick = () => { close.click(); undo(last); };
    close.before(b);
    last.close = close;
}

/* ── Undo ─────────────────────────────────────────────────────────────────────
   Only while the trash is on. A step is undone in one of two ways, or both:
   send:  a request that puts everything back; nothing is lost, so no question
   made:  what the step has made goes into the trash, after a question          */

const steps = [];

/** Remember a step. @returns {?object} the step, null if it cannot be undone */
function did(text, how) {
    if (!cfg.trash || !(how.send || how.made?.length)) return null;
    const last = { text, ...how };
    steps.push(last);
    if (steps.length > 20) steps.shift();
    return last;
}
const forget = old => {
    const i = steps.indexOf(old);
    if (i >= 0) steps.splice(i, 1);
    old.close?.click();                       // its notice offers what is no longer possible
};

let undoing = false;
async function undo(last = steps.at(-1)) {
    if (undoing || !steps.includes(last)) return;
    if (last.made?.length) { ask('delete', last.made, null, null, last); return; }
    undoing = true;
    const answer = await post(last.send).catch(() => ({ ok: false, message: cfg.failed, again: true }));
    undoing = false;
    if (!answer) return;
    if (!answer.again) forget(last);
    if (!answer.ok) { toast(answer.used ? cfg.locked : answer.message, 'error', 8000); return; }
    answer.paths.forEach(point);
    toast(`${cfg.undone} – ${last.text}`, 'success', 3000);
    if (answer.message) toast(answer.message, 'warning', 8000);
    refresh();
}

/* ── View settings: one cookie, read by MediaView.php ─────────────────────── */

function savePrefs() {
    const panel = cols.classList.contains('no-panel') ? 0 : 1;
    document.cookie = `${cfg.cookie}=${[field.view.value, field.sort.value, panel, $('#mt-tile').value, $('#mt-row').value, cols.classList.contains('no-tree') ? 0 : 1].join('.')}`
        + `;path=${cfg.path};max-age=31536000;samesite=lax`;
}

/* ── State, address bar, loading ──────────────────────────────────────────── */

const URL_FIELDS = ['dir', 'q', 'from', 'to'];
const readState = () => Object.fromEntries(URL_FIELDS.map(k => [k, field[k].value]));

function address() {
    const p = new URLSearchParams();
    for (const [k, v] of Object.entries(readState())) if (v) p.set(k, v);
    return cfg.page + (p.size ? '?' + p : '');
}

/** @param {object} change fields to set  @param {boolean|null} push new history entry, replace, or neither (null) */
function set(change, push = true) {
    for (const [k, v] of Object.entries(change)) field[k].value = v;
    field.show.value = [...anyway].slice(-50).join('\n');
    // inside the picker the entries would end up in the history of the page around it
    if (push !== null && !cfg.pick) history[push ? 'pushState' : 'replaceState']({ mt: readState() }, '', address());
    htmx.trigger(form, 'mt:load');
}
const go = dir => { cols.classList.remove('show-tree'); drawTree(); set({ dir, q: '', from: '', to: '' }); };

if (!cfg.pick) history.replaceState({ mt: readState() }, '');
addEventListener('popstate', e => { if (e.state?.mt) set(e.state.mt, null); });

form.addEventListener('submit', e => e.preventDefault());
let typing;
field.q.addEventListener('input', () => { clearTimeout(typing); typing = setTimeout(() => set({}, false), 220); });
field.sort.addEventListener('change', () => { savePrefs(); set({}, null); });
const sorter = window.WbeSelect?.init(field.sort, { useSearch: false });
sorter?.inputElement.setAttribute('aria-label', field.sort.getAttribute('aria-label'));

/* The type filter is a cookie: the server counts by it, so the page has to
   arrive with it. What was just uploaded is shown whatever its type. */
const typed = () => !!$('#mt-typed');
const anyway = new Set(cfg.select ? [cfg.select] : []);

function setTypes(list) {
    document.cookie = `${cfg.types}=${encodeURIComponent(list.join(','))};path=${cfg.path};max-age=${list.length ? 31536000 : 0};samesite=lax`;
    anyway.clear();
    refresh();
}

/** What the user may do in the folder shown ("upload", "create"). */
const can = right => $('#mt-view').dataset.can.split(' ').includes(right);

const fresh = new Set();                      // paths to point out once they are shown
const point = path => { fresh.add(path); if (typed()) anyway.add(path); };
let keep = null;

/** Load folder and tree again after a change; selection and position stay. */
function refresh() {
    keep = { dir: field.dir.value, sel: new Set(selected().map(e => e.dataset.p)), top: files().scrollTop };
    detailsFor = null;
    set({}, null);
    const open = new Set($$('.mt-node.open').map(n => n.dataset.node));
    htmx.ajax('GET', cfg.browse + '?part=tree', { source: '#mt-branches', target: '#mt-branches', swap: 'innerHTML' }).then(() => {
        $$('.mt-node').forEach(n => n.classList.toggle('open', open.has(n.dataset.node)));
        markTree();
    });
}

/** After every load, and once for the page as it arrived. */
function shown() {
    const view = $('#mt-view');
    field.dir.value = view.dataset.dir;       // the server's answer counts (a folder may be gone)
    document.cookie = `${cfg.last}=${encodeURIComponent(field.dir.value)};path=${cfg.path};samesite=lax`;
    cursor = anchor = null;
    $$('.mt-bar [data-can]').forEach(b => { b.hidden = !can(b.dataset.can); });
    if (keep?.dir === view.dataset.dir) {
        items().forEach(e => e.classList.toggle('sel', keep.sel.has(e.dataset.p)));
        files().scrollTop = keep.top;
    }
    keep = null;
    items().filter(e => fresh.has(e.dataset.p)).forEach((e, i) => {
        e.classList.add('new');
        if (!i) e.scrollIntoView({ block: 'nearest' });
        fresh.delete(e.dataset.p);
        // just uploaded: most likely the ones wanted
        if (cfg.pick && (cfg.many || !i) && !e.dataset.dir) select(e, { add: cfg.many });
    });
    markTree();
    $('#mt-time-btn').classList.toggle('on', !!(field.from.value || field.to.value));
    $('#mt-types-btn').classList.toggle('on', typed());
    changed();
}
document.body.addEventListener('htmx:afterSwap', e => { if (e.detail.target.id === 'mt-view') shown(); });

/* Say so if a part of the page does not arrive; without a word the click seems to do nothing. */
document.body.addEventListener('htmx:responseError', e => toast(`${cfg.noPart} (${e.detail.xhr.status} ${baseName(new URL(e.detail.xhr.responseURL || cfg.browse, location).pathname)})`, 'error'));
document.body.addEventListener('htmx:sendError', () => toast(cfg.noPart, 'error'));

/* A preview that cannot be made: show the icon of the file type instead. */
root.addEventListener('error', e => {
    if (e.target.tagName !== 'IMG' || !e.target.dataset.icon) return;
    const icon = document.createElement('i');
    icon.className = 'fa fa-' + e.target.dataset.icon;
    e.target.replaceWith(icon);
}, true);

/* ── Folder tree ──────────────────────────────────────────────────────────── */

function markTree() {
    const dir = field.dir.value;
    $$('.mt-node').forEach(n => {
        const path = n.dataset.node, here = path === dir;
        n.classList.toggle('sel', here);
        if (here || path === '' || dir.startsWith(path + '/')) n.classList.add('open');
        if (here) n.scrollIntoView({ block: 'nearest' });
        const link = $('.nm', n);
        here ? link.setAttribute('aria-current', 'true') : link.removeAttribute('aria-current');
    });
}

/* ── Details ──────────────────────────────────────────────────────────────── */

const narrow = () => $('#mt-app').clientWidth <= 900;
const drawer = () => $('#mt-app').clientWidth <= 640;      // the tree lies over the files, as in media.css
function drawTree() {
    const open = drawer() ? cols.classList.contains('show-tree') : !cols.classList.contains('no-tree');
    $('#mt-tree-btn').classList.toggle('on', open);
    $('#mt-tree-btn').setAttribute('aria-expanded', open);
}
const panelOpen = () => narrow() ? cols.classList.contains('show-panel') : !cols.classList.contains('no-panel');

let detailsFor = null, detailsTimer;
function drawDetails() {
    $('#mt-panel-btn').classList.toggle('on', panelOpen());
    if (!panelOpen()) return;
    const sel = selected(), path = sel.length ? (cursor && cursor.classList.contains('sel') ? cursor : sel[0]).dataset.p : field.dir.value;
    if (path === detailsFor) return;
    // walking through files with the arrow keys must not ask for each of them
    clearTimeout(detailsTimer);
    detailsTimer = setTimeout(() => {
        detailsFor = path;
        htmx.ajax('GET', `${cfg.browse}?part=details&f=${encodeURIComponent(path)}`, { source: '#mt-details', target: '#mt-details', swap: 'innerHTML' });
    }, 60);
}

/* ── Selection ────────────────────────────────────────────────────────────── */

let cursor = null, anchor = null;             // where the keyboard is; where a range starts

function changed() {
    const sel = selected();
    root.classList.toggle('has-sel', sel.length > 0);
    $('#mt-count').textContent = sel.length ? cfg.selected.replace('%d', sel.length) : $('#mt-view').dataset.count;
    $('#mt-none').hidden = !sel.length;
    if (cfg.pick) $('#mt-take').disabled = !allowed('take', sel);
    $('#mt-download').hidden = !allowed('download', sel);
    $$('.mt-do', root).forEach(b => { b.hidden = !allowed(b.dataset.act); });
    drawDetails();
}
function select(el, { add = false, range = false } = {}) {
    const all = items();
    if (range && anchor?.isConnected) {
        const i = all.indexOf(anchor), j = all.indexOf(el);
        all.forEach((e, n) => { const inside = n >= Math.min(i, j) && n <= Math.max(i, j); if (inside || !add) e.classList.toggle('sel', inside); });
    } else {
        if (!add) all.forEach(e => e.classList.remove('sel'));
        el.classList.toggle('sel', !add || !el.classList.contains('sel'));
        anchor = el;
    }
    cursor = el;
    changed();
}
/** Whether the user may do this with what is selected. */
function allowed(act, sel = selected()) {
    if (!sel.length || (act === 'rename' && sel.length > 1)) return false;
    if (act === 'copy') return !!$('#mt-tree [data-upload]');
    if (act === 'take') return cfg.pick && (cfg.many ? sel.some(e => !e.dataset.dir) : sel.length === 1 && !sel[0].dataset.dir);
    if (act === 'edit' || act === 'unzip' || act === 'folder') return sel.length === 1 && sel[0].dataset.can.split(' ').includes(act);
    if (act === 'zip') return !!cfg.zip && can('upload') && !(sel.length === 1 && 'archive' in sel[0].dataset);
    if (act === 'download') return !!cfg.zip || !sel.some(e => e.dataset.dir);
    const right = act === 'delete' ? 'delete' : 'rename';
    return sel.every(e => e.dataset.can.split(' ').includes(right));
}
const selectAll = on => { items().forEach(e => e.classList.toggle('sel', on)); changed(); };

function openItem(el) {
    if (el.dataset.dir) go(el.dataset.p);
    else if (cfg.pick) take([el]);
    else showOriginal(el);
}
/** What the browser shows by itself; many phones have no viewer for PDF inside a page. */
const shows = el => !!el.dataset.show && (el.dataset.show !== 'pdf' || navigator.pdfViewerEnabled !== false);

/** Images, videos, sound and PDF in the lightbox, with the others of the list to page through; the rest in a new tab, or as a download. */
const latest = d => d.url + (d.t ? '?t=' + d.t : '');      // the browser may still have the one that was replaced
function showOriginal(el) {
    if (!('opens' in el.dataset)) { save(el.dataset.url, baseName(el.dataset.p)); return; }
    if (!shows(el) || !window.litebox) { window.open(latest(el.dataset), '_blank', 'noopener'); return; }
    // asked again on every step: scrolling to the file loads the next part of a long folder
    const list = () => items().filter(shows).map(e => ({
        el: e, href: latest(e.dataset), title: baseName(e.dataset.p), type: e.dataset.show, iframe: e.dataset.show === 'pdf',
    }));
    litebox.open(list, list().findIndex(i => i.el === el), {
        showTranspBg: true,
        buttons: editor ? [{
            icon: '<i class="lbx-i mt-lbx-crop"></i>', title: cfg.edit,
            show:  i => allowed('edit', [i.el]),
            click: i => { litebox.close(); edit(i.el); },
        }] : [],
        show:  i => i.el.scrollIntoView({ block: 'nearest' }),
        close: i => { if (i.el.isConnected && !i.el.classList.contains('sel')) select(i.el); },
    });
}

/** Tell the page around the picker which files it is; without one, that nothing is wanted. */
function take(els) {
    const picked = els.map(el => ({ url: el.dataset.url, title: el.dataset.p.split('/').pop() }));
    parent.postMessage({ wbceMediaPick: picked.length > 0, ...picked[0], files: picked }, location.origin);
}
// the picker keeps this page for as long as files are on their way
window.wbceMediaBusy = () => running > 0 || reading > 0 || queue.length > 0;
function save(url, name) {
    const a = document.createElement('a');
    a.href = url;
    a.download = name;
    a.click();
}
/** One file as it is, anything else as a ZIP. */
function download() {
    const sel = selected();
    if (!allowed('download', sel)) return;
    if (cfg.zip && (sel.length > 1 || sel[0].dataset.dir)) { fetchZip(sel.map(e => e.dataset.p)); return; }
    sel.forEach((el, i) => setTimeout(() => save(el.dataset.url, baseName(el.dataset.p)), i * 250));   // several at once: browsers drop some of them
}
/** The path inside the site, or the full address with https:// */
async function copyPath(full = false) {
    const item = selected()[0];
    if (!item?.dataset.url) return;
    const text = full ? new URL(item.dataset.url, location).href : cfg.media + '/' + item.dataset.p;
    try {
        await navigator.clipboard.writeText(text);
    } catch {                                 // no clipboard without https
        const t = document.createElement('textarea');
        t.value = text; t.style.cssText = 'position:fixed;opacity:0';
        document.body.append(t); t.select(); document.execCommand('copy'); t.remove();
    }
    toast(full ? cfg.copiedUrl : cfg.copied, 'success', 2000);
}

/* ── Actions and clicks ───────────────────────────────────────────────────── */

const ACT = {
    help:  () => $('#mt-help').showModal(),
    config: () => openConfig(),
    'cut-add': () => addCut().querySelector('[data-f=w]').focus(),
    'cut-drop': el => { el.closest('.mt-cut').remove(); drawConfig(); },
    close: el => el.closest('dialog').close(),
    upload: () => can('upload') && $('#mt-pick').click(),
    'upload-folder': () => can('upload') && can('create') && $('#mt-pick-dir').click(),
    'upload-menu': el => {
        const at = el.parentNode.getBoundingClientRect();
        openMenu(uploads(), at.left, at.bottom + 4);
    },
    'from-url': () => can('upload') && askUrl(),
    undo:   () => undo(),
    trash:  () => openTrash(),
    purge:  () => purge(),
    create: () => can('create') && askFolder(),
    'stop-upload': () => stopUpload(),
    tree:  () => {
        if (drawer()) cols.classList.toggle('show-tree');
        else { cols.classList.toggle('no-tree'); savePrefs(); }
        drawTree();
    },
    panel: () => {
        if (narrow()) cols.classList.toggle('show-panel');
        else { cols.classList.toggle('no-panel'); savePrefs(); }
        drawDetails();
    },
    branch: el => el.closest('.mt-node').classList.toggle('open'),
    time:   () => toggleTime(),
    types:  () => toggleTypes(),
    'clear-types': () => {
        $$('#mt-types input').forEach(i => { i.checked = i.indeterminate = false; });
        $$('#mt-types header .b').forEach(b => { b.disabled = true; });
        setTypes([]);
    },
    'clear-search': () => { set({ q: '' }); field.q.focus(); },
    'clear-time':   () => set({ from: '', to: '' }),
    'clear-all':    () => {
        field.q.value = field.from.value = field.to.value = '';
        if (typed()) ACT['clear-types']();
        set({});
    },
    none: () => selectAll(false),
    all:  () => selectAll(true),
    open: () => { const el = selected()[0]; if (el) el.dataset.dir ? openItem(el) : showOriginal(el); },
    take: () => allowed('take') && take(selected().filter(e => !e.dataset.dir)),
    'copy-path': () => copyPath(),
    'copy-url': () => copyPath(true),
    download,
    usage:  el => ask('usage', el.dataset.path ? [el.dataset.path] : undefined),
    edit:   el => {
        const item = el.dataset.path ? items().find(e => e.dataset.p === el.dataset.path) : allowed('edit') && selected()[0];
        if (item) edit(item); else if (el.dataset.path) editor?.(el.dataset.path, latest(el.dataset));
    },
    rename: () => allowed('rename') && ask('rename'),
    move:   () => allowed('move') && ask('move'),
    copy:   () => allowed('copy') && ask('copy'),
    delete: () => allowed('delete') && ask('delete'),
    zip:    () => allowed('zip') && zip(selected().map(e => e.dataset.p)),
    unzip:  el => {
        const path = el?.dataset.path ?? (allowed('unzip') && selected()[0].dataset.p);
        if (path) unzip(path);
    },
    'open-unzipped': el => { el.closest('dialog').close(); go(unzipped); },
    fetch:  el => fetchZip([el.dataset.path]),
    folder: el => setup(el.dataset.path ?? selected()[0].dataset.p),
};

let framed = false;                           // a click ends every frame; it must not clear the selection

root.addEventListener('click', e => {
    const t = e.target, act = t.closest('[data-act]');
    if (!t.closest('.mt-menu') || act) closeMenu();
    if (!t.closest('#mt-time, #mt-time-btn')) toggleTime(false);
    if (!t.closest('#mt-types, #mt-types-btn')) toggleTypes(false);
    if (!t.closest('#mt-tree, [data-act=tree]')) { cols.classList.remove('show-tree'); drawTree(); }
    if (t.closest('#mt-do-tree .nm')) { e.preventDefault(); pickTarget(t.closest('.mt-node')); return; }
    if (act?.href && (e.ctrlKey || e.metaKey || e.shiftKey)) return;      // a new tab, as with any link
    if (act) { e.preventDefault(); ACT[act.dataset.act](act); return; }

    const link = t.closest('[data-go]');
    if (link) {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;      // a new tab, as with any link
        e.preventDefault(); go(link.dataset.go); return;
    }
    const view = t.closest('[data-view]'), sort = t.closest('[data-sort]');
    if (view) {
        field.view.value = view.dataset.view;
        $$('[data-view]').forEach(b => { b.classList.toggle('on', b === view); b.setAttribute('aria-pressed', b === view); });
        savePrefs(); set({}, null); return;
    }
    if (sort) {
        const key = sort.dataset.sort;
        // a second click turns the order round
        field.sort.value = field.sort.value === key && { name: 'za', new: 'old', big: 'small' }[key] || key;
        sorter?.rebuildOptions();
        savePrefs(); set({}, null); return;
    }
    if (!t.closest('#mt-files')) return;
    if (framed) { framed = false; return; }
    const item = t.closest('.mt-item');
    if (!item) { selectAll(false); return; }
    if (item.dataset.dir && e.pointerType === 'touch') { go(item.dataset.p); return; }
    select(item, { add: e.ctrlKey || e.metaKey || !!t.closest('[data-ck]'), range: e.shiftKey });
});
document.addEventListener('click', e => { if (!root.contains(e.target)) { closeMenu(); toggleTime(false); toggleTypes(false); } });

root.addEventListener('dblclick', e => {
    const item = e.target.closest('#mt-files .mt-item');
    if (item && !e.target.closest('[data-ck]')) openItem(item);
});

/* ── Context menu ─────────────────────────────────────────────────────────── */

const closeMenu = () => $('.mt-menu')?.remove();

root.addEventListener('contextmenu', e => {
    if (!e.target.closest('#mt-files')) return;
    e.preventDefault(); closeMenu();
    const item = e.target.closest('.mt-item');
    if (item && !item.classList.contains('sel')) select(item);
    if (!item) selectAll(false);

    const sel = selected(), one = sel.length === 1, entries = [];
    if (allowed('take', sel)) entries.push(['take', 'check', cfg.take]);
    if (one) entries.push(sel[0].dataset.dir ? ['open', 'folder-open', cfg.open]
        : 'img' in sel[0].dataset ? ['open', 'zoom-in', cfg.newTab]
        : shows(sel[0]) ? ['open', 'eye', cfg.show] : 'opens' in sel[0].dataset && ['open', 'external-link', cfg.newTab]);
    if (one && !sel[0].dataset.dir) entries.push(['copy-path', 'clipboard', cfg.copy], ['copy-url', 'link', cfg.copyUrl]);
    if (allowed('edit', sel)) entries.push(['edit', 'crop', cfg.edit]);
    if (one && !('owned' in sel[0].dataset)) entries.push(['usage', 'search', cfg.usage]);
    if (allowed('download', sel)) entries.push(['download', 'download', cfg.zip && (!one || sel[0].dataset.dir) ? cfg.fetch : cfg.download]);
    const more = [['rename', 'rename', 'F2'], ['move', 'arrow-right'], ['copy', 'copy'], ['zip', 'file-zip'], ['unzip', 'package-export'], ['delete', 'trash', cfg.keyDel]]
        .filter(([act]) => allowed(act, sel)).map(([act, icon, key]) => [act, icon, (cfg.verbs[act] ?? cfg[act]).menu, key]);
    if (more.length) entries.push(null, ...more);
    if (allowed('folder', sel)) entries.push(null, ['folder', 'settings', cfg.setup]);
    if (!sel.length) {
        if (steps.length) entries.push(['undo', 'arrow-back-up', cfg.undo, steps.at(-1).text], null);
        if (can('upload')) entries.push(...uploads());
        if (can('create')) entries.push(['create', 'folder-plus', cfg.create]);
        entries.push(['all', 'square-check', cfg.all]);
    }
    openMenu(entries.filter(entry => entry !== false), e.clientX, e.clientY);
});

/** The ways to upload; iPhones cannot choose folders. */
const uploads = () => [
    ['upload', 'upload', cfg.files],
    ...(can('create') && 'webkitdirectory' in $('#mt-pick-dir') ? [['upload-folder', 'folder-up', cfg.folder]] : []),
    ...(cfg.url ? [['from-url', 'world-download', cfg.url]] : []),
];

/** @param {Array} entries  [action, icon, text, note at the right], null = a line */
function openMenu(entries, x, y) {
    if (!entries.length) return;
    closeMenu();
    const menu = document.createElement('div');
    menu.className = 'mt-pop mt-menu'; menu.setAttribute('role', 'menu');
    for (const entry of entries) {
        if (!entry) { menu.append(document.createElement('hr')); continue; }
        const [act, icon, label, key] = entry;
        const b = document.createElement('button');
        b.type = 'button'; b.dataset.act = act; b.setAttribute('role', 'menuitem');
        b.innerHTML = `<i class="mi mi-${icon}"></i><span></span><small></small>`;
        $('span', b).textContent = label; $('small', b).textContent = key ?? '';
        b.classList.toggle('danger', act === 'delete');
        menu.append(b);
    }
    root.append(menu);
    menu.style.left = Math.min(x, innerWidth - menu.offsetWidth - 8) + 'px';
    menu.style.top  = Math.min(y, innerHeight - menu.offsetHeight - 8) + 'px';
    menu.firstChild.focus({ focusVisible: false });
    menu.addEventListener('keydown', ev => {
        const b = $$('button', menu), i = b.indexOf(document.activeElement);
        if (ev.key === 'ArrowDown') b[(i + 1) % b.length].focus();
        else if (ev.key === 'ArrowUp') b[(i - 1 + b.length) % b.length].focus();
        else if (ev.key === 'Escape') { closeMenu(); files().focus(); }
        else return;
        ev.preventDefault(); ev.stopPropagation();
    });
}

/* ── Keyboard ─────────────────────────────────────────────────────────────── */

document.addEventListener('keydown', e => {
    if ($('dialog[open]')) return;
    const active = document.activeElement, inField = active.matches('input:not([type=range], [type=checkbox]), select, textarea');
    if (e.key === 'Escape') {
        if (!$('#mt-time').hidden) toggleTime(false);
        else if (!$('#mt-types').hidden) { toggleTypes(false); $('#mt-types-btn').focus(); }
        else if (inField && root.contains(active)) active.blur();
        else if (inField) return;
        else if (cfg.pick) take([]);
        else selectAll(false);
        return;
    }
    if (inField) return;
    if (e.key === '/') { e.preventDefault(); field.q.focus(); field.q.select(); return; }
    if ((e.ctrlKey || e.metaKey) && !e.shiftKey && !e.altKey && e.key.toLowerCase() === 'z') { e.preventDefault(); undo(); return; }
    if (active !== document.body && !root.contains(active)) return;

    // also while a folder of the tree or a button has the focus, as after a click on it
    if ((e.ctrlKey || e.metaKey) && !e.shiftKey && !e.altKey && e.key.toLowerCase() === 'a') { e.preventDefault(); selectAll(true); return; }
    if (e.ctrlKey || e.metaKey || e.altKey) return;
    if (e.key === 'F2')     { e.preventDefault(); ACT.rename(); return; }
    if (e.key === 'Delete') { e.preventDefault(); ACT.delete(); return; }
    if (active !== document.body && active !== files()) return;      // links, buttons and sliders need the other keys
    if (e.key === 'Enter' && selected().length === 1) { e.preventDefault(); openItem(selected()[0]); return; }
    if (e.key === 'Enter' && cfg.many) { e.preventDefault(); ACT.take(); return; }
    if (e.key === 'Backspace') {
        const up = $$('.mt-crumbs [data-go]').pop();
        if (up) { e.preventDefault(); go(up.dataset.go); }
        return;
    }
    if (!e.key.startsWith('Arrow')) return;
    const all = items();
    if (!all.length) return;
    e.preventDefault();
    const next = neighbour(all, e.key);
    select(next, { range: e.shiftKey });
    next.scrollIntoView({ block: 'nearest' });
});

function neighbour(all, key) {
    const i = all.indexOf(cursor);
    if (i < 0) return all[0];
    if (key === 'ArrowRight') return all[Math.min(i + 1, all.length - 1)];
    if (key === 'ArrowLeft')  return all[Math.max(i - 1, 0)];
    // up and down: the closest item in the next row, also from folders to files
    const down = key === 'ArrowDown', from = cursor.getBoundingClientRect();
    let best = null, score = Infinity;
    for (const e of all) {
        const r = e.getBoundingClientRect();
        if (down ? r.top < from.bottom - 4 : r.bottom > from.top + 4) continue;
        const s = Math.abs(down ? r.top - from.top : from.top - r.top) * 1000 + Math.abs(r.left - from.left);
        if (s < score) { score = s; best = e; }
    }
    return best || cursor;
}

/* ── Frame selection ──────────────────────────────────────────────────────── */

root.addEventListener('pointerdown', e => {
    const box = files();
    framed = false;
    if (e.button || e.pointerType === 'touch' || !box.contains(e.target) || e.target.closest('.mt-item, button, th')) return;
    const edge = box.getBoundingClientRect();
    if (e.clientX - edge.left > box.clientWidth) return;              // the scroll bar
    const at = m => [m.clientX - edge.left + box.scrollLeft, m.clientY - edge.top + box.scrollTop];
    const [x0, y0] = at(e), keep = e.ctrlKey || e.metaKey ? new Set(selected()) : new Set();
    let frame = null;

    const move = m => {
        const [x, y] = at(m);
        if (!frame) {
            if (Math.hypot(x - x0, y - y0) < 6) return;
            frame = document.createElement('div'); frame.className = 'mt-lasso'; box.append(frame);
        }
        Object.assign(frame.style, { left: Math.min(x, x0) + 'px', top: Math.min(y, y0) + 'px', width: Math.abs(x - x0) + 'px', height: Math.abs(y - y0) + 'px' });
        const f = frame.getBoundingClientRect();
        items().forEach(i => {
            const r = i.getBoundingClientRect();
            i.classList.toggle('sel', keep.has(i) || (r.left < f.right && r.right > f.left && r.top < f.bottom && r.bottom > f.top));
        });
    };
    const up = () => {
        removeEventListener('pointermove', move); removeEventListener('pointerup', up); removeEventListener('pointercancel', up);
        if (frame) { frame.remove(); framed = true; changed(); }
    };
    addEventListener('pointermove', move); addEventListener('pointerup', up); addEventListener('pointercancel', up);
});

/* ── Period ───────────────────────────────────────────────────────────────── */

const isoDay = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;

function toggleTime(on = $('#mt-time').hidden) {
    const pop = $('#mt-time');
    if (pop.hidden === !on) return;
    pop.hidden = !on;
    $('#mt-time-btn').setAttribute('aria-expanded', on);
    if (!on) return;
    pop.innerHTML = '<span class="cp-spinner"></span>';
    htmx.ajax('GET', `${cfg.browse}?part=time&dir=${encodeURIComponent(field.dir.value)}`, { source: '#mt-time', target: '#mt-time', swap: 'innerHTML' })
        .then(bindTime);
}
function bindTime() {
    const hist = $('#mt-hist'), from = $('#mt-from'), to = $('#mt-to'), every = $('#mt-time-all');
    if (!hist) return;
    const bars = [...hist.children];
    const paint = (a, b) => {
        every.disabled = !a && !b;
        bars.forEach(i => i.classList.toggle('in', !!(a || b) && (!b || i.dataset.from <= b) && (!a || i.dataset.to >= a)));
    };
    const apply = (a, b) => { from.value = a; to.value = b; paint(a, b); set({ from: a, to: b }); };
    from.value = field.from.value; to.value = field.to.value; paint(from.value, to.value);

    from.onchange = to.onchange = () => apply(from.value, to.value);
    every.onclick = () => apply('', '');
    $$('[data-days]', $('#mt-time')).forEach(b => b.onclick = () => {
        const d = new Date();
        apply(b.dataset.days === 'year' ? d.getFullYear() + '-01-01' : isoDay(new Date(d.getFullYear(), d.getMonth(), d.getDate() - b.dataset.days)), '');
    });

    let start = null;
    const at = e => { const r = hist.getBoundingClientRect(); return Math.max(0, Math.min(bars.length - 1, Math.floor((e.clientX - r.left) / r.width * bars.length))); };
    const span = e => { const i = at(e); return [bars[Math.min(start, i)].dataset.from, bars[Math.max(start, i)].dataset.to]; };
    hist.onpointerdown = e => { start = at(e); hist.setPointerCapture(e.pointerId); paint(...span(e)); };
    hist.onpointermove = e => { if (start !== null) paint(...span(e)); };
    hist.onpointerup   = e => { if (start === null) return; const s = span(e); start = null; apply(...s); };
}

/* ── File types ───────────────────────────────────────────────────────────── */

function toggleTypes(on = $('#mt-types').hidden) {
    const pop = $('#mt-types');
    if (pop.hidden === !on) return;
    pop.hidden = !on;
    $('#mt-types-btn').setAttribute('aria-expanded', on);
    if (!on) return;
    pop.innerHTML = '<span class="cp-spinner"></span>';
    htmx.ajax('GET', cfg.browse + '?part=types', { source: '#mt-types', target: '#mt-types', swap: 'innerHTML' }).then(markGroups);
}
/** The box of a group follows those below it. */
function markGroups() {
    for (const set of $$('#mt-types fieldset')) {
        const all = $$('div input', set), on = all.filter(i => i.checked).length;
        Object.assign($('.g input', set), { checked: on === all.length, indeterminate: on > 0 && on < all.length });
    }
}
let typesTimer;
$('#mt-types').addEventListener('change', e => {
    if (e.target.closest('.g')) $$('div input', e.target.closest('fieldset')).forEach(i => { i.checked = e.target.checked; });
    markGroups();
    const list = $$('#mt-types div input:checked').map(i => i.value);
    $('#mt-types header .b').disabled = !list.length;
    clearTimeout(typesTimer);                 // several ticks in a row are one filter
    typesTimer = setTimeout(() => setTypes(list), 200);
});

/* ── New folder ───────────────────────────────────────────────────────────── */

/** POST to action.php; resolves to the answer, or null if the backend's own notice is showing. */
function post(data, { progress, signal } = {}) {
    const body = new FormData($('#mt-token'));
    for (const [k, v] of Object.entries(data)) {
        if (Array.isArray(v)) v.forEach(x => body.append(k + '[]', x)); else body.append(k, v);
    }
    return new Promise((resolve, reject) => {
        const x = new XMLHttpRequest();       // fetch() cannot report upload progress
        x.open('POST', cfg.action);
        x.setRequestHeader('X-Requested-With', 'fetch');
        x.responseType = 'json';
        x.onload = () => window.WbceSession?.isDenied(x.response) ? resolve(null) : x.response ? resolve(x.response) : reject(new Error('answer'));
        x.onerror = () => reject(new Error('network'));
        x.onabort = () => reject(new DOMException('', 'AbortError'));
        if (progress) x.upload.onprogress = e => progress(e.loaded);
        signal?.addEventListener('abort', () => x.abort(), { once: true });
        x.send(body);
    });
}

const folderName = dir => $$('.mt-node').find(n => n.dataset.node === dir)?.querySelector('.nm span').textContent ?? dir.split('/').pop();

function askFolder() {
    const note = $('#mt-new-note');
    note.className = '';
    note.textContent = note.dataset.text.replace('%s', folderName(field.dir.value));
    $('#mt-new-name').value = '';
    $('#mt-new').showModal();
    $('#mt-new-name').focus();
}
$('#mt-new form').addEventListener('submit', async e => {
    e.preventDefault();
    const button = $('#mt-new [type=submit]');
    if (button.disabled) return;
    button.disabled = true;
    const answer = await post({ do: 'mkdir', dir: field.dir.value, name: $('#mt-new-name').value }).catch(() => ({ ok: false, message: cfg.failed }));
    button.disabled = false;
    if (answer && !answer.ok) {
        $('#mt-new-note').className = 'bad';
        $('#mt-new-note').textContent = answer.message;
        $('#mt-new-name').focus();
        return;
    }
    $('#mt-new').close();
    if (!answer) return;
    point(answer.path);
    const text = cfg.created.replace('%s', () => baseName(answer.path));
    toast(text, 'success', 3000, did(text, { made: [answer.path] }));
    refresh();
});

/* ── Settings, for administrators ─────────────────────────────────────────── */

const config = $('#mt-config form');
let configBefore = '';
function openConfig() {
    config.reset();
    $$('.mt-cut', config).forEach(row => row.remove());
    JSON.parse($('#mt-cuts').dataset.sizes).forEach(addCut);
    $('#mt-config-note').textContent = '';
    drawConfig();
    configBefore = JSON.stringify(configValues());
    $('#mt-config').showModal();
}
/** The days only matter while the trash is on; without it, say what that means. */
function drawConfig() {
    const on = config.elements.trash.checked, off = $('#mt-config-off');
    config.elements.trash_days.disabled = !on;
    off.textContent = on ? '' : off.dataset.text;
    $('#mt-cuts').hidden = !config.elements.crop_sizes_on.checked;
    $('[data-act=cut-add]').disabled = $$('.mt-cut', config).length >= +$('#mt-cuts').dataset.most;
}
/** A row for a crop size; without one, an empty row. */
function addCut(size) {
    const row = $('#mt-cuts template').content.firstElementChild.cloneNode(true);
    const { w = '', h = '', name = '', on = true } = size ?? {};
    for (const [f, value] of Object.entries({ w, h, name })) $(`[data-f=${f}]`, row).value = value;
    $('[data-f=on]', row).checked = on;
    $('[data-act=cut-add]').before(row);
    drawConfig();
    return row;
}
/** What the dialog says, as MediaConfig::save() takes it. */
function configValues() {
    const read = i => i.type === 'checkbox' ? i.checked : i.type === 'number' ? Math.round(i.valueAsNumber) : i.value;
    const values = {};
    for (const i of $$('input[name]', config)) {
        const [name, who] = i.name.split('.');
        if (who) (values[name] ??= {})[who] = i.checked;
        else if (i.value !== '') values[name] = read(i);
    }
    values.crop_sizes = $$('.mt-cut', config).map(row => Object.fromEntries($$('[data-f]', row).map(i => [i.dataset.f, read(i)])));
    return values;
}
config?.addEventListener('change', drawConfig);
config?.addEventListener('submit', async e => {
    e.preventDefault();
    const button = $('[type=submit]', config), note = $('#mt-config-note');
    // rows without any size are left over; hidden ones with half a size are dropped by the server
    $$('.mt-cut', config).filter(row => $$('[type=number], [type=text]', row).every(i => i.value === '')).forEach(row => row.remove());
    if (config.elements.crop_sizes_on.checked && !config.reportValidity()) return;
    const values = configValues();
    if (JSON.stringify(values) === configBefore) return $('#mt-config').close();
    button.disabled = true;
    const answer = await post({ do: 'config', config: JSON.stringify(values) }).catch(() => ({ ok: false, message: cfg.configFailed }));
    button.disabled = false;
    if (!answer) return $('#mt-config').close();
    if (!answer.ok) { note.textContent = answer.message; return; }
    // buttons, menus and dialogs of the whole page depend on it; the address holds the folder
    sessionStorage.setItem('mt-config', '1');
    location.reload();
});
if (config && sessionStorage.getItem('mt-config')) {
    sessionStorage.removeItem('mt-config');
    addEventListener('load', () => toast(cfg.configSaved, 'success', 3000));
}

/* ── Settings of one folder, for administrators ───────────────────────────── */

const folderForm = $('#mt-folder form');
let folderWas = null;                         // what the server said; undoing sends it again
async function setup(path) {
    const answer = await post({ do: 'folder', items: [path] }).catch(() => ({ ok: false, message: cfg.failed }));
    if (!answer) return;
    if (!answer.ok) { toast(answer.message, 'error', 8000); return; }
    folderWas = answer;
    const f = folderForm.elements, title = $('#mt-folder-title');
    title.textContent = `${title.dataset.text}: ${baseName(answer.path)}`;
    f.hidden.checked = answer.hidden;
    f.note.value = answer.note;
    const module = answer.module, part = $('fieldset', folderForm);
    part.hidden = !module;
    $('legend span', part).textContent = module?.owner ?? '';
    f.label.value = module?.label ?? '';
    $$('[name=allow]', part).forEach(i => { i.checked = !!module?.allow.includes(i.value); });
    $('.bad', folderForm).textContent = '';
    drawFolder();
    $('#mt-folder').showModal();
}
const drawFolder = () => { $('[data-for=hidden]', folderForm).hidden = !folderForm.elements.hidden.checked; };
/** The request for what the dialog says, or for what it was. */
const folderData = (path, { hidden, note, module }) => ({
    do: 'setup', items: [path], hidden: hidden ? 1 : 0, note,
    ...(module && { allow: JSON.stringify(module.allow), label: module.label }),
});
folderForm?.addEventListener('change', drawFolder);
folderForm?.addEventListener('submit', async e => {
    e.preventDefault();
    const f = folderForm.elements, was = folderWas, button = $('[type=submit]', folderForm);
    const now = folderData(was.path, {
        hidden: f.hidden.checked, note: f.hidden.checked ? f.note.value.trim() : '',
        module: was.module && { label: f.label.value.trim(), allow: ['view', ...$$('[name=allow]:checked', folderForm).map(i => i.value)] },
    });
    button.disabled = true;
    const answer = await post(now).catch(() => ({ ok: false, message: cfg.failed }));
    button.disabled = false;
    if (answer && !answer.ok) { $('.bad', folderForm).textContent = answer.message; return; }
    $('#mt-folder').close();
    if (!answer) return;
    toast(cfg.setupSaved, 'success', 3000, did(`${cfg.setup}: ${baseName(was.path)}`, { send: folderData(was.path, was) }));
    refresh();
});

/* ── Rename, move, copy, delete, find uses ────────────────────────────────── */

/* the dialog is in media-edit.js; saving is a request like the others */
const editor = window.WbceMediaEditor?.($('#mt-edit'), cfg, async (path, data) => {
    const answer = await post({ do: 'edit', items: [path], ...data }).catch(() => ({ ok: false, message: cfg.noImage }));
    if (!answer?.ok) return answer;
    point(answer.paths[0]);
    const text = data.replace ? `${cfg.replaced}: ${baseName(path)}` : cfg.saved.replace('%s', () => baseName(answer.paths[0]));
    toast(text, 'success', 3000, did(text, data.replace ? { send: reverting(answer.trash) } : { made: answer.paths }));
    refresh();
    return answer;
});

const edit = item => editor?.(item.dataset.p, latest(item.dataset), { replace: item.dataset.can.split(' ').includes('replace') });
/** The request that gives replaced files their place back. */
const reverting = keys => keys.length ? { do: 'revert', keys } : null;

const box = $('#mt-do');
let job = null;                               // {act, items, dirs, target, force, undo} while the dialog is open

const baseName = path => path.split('/').pop();
const parentOf = path => path.split('/').slice(0, -1).join('/');
const naming = paths => paths.length === 1 ? cfg.quoted.replace('%s', () => baseName(paths[0])) : cfg.items.replace('%d', paths.length);
const isFolder = path => $$('#mt-tree .mt-node').some(n => n.dataset.node === path);

/** Whether the items may be put into the folder of this tree node. */
function fits(node, paths, copy) {
    const dir = node?.dataset.node;
    if (dir === undefined) return false;
    const dirs = paths.filter(isFolder);
    if (dirs.length && !('create' in node.dataset)) return false;
    if ((copy || dirs.length < paths.length) && !('upload' in node.dataset)) return false;
    return !dirs.some(p => dir === p || dir.startsWith(p + '/')) && (copy || paths.some(p => parentOf(p) !== dir));
}

/**
 * Open the dialog. All but copying look for uses first and stay locked if there
 * are some; the server checks it again.
 *
 * @param {string} act     usage, rename, move, copy, delete
 * @param {object} found   answer of a search that was already made, for "move" to `target`
 * @param {object} last    for "delete": the step that is undone by it
 */
function ask(act, paths = selected().map(e => e.dataset.p), found = null, target = null, last = null) {
    if (!paths.length) return;
    const verb = cfg.verbs[act], mine = job = { act, items: paths, dirs: paths.some(isFolder), target, force: false, undo: last };
    $('#mt-do-title').textContent = last ? cfg.undoAsk : act === 'usage' ? `${cfg.usage}: ${naming(paths)}` : verb.title.replace('%s', () => naming(paths));
    $$('[data-for]', box).forEach(d => { d.hidden = !d.dataset.for.split(' ').includes(act) || !!found; });
    $('#mt-do-uses').replaceChildren();
    $('#mt-do-free').hidden = true;
    $('#mt-do-close').textContent = act === 'usage' ? cfg.close : cfg.cancel;
    note(last ? `${last.text}. ${cfg.undoNote}` : act === 'delete' ? (job.dirs ? cfg.withAll + ' ' : '') + cfg.noUndo : '');

    const ok = $('[type=submit]', box);
    ok.hidden = act === 'usage';
    ok.disabled = true;
    ok.textContent = last ? cfg.undo : verb?.menu ?? '';
    ok.className = 'b ' + (act === 'delete' && !last ? 'danger' : 'primary');

    const name = $('#mt-do-name');
    name.disabled = false;
    if (act === 'rename') {
        const full = baseName(paths[0]), dot = job.dirs ? -1 : full.lastIndexOf('.');
        name.value = dot > 0 ? full.slice(0, dot) : full;
        $('.mt-ext span', box).textContent = dot > 0 ? full.slice(dot) : '';
    }
    if ((act === 'move' || act === 'copy') && !found) {
        const tree = $('#mt-do-tree');
        tree.innerHTML = $('#mt-branches').innerHTML;
        $$('.mt-node', tree).forEach(n => { n.classList.remove('sel'); n.classList.toggle('off', !fits(n, paths, act === 'copy')); });
    }
    if (!box.open) box.showModal();
    if (act === 'rename') { name.focus(); name.select(); }
    if (act === 'move' || act === 'copy') $$('.mt-node', box).find(n => n.dataset.node === field.dir.value)?.scrollIntoView({ block: 'center' });

    if (found) return uses(found);
    if (act === 'copy') { job.checked = true; return; }
    $('#mt-do-uses').append($('template', box).content.cloneNode(true));
    post({ do: 'usage', items: paths }).catch(() => ({ ok: false, message: cfg.failed })).then(answer => {
        if (job !== mine) return;             // closed in the meantime
        if (!answer) return box.close();
        if (!answer.ok) { $('#mt-do-uses').replaceChildren(); if (last) forget(last); return note(answer.message, true); }
        uses(answer);
    });
}
box.addEventListener('close', () => { job = null; $('#mt-do-tree').replaceChildren(); files().focus({ preventScroll: true }); });

function note(text, bad = false) {
    $('#mt-do-note').textContent = text;
    $('#mt-do-note').classList.toggle('bad', bad);
}

/** Show what the search has found and unlock what is possible. */
function uses(found) {
    const ok = $('[type=submit]', box);
    $('#mt-do-uses').innerHTML = found.html;
    if (job.act === 'usage') return;
    if (found.used) {
        note(!found.force ? cfg.locked : job.act === 'delete' ? cfg.breaks + ' ' + cfg.noUndo : cfg.breaks);
        if (job.act === 'delete' && found.free.length) {
            const free = $('#mt-do-free');
            free.hidden = false;
            free.textContent = cfg.freeOnly.replace('%d', found.free.length);
            free.onclick = () => run(found.free, false);
        }
        if (!found.force) { ok.hidden = true; $('#mt-do-name').disabled = true; return; }
        job.force = true;
        ok.textContent = cfg.verbs[job.act].force;
        ok.className = 'b danger';
    }
    job.checked = true;
    unlock();
}
function unlock() {
    $('[type=submit]', box).disabled = !job?.checked || ((job.act === 'move' || job.act === 'copy') && job.target === null);
}
function pickTarget(node) {
    if (node.classList.contains('off')) return;
    $$('.mt-node.sel', box).forEach(n => n.classList.remove('sel'));
    node.classList.add('sel');
    job.target = node.dataset.node;
    unlock();
}
$('form', box).addEventListener('submit', e => {
    e.preventDefault();
    if (!$('[type=submit]', box).disabled && !$('[type=submit]', box).hidden) run(job.items, job.force);
});

async function run(paths, force) {
    const mine = job, buttons = $$('.mt-df .b:not([data-act])', box);
    buttons.forEach(b => { b.disabled = true; });
    const answer = await change(mine.act, paths, { dir: mine.target ?? '', name: $('#mt-do-name').value, force: force ? 1 : 0 }, undefined, mine.undo);
    buttons.forEach(b => { b.disabled = false; });
    if (job !== mine) return;
    if (!answer || answer.ok) return box.close();
    if (answer.used) return uses(answer);     // someone has used it in the meantime
    note(answer.message, true);
    if (mine.act === 'rename') $('#mt-do-name').focus();
}

/**
 * Do it on the server; tells the user and shows the folder again if it worked.
 *
 * @param {object} undone  the step that is undone by this
 */
async function change(act, paths, data, broken = () => ({ ok: false, message: cfg.failed }), undone = null) {
    const answer = await post({ do: act, items: paths, ...data }).catch(broken);
    if (!answer?.ok) return answer;
    if (act !== 'delete') answer.paths.forEach(point);
    if (undone) {
        forget(undone);
        const back = undone.send && await post(undone.send).catch(broken);
        if (back && !back.ok) toast(back.message, 'error', 8000);
        toast(`${cfg.undone} – ${undone.text}`, 'success', 3000);
    } else {
        const text = `${cfg.verbs[act].done}: ${answer.paths.length === 1 ? baseName(answer.paths[0]) : cfg.items.replace('%d', answer.paths.length)}`;
        toast(text, 'success', 3000, did(text, {
            send: answer.undo ? { do: 'back', undo: answer.undo } : answer.trash && { do: 'restore', keys: answer.trash },
            made: act === 'copy' || act === 'zip' ? answer.paths : null,
        }));
    }
    if (answer.message) toast(answer.message, 'warning', 8000);
    refresh();
    return answer;
}

/* ── ZIP ──────────────────────────────────────────────────────────────────── */

let packing = false;                          // one at a time; it is a lot of work for the server

async function busy(text, work) {
    if (packing) return null;
    packing = true;
    $('#mt-center').classList.add('htmx-request');
    toast(text, 'info', 4000);
    try {
        const answer = await work();
        if (answer && !answer.ok) toast(answer.message, 'error', 10000);
        return answer?.ok ? answer : null;
    } finally {
        packing = false;
        $('#mt-center').classList.remove('htmx-request');
    }
}
const noAnswer = () => { refresh(); return { ok: false, message: cfg.zipFailed }; };

/** Pack into the folder shown. */
const zip = paths => busy(cfg.packing, () => change('zip', paths, { dir: field.dir.value }, noAnswer));

/** Unpack next to the archive and tell for every file what has become of it. */
let unzipped = '';
async function unzip(path) {
    const answer = await busy(cfg.unpacking, () => post({ do: 'unzip', items: [path] }).catch(noAnswer));
    if (!answer) return;
    unzipped = answer.path;
    const box = $('#mt-zip'), top = (answer.path ?? '') + '/';
    $('#mt-zip-title', box).textContent = (answer.path === null ? cfg.unzip.none : cfg.unzip.title).replace('%s', () => naming([path]));
    const fill = (part, list) => {
        part.hidden = !list.length;
        $('h4 span', part).textContent = list.length;
        const rows = list.slice(0, 1000).map(([name, note]) => {
            const li = document.createElement('li'), small = document.createElement('small');
            small.textContent = note;
            li.append(name, small);
            return li;
        });
        if (list.length > rows.length) rows.push(cfg.unzip.more.replace('%d', list.length - rows.length));
        $('ul', part).replaceChildren(...rows);
    };
    const [bad, good] = $$('section', box);
    fill(bad, answer.skipped.map(f => [f.name, cfg.unzip.why[f.why]]));
    // the new name only where it is another one
    fill(good, answer.files.map(({ from, to }) => [from, from.endsWith(to.slice(top.length)) ? '' : '→ ' + to.slice(top.length)]));
    $('[data-act=open-unzipped]', box).hidden = answer.path === null;
    box.showModal();
    if (answer.path !== null) {
        did($('#mt-zip-title', box).textContent, { made: [answer.path] });
        point(answer.path);
        refresh();
    }
}

/** Pack on the server, then let the browser save it. */
async function fetchZip(paths) {
    const answer = await busy(cfg.packing, () => post({ do: 'fetch', items: paths, dir: field.dir.value }).catch(noAnswer));
    if (answer) save(`${cfg.zip}?${new URLSearchParams({ key: answer.key, name: answer.name })}`, answer.name);
}

/* Drag what is selected onto a folder: move, with Ctrl copy. */
let dragged = null;
const wantsCopy = e => e.ctrlKey || e.altKey || !allowed('move');

root.addEventListener('dragstart', e => {
    const item = e.target.closest?.('#mt-files .mt-item');
    if (!item) return;
    if (!item.classList.contains('sel')) select(item);
    if (!allowed('move') && !allowed('copy')) { e.preventDefault(); return; }
    dragged = selected().map(i => i.dataset.p);
    e.dataTransfer.effectAllowed = 'copyMove';
    e.dataTransfer.setData('text/plain', dragged.map(p => cfg.media + '/' + p).join('\n'));
    const ghost = document.createElement('div');
    ghost.className = 'mt-ghost';
    ghost.textContent = dragged.length === 1 ? baseName(dragged[0]) : cfg.items.replace('%d', dragged.length);
    root.append(ghost);
    e.dataTransfer.setDragImage(ghost, -12, -4);
    setTimeout(() => { ghost.remove(); selected().forEach(i => i.classList.add('dragging')); });
});
addEventListener('dragend', () => { dragged = null; clearDrop(); $$('.dragging').forEach(i => i.classList.remove('dragging')); });

async function dropItems(paths, dir, copy) {
    const act = copy ? 'copy' : 'move';
    $('#mt-center').classList.add('htmx-request');
    const answer = await change(act, paths, { dir });
    $('#mt-center').classList.remove('htmx-request');
    if (!answer || answer.ok) return;
    if (answer.used) ask(act, paths, answer, dir);
    else toast(answer.message, 'error', 8000);
}

/* ── Uploads: pieces of cfg.chunk bytes, two files at a time ──────────────── */

const queue = [], tray = $('#mt-up');
let running = 0, reading = 0, stop = new AbortController(), trayTimer, batch;

const idle = () => !running && !reading && !queue.length;

/** Show the tray; empty, if nothing was on its way. */
function openTray() {
    clearTimeout(trayTimer);
    if (idle()) {
        $('ul', tray).replaceChildren();
        stop = new AbortController();
        batch = { total: 0, ended: 0, made: [], replaced: [], old: [] };     // made, old (keys): for undoing it in one step
    }
    tray.hidden = false;
}
function addRow(name) {
    const row = document.createElement('li');
    row.innerHTML = '<div><span></span><span></span></div><progress max="1" value="0"></progress>';
    $('span', row).textContent = name;
    $('ul', tray).prepend(row);
    return row;
}

/** @param {Array} list  files, or { url, name } for what the server fetches */
async function upload(list, dir) {
    if (!list.length) return;
    const quiet = idle();
    openTray();
    tray.hidden = quiet;                      // there may be nothing to upload in the end
    const jobs = list.map(file => ({ file, dir }));
    reading++;
    const left = await sameNames(jobs.filter(j => !j.file.url), dir).catch(() => []);     // no answer: nothing is replaced
    reading--;
    const go = jobs.filter(j => j.file.url || left.includes(j));
    if (!go.length && idle() && !batch.total) return;
    tray.hidden = false;
    queue.push(...go);
    batch.total += go.length;
    next();
}

/* A file with this name is there already: replace it, keep both, or skip */

const same = $('#mt-same');
let asked = Promise.resolve();                // one question at a time

/** Mark the jobs that replace a file; returns those that are left. */
async function sameNames(jobs, dir) {
    if (!jobs.length) return jobs;
    let answer = null;
    try { answer = await post({ do: 'taken', dir, names: JSON.stringify(jobs.map(j => j.file.name)) }, { signal: stop.signal }); } catch { return stop.signal.aborted ? [] : jobs; }
    const taken = answer?.taken ?? {}, seen = new Set();
    // two of them may get the same name: only the first replaces, the others get a number
    const list = jobs.filter(j => Object.hasOwn(taken, j.file.name) && !seen.has(taken[j.file.name].path) && seen.add(taken[j.file.name].path));
    if (!list.length) return jobs;
    let choice = cfg.askReplace ? '' : 'replace', skip = [];
    const work = async () => {
        for (const [i, j] of list.entries()) {
            const one = choice || await askSame(j.file, taken[j.file.name], list.length - i - 1);
            if (one.all) choice = one.do;
            const what = one.do ?? one;
            if (what === 'replace') j.replace = true; else if (what === 'skip') skip.push(j);
        }
    };
    await (asked = asked.then(work));
    return jobs.filter(j => !skip.includes(j));
}
/** @returns {Promise<{do: string, all: boolean}>} closing the dialog skips them all */
function askSame(file, old, others) {
    const all = $('input', same), facts = $$('dd', same);
    const say = (size, time) => {
        const unit = size < 1048576 ? ['kilobyte', 1024] : ['megabyte', 1048576], lang = document.documentElement.lang || undefined;
        return new Intl.NumberFormat(lang, { style: 'unit', unit: unit[0], maximumFractionDigits: 1 }).format(Math.max(.1, size / unit[1]))
            + ' · ' + new Date(time).toLocaleString(lang, { dateStyle: 'medium', timeStyle: 'short' });
    };
    $('b', same).textContent = baseName(old.path);
    facts[0].textContent = say(old.size, old.time * 1000);
    facts[1].textContent = say(file.size, file.lastModified);
    all.checked = false;
    all.parentNode.hidden = !others;
    $('span', all.parentNode).textContent = $('span', all.parentNode).dataset.text.replace('%d', others);
    return new Promise(done => {
        const end = answer => { same.removeEventListener('click', click); same.removeEventListener('close', closed); same.close(); done(answer); };
        const click = e => { const b = e.target.closest('[data-same]'); if (b) end({ do: b.dataset.same, all: all.checked }); };
        const closed = () => end({ do: 'skip', all: true });
        same.addEventListener('click', click);
        same.addEventListener('close', closed);
        same.showModal();
        $('.primary', same).focus();
    });
}
function failed(row, text) {
    row.className = 'bad';
    $('span + span', row).textContent = text;
}
function next() {
    while (running < 2 && queue.length) {
        running++;
        const job = queue.shift();
        send(job, addRow(job.file.name)).finally(() => { running--; batch.ended++; next(); });
    }
    const head = $('header span', tray);
    if (!idle()) { head.textContent = cfg.sending + (batch.total > 1 ? ` (${batch.ended + 1}/${batch.total})` : ''); return; }
    head.textContent = stop.signal.aborted ? cfg.stopped : cfg.sent;
    const bad = $$('.bad', tray);
    if (bad.length) $('ul', tray).prepend(...bad); else trayTimer = setTimeout(() => { tray.hidden = true; }, 3000);
    const all = [...batch.made, ...batch.replaced], n = batch.replaced.length;
    const text = `${n && n === all.length ? cfg.replaced : cfg.uploaded}: ${all.length === 1 ? baseName(all[0]) : cfg.items.replace('%d', all.length)}`;
    const last = did(text, { made: batch.made, send: reverting(batch.old) });
    if (n && last) toast(text, 'success', 3000, last);
    batch.made = []; batch.replaced = []; batch.old = [];
    refresh();
}

/* Whole folders: the server creates them first, then the files go into them. */

const LITTER = /^(\.DS_Store|\._.*|Thumbs\.db|desktop\.ini|__MACOSX)$/i;    // left behind by the system

/** Everything in a dropped folder, as { dirs, files: [{ path, file }], hidden }. */
async function walk(entry, tree, path = entry.name) {
    if (stop.signal.aborted || LITTER.test(entry.name)) return;
    if (entry.name.startsWith('.')) { tree.hidden.push(path); return; }
    if (entry.isFile) { tree.files.push({ path, file: await new Promise((ok, no) => entry.file(ok, no)) }); return; }
    tree.dirs.push(path);
    const reader = entry.createReader();
    for (;;) {                                // hands out a hundred at a time
        const some = await new Promise((ok, no) => reader.readEntries(ok, no));
        if (!some.length) return;
        for (const inner of some) await walk(inner, tree, path + '/' + inner.name);
    }
}
/** The same for the files of <input webkitdirectory>, which knows no empty folders. */
function sort(list) {
    const tree = { dirs: [], files: [], hidden: [] }, dirs = new Set();
    for (const file of list) {
        const path = file.webkitRelativePath, parts = path.split('/');
        if (parts.some(p => LITTER.test(p))) continue;
        if (parts.some(p => p.startsWith('.'))) { tree.hidden.push(path); continue; }
        for (let i = 1; i < parts.length; i++) dirs.add(parts.slice(0, i).join('/'));
        tree.files.push({ path, file });
    }
    tree.dirs = [...dirs];
    return tree;
}
/** @param {function} read  resolves to such a tree */
async function uploadFolders(name, read, dir) {
    openTray();
    reading++;
    const row = addRow(name), signal = stop.signal;
    $('progress', row).removeAttribute('value');
    $('span + span', row).textContent = cfg.reading;
    try {
        const tree = await read();
        tree.hidden.forEach(path => failed(addRow(path), cfg.hidden));
        if (signal.aborted) return failed(row, cfg.stopped);
        if (!tree.dirs.length) return row.remove();
        const answer = await post({ do: 'folders', dir, paths: JSON.stringify(tree.dirs) }, { signal });
        if (!answer?.ok) return failed(row, answer?.message ?? cfg.failed);
        for (const top of tree.dirs.filter(d => !d.includes('/'))) {
            batch.made.push(answer.folders[top]);
            point(answer.folders[top]);
        }
        tree.files.forEach(({ path, file }) => queue.push({ file, dir: answer.folders[parentOf(path)], inside: true }));
        batch.total += tree.files.length;
        row.remove();
    } catch {
        failed(row, signal.aborted ? cfg.stopped : cfg.failed);
    } finally {
        reading--;
        next();
    }
}

async function send({ file, dir, inside, replace }, row) {
    const arrived = path => {
        if (inside) return;                   // the folder stands for it
        batch.made.push(path);
        point(path);
    };
    if (file.url) return fetchUrl(file.url, dir, row, arrived);
    const id = Array.from(crypto.getRandomValues(new Uint8Array(12)), b => b.toString(16).padStart(2, '0')).join('');
    const signal = stop.signal, state = $('span + span', row), bar = $('progress', row);
    const show = bytes => {
        bar.value = file.size ? Math.min(1, bytes / file.size) : 1;
        state.textContent = Math.floor(bar.value * 100) + ' %';
    };
    let offset = 0, tries = 0;
    show(0);
    while (true) {
        let answer;
        try {
            const chunk = file.slice(offset, offset + cfg.chunk);
            answer = await post({ do: 'upload', dir, name: file.name, id, offset, total: file.size, chunk, ...(replace && { replace: 1 }) }, { signal, progress: n => show(offset + Math.min(n, chunk.size)) });
        } catch (e) {
            if (signal.aborted) return failed(row, cfg.stopped);
            if (++tries > 3) return failed(row, cfg.failed);
            await new Promise(r => setTimeout(r, 1000 * tries));      // the connection may be back
            if (signal.aborted) return failed(row, cfg.stopped);
            continue;
        }
        if (!answer) { stopUpload(); return failed(row, cfg.failed); }   // logged out: the others would fail too
        if (!answer.ok) return failed(row, answer.message);
        if (answer.path) {
            show(file.size);
            state.textContent = answer.replaced ? cfg.replaced : cfg.ready;
            if (answer.replaced) {
                batch.replaced.push(answer.path);
                if (answer.trash) batch.old.push(answer.trash);
                point(answer.path);
            } else arrived(answer.path);
            if ($('ul', tray).childElementCount > 100) row.remove();
            return;
        }
        if (answer.offset > offset) tries = 0; else if (++tries > 3) return failed(row, cfg.failed);
        offset = answer.offset;
    }
}
function stopUpload() {
    if (idle()) { tray.hidden = true; return; }
    const left = queue.splice(0);
    if (left.length) failed(addRow(left.length === 1 ? left[0].file.name : cfg.items.replace('%d', left.length)), cfg.stopped);
    stop.abort();
}
addEventListener('beforeunload', e => { if (!idle()) e.preventDefault(); });

/* Files the server fetches from an internet address */
async function fetchUrl(url, dir, row, arrived) {
    const signal = stop.signal;
    $('progress', row).removeAttribute('value');           // nobody knows how far it is
    $('span + span', row).textContent = cfg.fetching;
    const answer = await post({ do: 'url', url, dir }, { signal }).catch(() => ({ ok: false, message: signal.aborted ? cfg.stopped : cfg.failed }));
    if (!answer?.ok) return failed(row, answer?.message ?? cfg.failed);
    $('progress', row).value = 1;
    $('span', row).textContent = baseName(answer.path);
    $('span + span', row).textContent = cfg.ready;
    arrived(answer.path);
}
const urls = $('#mt-url');
function askUrl() {
    const note = $('#mt-url-note');
    note.className = '';
    note.textContent = note.dataset.text.replace('%s', () => folderName(field.dir.value));
    urls.showModal();
    $('textarea', urls).focus();
}
$('form', urls ?? document.createElement('i'))?.addEventListener('submit', e => {
    e.preventDefault();
    const list = $('textarea', urls).value.split(/\s+/).filter(Boolean);
    if (!list.length || list.some(u => !/^https?:\/\/[^/]/i.test(u))) {
        $('#mt-url-note').className = 'bad';
        $('#mt-url-note').textContent = cfg.badUrl;
        $('textarea', urls).focus();
        return;
    }
    $('textarea', urls).value = '';
    urls.close();
    upload(list.map(url => ({ url, name: url.replace(/^https?:\/\//i, '') })), field.dir.value);
});

$('#mt-pick').addEventListener('change', e => { upload([...e.target.files], field.dir.value); e.target.value = ''; });
$('#mt-pick-dir').addEventListener('change', e => {
    const tree = sort([...e.target.files]);
    if (tree.dirs.length) uploadFolders(tree.dirs[0], async () => tree, field.dir.value);
    e.target.value = '';
});

/* Drop files on the middle (this folder) or on a folder, in the tree or not. */
const hasFiles = e => !dragged && [...(e.dataTransfer?.types || [])].includes('Files');
let over = null, openTimer;

function dropTarget(e) {
    const node = e.target.closest?.('.mt-node'), item = e.target.closest?.('.mt-item[data-dir]');
    if (dragged) {
        const at = node ?? item, dir = node?.dataset.node ?? item?.dataset.p;
        const target = $$('#mt-tree .mt-node').find(n => n.dataset.node === dir);
        return at ? { mark: at, dir, ok: fits(target, dragged, wantsCopy(e)) } : null;
    }
    if (node) return { mark: node, dir: node.dataset.node, ok: 'upload' in node.dataset };
    if (item) {
        const twin = $$('.mt-node').find(n => n.dataset.node === item.dataset.p);
        return { mark: item, dir: item.dataset.p, ok: !!twin && 'upload' in twin.dataset };
    }
    return e.target.closest?.('#mt-center') ? { mark: null, dir: field.dir.value, ok: can('upload') } : null;
}
function clearDrop() {
    clearTimeout(openTimer);
    $$('.drop-ok, .drop-no', root).forEach(n => n.classList.remove('drop-ok', 'drop-no'));
    $('#mt-drop').hidden = true;
    over = null;
}
addEventListener('dragover', e => {
    if (!dragged && !hasFiles(e)) return;
    e.preventDefault();                       // next to the target the browser would open the file
    const t = $('dialog[open]') ? null : dropTarget(e);
    e.dataTransfer.dropEffect = !t?.ok ? 'none' : dragged && !wantsCopy(e) ? 'move' : 'copy';
    const key = t && t.ok + t.dir + (t.mark ? ' ' + t.mark.className.split(' ')[0] : '');
    if (key === over) return;
    clearDrop();
    over = key;
    if (!t) return;
    if (t.mark) {
        t.mark.classList.add(t.ok ? 'drop-ok' : 'drop-no');
        if (t.mark.matches('.mt-node')) openTimer = setTimeout(() => t.mark.classList.add('open'), 650);
    } else {
        const hint = $('#mt-drop');
        hint.hidden = false;
        hint.classList.toggle('no', !t.ok);
        $('i', hint).className = 'mi mi-' + (t.ok ? 'cloud-upload' : 'lock');
        $('span', hint).textContent = t.ok ? cfg.drop.replace('%s', folderName(t.dir)) : cfg.dropNo;
    }
});
addEventListener('dragleave', e => { if (!e.relatedTarget) clearDrop(); });
addEventListener('drop', e => {
    if (!dragged && !hasFiles(e)) return;
    e.preventDefault();
    const t = $('dialog[open]') ? null : dropTarget(e), mine = dragged, copy = !!mine && wantsCopy(e);
    clearDrop();
    dragged = null;
    if (!t?.ok) return;
    if (mine) { dropItems(mine, t.dir, copy); return; }
    // a folder arrives as a file that cannot be read; all of this is gone after the event
    const entries = [...e.dataTransfer.items].filter(i => i.kind === 'file').map(i => i.webkitGetAsEntry?.());
    upload([...e.dataTransfer.files].filter((f, i) => !entries[i]?.isDirectory), t.dir);
    const dirs = entries.filter(i => i?.isDirectory);
    if (dirs.length) {
        uploadFolders(dirs.length === 1 ? dirs[0].name : cfg.items.replace('%d', dirs.length), async () => {
            const tree = { dirs: [], files: [], hidden: [] };
            for (const dir of dirs) await walk(dir, tree);
            return tree;
        }, t.dir);
    }
});

/* ── Trash ────────────────────────────────────────────────────────────────── */

const bin = $('#mt-trash');
let sure = false;                             // the second click deletes

const inBin = ticked => $$(`#mt-trash-list li input${ticked ? ':checked' : ''}`).map(i => i.value);

function openTrash() {
    $('#mt-trash-list').innerHTML = '<span class="cp-spinner"></span>';
    ticked();
    bin.showModal();
    loadTrash();
}
const loadTrash = () => htmx.ajax('GET', cfg.browse + '?part=trash', { source: '#mt-trash-list', target: '#mt-trash-list', swap: 'innerHTML' }).then(ticked);

/** The buttons follow what is ticked. */
function ticked() {
    const all = inBin(), on = inBin(true), b = $('[data-act=purge]', bin), every = $('[data-all]', bin);
    sure = false;
    b.classList.remove('danger');
    b.disabled = !all.length;
    b.textContent = on.length ? cfg.purge.replace('%d', on.length) : cfg.empty;
    $('[type=submit]', bin).disabled = !on.length;
    $('#mt-trash-note').textContent = '';
    if (every) Object.assign(every, { checked: on.length === all.length, indeterminate: on.length > 0 && on.length < all.length });
}
/** In parts: PHP takes no more than 1000 fields at once. */
async function sendKeys(act, keys) {
    const sum = { paths: [], messages: new Set() };
    for (let i = 0; i < keys.length; i += 500) {
        const answer = await post({ do: act, keys: keys.slice(i, i + 500) }).catch(() => ({ ok: false, message: cfg.failed }));
        if (!answer) break;
        sum.paths.push(...answer.paths ?? []);
        if (answer.message) sum.messages.add(answer.message);
    }
    steps.filter(s => s.send?.keys?.some(k => keys.includes(k))).forEach(forget);
    if (sum.paths.length) {
        const what = act === 'purge' || sum.paths.length > 1 ? cfg.items.replace('%d', sum.paths.length) : sum.paths[0];
        toast(`${act === 'purge' ? cfg.purged : cfg.restored}: ${what}`, 'success', 4000);
    }
    if (sum.messages.size) toast([...sum.messages].join('\n'), 'error', 8000);
    return sum.paths;
}
async function purge() {
    const on = inBin(true), keys = on.length ? on : inBin();
    if (!sure) {
        sure = true;
        $('#mt-trash-note').textContent = cfg.purgeAsk;
        $('[data-act=purge]', bin).classList.add('danger');
        return;
    }
    $('[data-act=purge]', bin).disabled = true;
    await sendKeys('purge', keys);
    loadTrash();
}
bin?.addEventListener('change', e => {
    if ('all' in e.target.dataset) $$('#mt-trash-list li input').forEach(i => { i.checked = e.target.checked; });
    ticked();
});
$('form', bin ?? document.createElement('i'))?.addEventListener('submit', async e => {
    e.preventDefault();
    const b = $('[type=submit]', bin);
    if (b.disabled) return;
    b.disabled = true;
    const paths = await sendKeys('restore', inBin(true));
    if (!paths.length) { loadTrash(); return; }
    paths.forEach(point);
    bin.close();
    refresh();
});

/* ── Preview size, height ────────────────────────────────────────────────────── */

for (const name of ['tile', 'row']) {          // tiles, previews in the list
    $('#mt-' + name).addEventListener('input', e => root.style.setProperty('--' + name, e.target.value + 'px'));
    $('#mt-' + name).addEventListener('change', savePrefs);
}

/* fill the window, whatever the theme puts above */
function fit() {
    if (cfg.pick) return;
    const top = $('#mt-app').getBoundingClientRect().top + scrollY;
    root.style.setProperty('--mt-h', Math.max(440, innerHeight - top - 70) + 'px');
}
addEventListener('resize', () => { fit(); drawDetails(); drawTree(); });
fit(); drawTree();
shown();
if (cfg.select) {
    const el = items().find(e => e.dataset.p === cfg.select);
    if (el) { select(el); el.scrollIntoView({ block: 'center' }); }
}
if (cfg.pick) files().focus({ focusVisible: false });
})();
