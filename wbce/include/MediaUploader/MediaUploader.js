/**
 * MediaUploader.js — the upload field of a MediaUploadArea (PHP), which renders
 * the element and explains the options.
 *
 * Shows the images as tiles with a hidden input each, so the form posts their
 * paths. New images are sent in pieces to upload.php, two at a time.
 *
 *   WbceMediaUploader.scan(container)   areas that came into the page later
 *
 * After every change the area fires "change" (bubbles).
 */
window.WbceMediaUploader ??= (() => {
'use strict';

const wait = ms => new Promise(r => setTimeout(r, ms));
const busy = new Set();                       // areas that are uploading

function start(root) {
    if (root.wmu) return;
    root.wmu = true;
    const cfg = JSON.parse(root.dataset.mediaUploader);
    const list = root.querySelector('.wmu-list'), drop = root.querySelector('.wmu-drop'), say = root.querySelector('.wmu-say');
    const pick = drop?.querySelector('input');
    const single = cfg.max === 1, queue = [];
    let running = 0, patience = null;         // the hint to wait

    const tiles = () => list.children;

    /** One path, or for an empty single field '' so that the form says so. */
    function sync() {
        root.querySelector(':scope > input')?.remove();
        if (single && !list.querySelector('input')) root.append(hidden(''));
        root.classList.toggle('wmu-full', !single && tiles().length >= cfg.max);
    }
    function hidden(value) {
        const input = document.createElement('input');
        Object.assign(input, { type: 'hidden', name: cfg.name, value });
        return input;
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
        const img = new Image(), name = file.path.split('/').pop();
        Object.assign(img, { src: file.url, alt: name, title: name, loading: 'lazy' });
        li.className = '';
        li.replaceChildren(img, hidden(file.path));
        if (!cfg.url) return;                 // may look, not change
        const x = document.createElement('button');
        x.type = 'button';
        x.textContent = '×';
        x.title = cfg.text.remove.replace('%s', () => name);
        x.setAttribute('aria-label', x.title);
        x.addEventListener('click', () => {
            const next = li.nextElementSibling ?? li.previousElementSibling;
            li.remove();
            changed();
            (next?.querySelector('button') ?? pick).focus();
        });
        li.append(x);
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

    /** Resolves to {path, url, converted}; rejects with a text for the user, '' if the backend's notice is showing. */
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
    function post(data, progress) {
        const body = new FormData(), at = cfg.token.indexOf('=');
        body.append(cfg.token.slice(0, at), cfg.token.slice(at + 1));
        for (const [k, v] of Object.entries(data)) body.append(k, v);
        return new Promise((resolve, reject) => {
            const x = new XMLHttpRequest();   // fetch() cannot report upload progress
            x.open('POST', cfg.url);
            x.setRequestHeader('X-Requested-With', 'fetch');
            x.responseType = 'json';
            x.onload = () => x.response ? resolve(x.response) : reject(new Error('answer'));
            x.onerror = () => reject(new Error('network'));
            x.upload.onprogress = e => progress(e.loaded);
            x.send(body);
        });
    }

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
