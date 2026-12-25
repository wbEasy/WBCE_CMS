/**
 * MediaUploader.js — the upload field of a MediaUploadArea (PHP), which renders
 * the element and explains the options.
 *
 * Shows the images as tiles with a hidden input each, so the form posts their
 * paths, in the order of the tiles: drag them, or use the arrow keys on the grip.
 * A single image (max 1) is a row instead: name, thumbnail, edit, remove. Once it is
 * removed, the button to choose one is back; a file dropped on the row replaces it.
 * A click on an image opens it in the litebox; with the option "preview" it is
 * shown larger at the mouse pointer, too.
 * New images are sent in pieces to upload.php, two at a time.
 * If the area keeps originals, an image can be edited: the media library's editor
 * (media-edit.js) opens with the original, edit.php saves the result as the image.
 *
 *   WbceMediaUploader.scan(container)   areas that came into the page later
 *
 * After every change the area fires "change" (bubbles).
 */
window.WbceMediaUploader ??= (() => {
'use strict';

const wait = ms => new Promise(r => setTimeout(r, ms));
const busy = new Set();                       // areas that are uploading
let editor = null, editing = null;            // one dialog for all areas; who gets what it saves

/** Put the dialog into the page, outside of any form: it has one itself. */
function makeEditor({ html, cfg }) {
    const box = document.createElement('div');
    box.className = 'mt';
    box.innerHTML = html;
    document.body.append(box);
    const dialog = box.querySelector('dialog');
    dialog.addEventListener('click', e => { if (e.target.closest('[data-act=close]')) dialog.close(); });
    editor = window.WbceMediaEditor(dialog, cfg, (path, data) => editing(path, data));
}

function start(root) {
    if (root.wmu) return;
    root.wmu = true;
    const cfg = JSON.parse(root.dataset.mediaUploader);
    if (cfg.names || cfg.texts) root.classList.add('wmu-fields');
    const list = root.querySelector('.wmu-list'), drop = root.querySelector('.wmu-drop'), say = root.querySelector('.wmu-say');
    const pick = drop?.querySelector('input');
    const single = cfg.max === 1, queue = [];
    let running = 0, patience = null;         // the hint to wait

    root.classList.toggle('wmu-one', single);
    const tiles = () => [...list.children].filter(li => !li.matches('.wmu-gap'));

    /** Let the tiles slide to where "change" puts them. */
    function slide(change) {
        const from = tiles().filter(li => !li.matches('.drag')).map(li => [li, li.getBoundingClientRect()]);
        change();
        from.forEach(([li]) => li.getAnimations().forEach(a => a.cancel()));
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        for (const [li, old] of from) {
            const now = li.getBoundingClientRect(), x = old.left - now.left, y = old.top - now.top;
            if (li.isConnected && (x || y)) li.animate([{ transform: `translate(${x}px, ${y}px)` }, {}], { duration: 200, easing: 'ease-out' });
        }
    }
    function show(li) {
        const all = [...list.querySelectorAll('.wmu-pic a')];
        litebox.open(all.map(a => ({ href: a.href, title: a.title })), all.indexOf(li.querySelector('.wmu-pic a')), { showTranspBg: true });
    }

    /** One path, or for an empty single field '' so that the form says so. */
    function sync() {
        root.querySelector(':scope > input')?.remove();
        if (single && !list.querySelector('input')) root.append(hidden(''));
        root.classList.toggle('wmu-full', tiles().length >= cfg.max);
    }
    function hidden(value, name = cfg.name) {
        const input = document.createElement('input');
        Object.assign(input, { type: 'hidden', name, value });
        return input;
    }
    function field(name, value, label) {
        const input = hidden(value, name);
        Object.assign(input, { type: 'text', defaultValue: value, title: label });
        input.setAttribute('aria-label', label);
        // Enter would send the whole form
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); input.blur(); }
        });
        return input;
    }
    function button(kind, label, name) {
        const b = document.createElement('button');
        Object.assign(b, { type: 'button', className: kind, title: label.replace('%s', () => name) });
        b.setAttribute('aria-label', b.title);
        return b;
    }
    function changed() {
        sync();
        root.dispatchEvent(new Event('change', { bubbles: true }));
    }
    function tell(text, name = '') {
        const li = document.createElement('li');
        li.textContent = (name ? name + ': ' : '') + text;
        say.append(li);
        return li;
    }

    /** Turn a tile into that of a saved image. */
    function fill(li, file) {
        const img = new Image(), name = file.path.split('/').pop(), dot = name.lastIndexOf('.');
        const pic = document.createElement('div'), link = document.createElement('a');
        Object.assign(img, { src: file.url, alt: name, loading: 'lazy', draggable: false });
        Object.assign(link, { href: file.url, title: name, target: '_blank', draggable: false });
        if (cfg.preview) link.dataset.preview = '';
        link.addEventListener('click', e => {
            if (e.ctrlKey || e.metaKey || e.shiftKey || !window.litebox) return;
            e.preventDefault();
            show(li);
        });
        li.className = '';
        pic.className = 'wmu-pic';
        link.append(img);
        pic.append(link);
        li.replaceChildren(pic, hidden(file.path));
        const plain = document.createElement('span');
        plain.textContent = name;
        if (single && !(cfg.url && cfg.names)) li.prepend(plain);
        if (!cfg.url) {                       // may look, not change
            if (cfg.texts) {
                const text = document.createElement('span');
                text.textContent = file.text;
                li.append(hidden(file.text, cfg.texts), text);
            }
            return;
        }
        if (cfg.names) {
            const row = document.createElement('label'), end = document.createElement('span');
            end.textContent = name.slice(dot);
            row.append(field(cfg.names, name.slice(0, dot), cfg.text.rename), end);
            if (single) li.prepend(row); else li.append(row);
        }
        const x = button('wmu-x', cfg.text.remove, name);
        let tool = null;                      // the icons are in the stylesheet
        if (file.edit && cfg.editor && window.WbceMediaEditor) {
            tool = button('wmu-edit', cfg.text.edit, name);
            tool.addEventListener('click', () => edit(file, tool, url => { img.src = link.href = url; }));
        }
        (single ? li : pic).append(...tool ? [tool] : [], x);
        if (!single) sortable(li, link, pic);
        if (cfg.texts) {
            const text = field(cfg.texts, file.text ?? '', cfg.text.caption);
            text.placeholder = cfg.text.caption;
            text.maxLength = cfg.length;
            li.append(text);
        }
        x.addEventListener('click', () => {
            const next = li.nextElementSibling ?? li.previousElementSibling;
            slide(() => li.remove());
            changed();
            (next?.querySelector('.wmu-x') ?? pick).focus();
        });
    }

    /** Open the original in the editor; what it saves is the image, under its old name. */
    async function edit(file, tool, saved) {
        const name = file.path.split('/').pop();
        const ask = data => post({ key: cfg.key, path: file.path, ...data }, null, cfg.editor)
            .catch(() => ({ ok: false, message: cfg.text.noEdit }));
        tool.disabled = true;
        const answer = await ask({ do: 'open', dialog: editor ? '' : 1 });
        tool.disabled = false;
        if (window.WbceSession?.isDenied(answer)) return;
        say.replaceChildren();
        if (!answer.ok) { tell(answer.message, name); return; }
        if (!editor) makeEditor(answer);
        editing = async (path, data) => {
            const done = await ask({ do: 'save', width: data.width, height: data.height, steps: data.steps });
            if (window.WbceSession?.isDenied(done)) return { ok: false, message: cfg.text.noEdit };
            if (done.ok) saved(done.url);
            return done;
        };
        editor(file.path, answer.url, answer);
    }

    /**
     * The dragged tile floats under the pointer. A placeholder marks where it
     * will land, and the other tiles slide aside. Escape puts it back.
     */
    function sortable(li, link, pic) {
        const grip = button('wmu-grip', cfg.text.move, link.title);
        pic.append(grip);
        const begin = e => {
            // a finger on the image scrolls the page; only the grip drags then
            if (e.button || tiles().length < 2 || (e.currentTarget === link && e.pointerType !== 'mouse')) return;
            const from = e.currentTarget, start = li.getBoundingClientRect(), before = tiles().indexOf(li);
            const grab = { x: e.clientX - start.left, y: e.clientY - start.top };
            const gap = document.createElement('li');
            let at = e, frame = 0;
            gap.className = 'wmu-gap';

            const place = () => {
                const box = list.getBoundingClientRect();
                const x = at.clientX - box.left - grab.x, y = at.clientY - box.top - grab.y;
                li.style.transform = `translate(${x}px, ${y}px) scale(1.04)`;
                // the nearest place wins; offset* leaves running animations out
                const far = el => Math.hypot(el.offsetLeft - x, el.offsetTop - y);
                const near = [...tiles().filter(tile => tile !== li), gap].reduce((a, b) => far(b) < far(a) ? b : a);
                if (near === gap) return;
                const down = gap.compareDocumentPosition(near) & Node.DOCUMENT_POSITION_FOLLOWING;
                slide(() => down ? near.after(gap) : near.before(gap));
            };
            const scroll = () => {            // at the edges of the window
                const y = at.clientY, by = y < 100 ? y - 100 : Math.max(0, y - innerHeight + 60);
                if (by) { scrollBy(0, by / 6); place(); }
                frame = requestAnimationFrame(scroll);
            };
            const move = e => {
                at = e;
                if (!gap.isConnected) {
                    if (Math.hypot(e.clientX - start.left - grab.x, e.clientY - start.top - grab.y) < 5) return;
                    gap.style.height = start.height + 'px';
                    li.style.width = start.width + 'px';
                    li.classList.add('drag');
                    li.after(gap);
                    frame = requestAnimationFrame(scroll);
                }
                place();
            };
            const key = e => {
                if (e.key !== 'Escape' || !gap.isConnected) return;
                e.preventDefault();
                e.stopPropagation();
                slide(() => list.insertBefore(gap, tiles().filter(tile => tile !== li)[before] ?? null));
                end();
            };
            const end = () => {
                from.removeEventListener('pointermove', move);
                from.removeEventListener('lostpointercapture', end);
                removeEventListener('keydown', key, true);
                cancelAnimationFrame(frame);
                if (!gap.isConnected) return;
                // the click that follows is none
                const stop = e => { e.preventDefault(); e.stopPropagation(); };
                addEventListener('click', stop, true);
                setTimeout(() => removeEventListener('click', stop, true));
                const focus = li.contains(document.activeElement) && document.activeElement;
                li.classList.replace('drag', 'drop');
                slide(() => {
                    gap.replaceWith(li);
                    li.style.transform = li.style.width = '';
                });
                Promise.allSettled(li.getAnimations().map(a => a.finished)).then(() => li.classList.remove('drop'));
                if (focus) focus.focus({ preventScroll: true });
                if (tiles().indexOf(li) !== before) changed();
            };
            from.setPointerCapture(e.pointerId);
            from.addEventListener('pointermove', move);
            from.addEventListener('lostpointercapture', end);
            addEventListener('keydown', key, true);
        };
        link.addEventListener('pointerdown', begin);
        grip.addEventListener('pointerdown', begin);
        grip.addEventListener('keydown', e => {
            const other = { ArrowLeft: li.previousElementSibling, ArrowUp: li.previousElementSibling,
                ArrowRight: li.nextElementSibling, ArrowDown: li.nextElementSibling }[e.key];
            if (other === undefined) return;
            e.preventDefault();
            if (!other) return;
            // the neighbour moves, so this one keeps the focus
            slide(() => other === li.nextElementSibling ? li.before(other) : li.after(other));
            changed();
        });
    }

    function add(files) {
        if (!files.length) return;
        if (single && running) return;
        say.replaceChildren();
        patience = null;
        let room = single ? 1 : cfg.max - tiles().length;
        for (const file of files) {
            const ext = file.name.split('.').pop().toLowerCase().replace('jpeg', 'jpg');
            if (!cfg.types.includes(ext)) { tell(cfg.text.type, file.name); continue; }
            if (cfg.size && file.size > cfg.size) { tell(cfg.text.size, file.name); continue; }
            if (room-- < 1) { tell(cfg.text.full.replace('%d', cfg.max)); break; }
            const li = document.createElement('li');
            li.className = 'run';
            li.innerHTML = '<span></span><progress max="1" value="0"></progress>';
            li.firstChild.textContent = file.name;
            list.append(li);
            queue.push({ file, li });
        }
        next();
    }
    function next() {
        while (running < 2 && queue.length) {
            const { file, li } = queue.shift();
            running++;
            send(file, li.lastChild).then(saved => {
                if (single) [...list.children].forEach(old => old !== li && old.remove());
                fill(li, saved);
                if (!saved.converted) tell(cfg.text.changed, file.name);
                changed();
            }, error => {
                li.remove();
                if (error.message) tell(error.message, file.name);
            }).finally(() => { running--; next(); });
        }
        root.classList.toggle('wmu-busy', running > 0);
        busy[running ? 'add' : 'delete'](root);
        if (!running) { patience?.remove(); patience = null; }
        sync();
    }

    /** Resolves to {path, url, converted, edit}; rejects with a text for the user, '' if the backend's notice is showing. */
    async function send(file, bar) {
        const id = Array.from(crypto.getRandomValues(new Uint8Array(12)), b => b.toString(16).padStart(2, '0')).join('');
        let offset = 0, tries = 0;
        while (true) {
            const chunk = file.slice(offset, offset + cfg.chunk);
            let answer;
            try {
                answer = await post({ key: cfg.key, name: file.name, id, offset, total: file.size, chunk },
                    n => { bar.value = file.size ? Math.min(1, (offset + Math.min(n, chunk.size)) / file.size) : 1; });
            } catch {
                if (++tries > 3) throw new Error(cfg.text.failed);
                await wait(1000 * tries);     // the connection may be back
                continue;
            }
            if (window.WbceSession?.isDenied(answer)) throw new Error('');
            if (!answer.ok) throw new Error(answer.message || cfg.text.failed);
            if (answer.path) return answer;
            if (answer.offset > offset) tries = 0; else if (++tries > 3) throw new Error(cfg.text.failed);
            offset = answer.offset;
        }
    }
    function post(data, progress, url = cfg.url) {
        const body = new FormData(), at = cfg.token.indexOf('=');
        body.append(cfg.token.slice(0, at), cfg.token.slice(at + 1));
        for (const [k, v] of Object.entries(data)) body.append(k, v);
        return new Promise((resolve, reject) => {
            const x = new XMLHttpRequest();   // fetch() cannot report upload progress
            x.open('POST', url);
            x.setRequestHeader('X-Requested-With', 'fetch');
            x.responseType = 'json';
            x.onload = () => x.response ? resolve(x.response) : reject(new Error('answer'));
            x.onerror = () => reject(new Error('network'));
            if (progress) x.upload.onprogress = e => progress(e.loaded);
            x.send(body);
        });
    }

    list.replaceChildren();                   // the inputs for a page without script
    for (const file of cfg.files) {
        const li = document.createElement('li');
        fill(li, file);
        list.append(li);
    }
    sync();
    if (!cfg.url) return;

    // the file input has no name, and its own "change" is not one of the form
    pick.addEventListener('change', e => { e.stopPropagation(); add([...pick.files]); pick.value = ''; });
    let depth = 0;
    const over = on => root.classList.toggle('wmu-over', on);
    const files = e => e.dataTransfer?.types.includes('Files');
    root.addEventListener('dragenter', e => { if (files(e)) { depth++; over(true); } });
    root.addEventListener('dragleave', e => { if (files(e) && --depth < 1) { depth = 0; over(false); } });
    root.addEventListener('dragover', e => { if (files(e)) { e.preventDefault(); e.dataTransfer.dropEffect = 'copy'; } });
    root.addEventListener('drop', e => { if (files(e)) { e.preventDefault(); depth = 0; over(false); add([...e.dataTransfer.files]); } });
    root.wmuWait = () => { patience ??= tell(cfg.text.wait); root.scrollIntoView({ block: 'nearest' }); };
}

// A form that is sent too early would lose the images still on their way
addEventListener('submit', e => {
    const root = [...busy].find(area => e.target.contains(area));
    if (!root) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    root.wmuWait();
}, true);
addEventListener('beforeunload', e => {
    if ([...busy].some(area => area.isConnected)) e.preventDefault();
});

const scan = (box = document) => box.querySelectorAll('[data-media-uploader]').forEach(start);
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => scan()); else scan();
document.addEventListener('htmx:load', e => { if (e.target.matches?.('[data-media-uploader]')) start(e.target); scan(e.target); });

return { scan };
})();
