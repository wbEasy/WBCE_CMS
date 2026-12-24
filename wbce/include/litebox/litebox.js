/*! litebox 2.3 | (c) 2026 Christian M. Stefan (https://www.wbEasy.de) | MIT License */
/*
 * A lightweight lightbox made to fit the needs of WBCE CMS, above all those of the new
 * media library. It can be used in the frontend just as well.
 *
 * Much of it is built so that moving on from the ageing jQuery Colorbox is easy: links
 * written for the Colorbox filter of WBCE, such as <a class="cb" rel="group1">, keep
 * working without a change. See README.md for what differs.
 *
 * MIT License
 * Copyright (c) 2026 Christian M. Stefan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */
(function () {
  var SEL = 'a.cb,a.colorbox,a.iframe,a.youtube,a.tp_editlink,a.itemz_editlink,a[rel~=cslide],a[rel~=cfade],a[rel~=csingle]';
  var FRAME = '.iframe,.youtube,.tp_editlink,.itemz_editlink';
  var de = /^de/i.test(document.documentElement.lang || navigator.language);
  var texts = de
    ? { play: 'Start/Stop', prev: 'Zurück', next: 'Weiter', tab: 'In neuem Tab öffnen', close: 'Schließen', in: 'Vergrößern', out: 'Verkleinern', range: 'Zoom', size: 'Eingepasst oder Originalgröße', error: 'Bild nicht gefunden', media: 'Diese Datei lässt sich hier nicht abspielen' }
    : { play: 'Start/Stop', prev: 'Previous', next: 'Next', tab: 'Open in a new tab', close: 'Close', in: 'Zoom in', out: 'Zoom out', range: 'Zoom', size: 'Fitted or original size', error: 'Image not found', media: 'This file cannot be played here' };
  var d, stage, source, busy, on = {}, set = [], own = [], i = 0, timer, playing, first, sx, sy, left, top, down, moved, tx = null, pinch = null, range, fit = 1,
    tip, over = null, title, wait, mx, my;

  function q(s) { return d.querySelector(s); }
  /** What a file is played with; the ending decides if the item does not say. */
  function player(a) {
    if (a.iframe) return '';
    if (a.type) return /^(video|audio)$/.test(a.type) ? a.type : '';
    return /\.(mp4|webm|m4v|mov|ogv)([?#]|$)/i.test(a.href) ? 'video' : /\.(mp3|wav|ogg|m4a|flac|aac)([?#]|$)/i.test(a.href) ? 'audio' : '';
  }
  function media() { return stage.querySelector('video,audio'); }
  /** Empty the stage; a player that is only removed would go on loading. */
  function clear() {
    var m = media();
    stage.textContent = '';
    if (m) { m.pause(); m.removeAttribute('src'); m.load(); }
  }
  function zoomed() { return stage.classList.contains('zoom'); }
  // rel values like nofollow or noopener do not make a group
  function group(a) {
    return (a.getAttribute('rel') || '').replace(/\b(nofollow|noopener|noreferrer|external)\b/g, '').trim();
  }

  function button(name) { return '<button type="button" class="lbx-' + name + '"><i class="lbx-i"></i></button>'; }

  function build() {
    d = document.createElement('dialog');
    d.id = 'litebox';
    d.tabIndex = -1;
    d.innerHTML = '<div class="lbx-stage"></div><div class="lbx-bar"><span class="lbx-title"></span>' +
      '<div class="lbx-nav">' + button('prev') + '<span class="lbx-count"></span>' + button('next') + button('play') + '</div>' +
      '<div class="lbx-tools"><div class="lbx-zoom">' + button('out') + '<input type="range" class="lbx-range" min="0" max="100" step="any" value="0">' +
      button('in') + '<button type="button" class="lbx-size"></button></div>' +
      '<a class="lbx-tab" target="_blank" rel="noopener"><i class="lbx-i"></i></a>' + button('close') + '</div></div>';
    ['play', 'prev', 'next', 'tab', 'close', 'in', 'out', 'range', 'size'].forEach(function (name) {
      var b = q('.lbx-' + name);
      b.title = texts[name];
      b.setAttribute('aria-label', texts[name]);
    });
    document.body.appendChild(d);
    stage = q('.lbx-stage');
    q('.lbx-close').onclick = close;
    q('.lbx-prev').onclick = function () { step(-1); };
    q('.lbx-next').onclick = function () { step(1); };
    q('.lbx-play').onclick = function () { playing = !playing; play(); };
    q('.lbx-in').onclick = function () { zoomBy(1.25); };
    q('.lbx-out').onclick = function () { zoomBy(.8); };
    q('.lbx-size').onclick = function () { zoomTo(zoomed() ? 0 : 1); };
    range = q('.lbx-range');
    range.oninput = function () { zoomTo(fit * Math.pow(Math.max(4, fit) / fit, range.value / 100)); };
    range.onpointerup = function () { d.focus(); };       // the arrow keys page again
    d.addEventListener('close', function () { if (!d.open) done(); });   // Esc
    d.addEventListener('keydown', function (e) {
      var by = { '+': 1.25, '=': 1.25, '-': .8, '0': 0 }[e.key];
      if (by !== undefined && (e.ctrlKey || e.metaKey) && !e.altKey && stage.querySelector('img')) {
        e.preventDefault();
        zoomBy(by);
      }
      var m = media();
      if (e.target === range || e.target === m) return;     // there the arrow keys wind
      if (e.key === ' ' && m && e.target === d) { e.preventDefault(); m.paused ? m.play() : m.pause(); }
      if (e.key === 'ArrowLeft') step(-1);
      if (e.key === 'ArrowRight') step(1);
    });
    d.addEventListener('wheel', function (e) {              // also what a touchpad sends for two fingers
      if (!(e.ctrlKey || e.metaKey) || !stage.querySelector('img')) return;
      e.preventDefault();
      zoomBy(Math.exp(-Math.max(-25, Math.min(25, e.deltaY * (e.deltaMode ? 33 : 1))) * .01), e.clientX, e.clientY);
    }, { passive: false });
    stage.addEventListener('pointerdown', function (e) {
      moved = false;
      if (e.pointerType !== 'mouse' || e.button) return;
      down = true; sx = e.clientX; sy = e.clientY; left = stage.scrollLeft; top = stage.scrollTop;
    });
    stage.addEventListener('pointermove', function (e) {
      if (!down || !zoomed()) return;
      if (Math.abs(e.clientX - sx) + Math.abs(e.clientY - sy) > 4) { moved = true; stage.classList.add('drag'); }
      stage.scrollLeft = left - e.clientX + sx;
      stage.scrollTop = top - e.clientY + sy;
    });
    stage.addEventListener('click', function (e) {
      if (moved) return;
      if (e.target === stage) close();
      else if (e.target.tagName === 'IMG') click(e);
    });
    stage.addEventListener('touchstart', function (e) {
      tx = e.touches.length === 1 && !zoomed() && e.target !== media() ? e.touches[0].clientX : null;
      var img = stage.querySelector('img');
      if (e.touches.length !== 2 || !img) return;
      e.preventDefault();
      pinch = { from: scale(img), wide: spread(e.touches) };
    }, { passive: false });
    stage.addEventListener('touchmove', function (e) {
      if (!pinch || e.touches.length !== 2) return;
      e.preventDefault();
      var a = e.touches[0], b = e.touches[1];
      zoomTo(pinch.from * spread(e.touches) / pinch.wide, (a.clientX + b.clientX) / 2, (a.clientY + b.clientY) / 2);
    }, { passive: false });
    stage.addEventListener('touchend', function (e) {
      if (!e.touches.length) pinch = null;
      if (tx === null) return;
      var dx = e.changedTouches[0].clientX - tx;
      if (Math.abs(dx) > 60) step(dx > 0 ? -1 : 1);
    });
    ['pointerup', 'pointercancel'].forEach(function (name) {
      addEventListener(name, function () { down = false; stage.classList.remove('drag'); });
    });
    addEventListener('resize', function () { check(); label(); });
  }

  function close() {
    if (!d || !d.open) return;
    d.close();
    done();                                               // the event comes late, a click may follow at once
  }
  function done() {
    if (!busy) return;
    busy = false;
    clearTimeout(timer);
    clear();
    document.documentElement.classList.remove('lbx-lock');
    if (on.close) on.close(set[i], i);
  }

  /** The buttons of this call, left of the one for a new tab. */
  function ownButtons() {
    d.querySelectorAll('.lbx-own').forEach(function (b) { b.remove(); });
    own = (on.buttons || []).map(function (def) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'lbx-own';
      b.title = def.title;
      b.setAttribute('aria-label', def.title);
      b.innerHTML = def.icon;
      b.onclick = function () { def.click(set[i], i); };
      q('.lbx-tools').insertBefore(b, q('.lbx-tab'));
      return { node: b, show: def.show };
    });
  }

  function check() {
    var img = stage.querySelector('img');
    if (img && !zoomed())
      img.classList.toggle('can', img.naturalWidth > img.clientWidth + 1 || img.naturalHeight > img.clientHeight + 1);
  }

  /** How large the image is shown; 1 = original size. */
  function scale(img) { return img.clientWidth / (img.naturalWidth || img.clientWidth); }

  /** Zoom so that the point x, y of the window stays where it is; without one, the middle. */
  function zoomTo(k, x, y) {
    var img = stage.querySelector('img');
    if (!img || !img.clientWidth) return;
    var at = stage.getBoundingClientRect(), old = img.getBoundingClientRect(), full = img.naturalWidth || old.width;
    if (x === undefined) { x = at.left + at.width / 2; y = at.top + at.height / 2; }
    stage.classList.remove('zoom');
    img.style.width = '';
    fit = scale(img);
    if (k > fit * 1.005) {
      stage.classList.add('zoom');
      img.style.width = Math.round(full * Math.min(k, Math.max(4, fit))) + 'px';
      clearTimeout(timer);
      var now = img.getBoundingClientRect();
      stage.scrollLeft += now.left + (x - old.left) / old.width * now.width - x;
      stage.scrollTop += now.top + (y - old.top) / old.height * now.height - y;
    } else { check(); play(); }
    label();
  }
  /** The percentage and the slider in the bar. */
  function label() {
    var img = stage.querySelector('img');
    if (!img || !img.clientWidth) return;
    var k = scale(img);
    if (!zoomed()) fit = k;
    var at = Math.max(0, Math.min(100, Math.log(k / fit) / Math.log(Math.max(4, fit * 1.01) / fit) * 100));
    q('.lbx-size').textContent = Math.round(k * 100) + ' %';
    range.value = at;
    range.style.setProperty('--at', at + '%');
  }
  function zoomBy(by, x, y) {
    var img = stage.querySelector('img');
    if (img) zoomTo(scale(img) * by, x, y);
  }
  function click(e) {
    if (zoomed()) zoomTo(0);
    else if (e.target.classList.contains('can')) zoomTo(1, e.clientX, e.clientY);
  }
  function spread(t) { return Math.hypot(t[0].clientX - t[1].clientX, t[0].clientY - t[1].clientY); }

  function play() {
    clearTimeout(timer);
    q('.lbx-play').classList.toggle('on', playing);
    if (playing && set.length > 1 && set[i].slide) timer = setTimeout(function () { step(1); }, 6000);
  }

  function step(n) {
    if (typeof source === 'function') set = source();   // the list may have grown
    if (set.length < 2) return;
    i = (i + n + set.length) % set.length;
    first = false;
    show();
  }

  function show() {
    var a = set[i], href = a.href, many = set.length > 1, slide = many && a.slide, plays = player(a), node;
    clearTimeout(timer);
    stage.classList.remove('zoom');
    clear();
    q('.lbx-zoom').hidden = !!(a.iframe || plays);
    q('.lbx-size').textContent = '';
    q('.lbx-title').textContent = a.title || '';
    q('.lbx-tab').href = href;
    q('.lbx-count').textContent = many ? (i + 1) + ' / ' + set.length : '';
    q('.lbx-nav').hidden = !many;
    q('.lbx-play').hidden = !slide;
    stage.classList.toggle('wait', !a.iframe);
    stage.classList.toggle('transp', 'showTranspBg' in on ? !!on.showTranspBg : api.showTranspBg);
    own.forEach(function (b) { b.node.hidden = !!b.show && !b.show(a, i); });
    if (on.show) on.show(a, i);

    if (a.iframe) {
      var yt = href.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|shorts\/|embed\/))([\w-]{11})/);
      node = document.createElement('iframe');
      node.allow = 'autoplay; fullscreen; encrypted-media';
      node.referrerPolicy = 'strict-origin-when-cross-origin';
      node.className = yt ? 'lbx-video' : '';
      node.src = yt ? 'https://www.youtube-nocookie.com/embed/' + yt[1] : href;
      stage.appendChild(node);
      return;
    }
    if (plays) {
      node = document.createElement(plays);
      node.controls = true;
      node.playsInline = true;
      node.autoplay = first;                                // it was clicked; not while paging
      node.onloadedmetadata = function () { stage.classList.remove('wait'); };
      node.onerror = function () {
        if (!stage.contains(node)) return;
        stage.classList.remove('wait');
        stage.textContent = texts.media;
      };
      node.src = href;
      stage.appendChild(node);
      return;
    }
    node = new Image();
    node.alt = a.title || '';
    node.draggable = false;
    node.onload = function () {
      if (!stage.contains(node)) return;
      stage.classList.remove('wait');
      check();
      label();
      if (slide) play();
      if (many) [1, set.length - 1].forEach(function (n) {   // the neighbours, so that paging is quick
        var b = set[(i + n) % set.length];
        if (!b.iframe && !player(b)) new Image().src = b.href;
      });
    };
    node.onerror = function () {
      if (!stage.contains(node)) return;
      stage.classList.remove('wait');
      stage.textContent = texts.error;
      q('.lbx-zoom').hidden = true;
    };
    node.src = href;
    stage.appendChild(node);
  }

  /**
   * items:   [{ href, title, iframe, slide, type }], or a function that returns such a list and is asked again on every step
   * options: { show: function (item, index), close: function (item, index), showTranspBg: true|false,
   *            buttons: [{ icon: '<i …>', title, click: function (item, index), show: function (item, index) → bool }] }
   */
  function open(items, index, options) {
    if (!d) build();
    source = items;
    set = typeof items === 'function' ? items() : items;
    if (!set.length) return;
    i = Math.max(0, Math.min(index || 0, set.length - 1));
    on = options || {};
    playing = busy = first = true;
    ownButtons();
    if (!d.open) d.showModal();
    d.focus();                                            // not the first button: Enter would press it
    document.documentElement.classList.add('lbx-lock');
    show();
  }

  /* The preview at the mouse pointer */

  /** data-preview or data-preview="false" at the link, else litebox.preview; only for images. */
  function previews(a) {
    var own = a.getAttribute('data-preview');
    return (own === null ? api.preview : own !== 'false') && !a.matches(FRAME) && !player(a);
  }
  function hover(a) {
    unhover();
    over = a;
    title = a.title;
    wait = setTimeout(function () {                       // not for every link the mouse only crosses
      var img = new Image(), text = document.createElement('span');
      if (title) a.title = '';                            // else the browser shows it as well
      text.textContent = title;
      img.alt = '';
      img.onload = function () {
        if (over !== a) return;
        if (!tip) {
          tip = document.createElement('div');
          tip.id = 'lbx-tip';
          tip.setAttribute('aria-hidden', 'true');
        }
        tip.className = api.showTranspBg ? 'transp' : '';
        tip.replaceChildren(img, text);
        (a.closest('dialog') || document.body).appendChild(tip);   // a dialog covers the rest of the page
        follow();
      };
      img.src = a.href;
    }, 120);
  }
  function unhover() {
    clearTimeout(wait);
    if (over && title && !over.title) over.title = title;
    if (tip) tip.remove();
    over = null;
  }
  /** Next to the pointer, never below it, and always inside the window. */
  function follow() {
    var w = tip.offsetWidth, h = tip.offsetHeight, wide = document.documentElement.clientWidth;
    var x = mx + 18 + w > wide - 8 ? mx - 18 - w : mx + 18;
    tip.style.left = Math.max(8, x) + 'px';
    tip.style.top = Math.max(8, Math.min(my + 18, innerHeight - 8 - h)) + 'px';
  }
  document.addEventListener('pointerover', function (e) {
    var a = e.pointerType !== 'touch' && !e.buttons && e.target.closest && e.target.closest(SEL + ',a[data-preview]');
    if (a === over) return;
    mx = e.clientX; my = e.clientY;
    if (a && previews(a)) hover(a);
    else unhover();
  });
  document.addEventListener('pointermove', function (e) {
    if (!over) return;
    mx = e.clientX; my = e.clientY;
    if (!over.isConnected) unhover();
    else if (tip && tip.isConnected) follow();
  });
  document.addEventListener('pointerout', function (e) {
    if (!e.relatedTarget) unhover();                      // out of the window
  });
  // before anybody else handles them: the link needs its title back
  ['pointerdown', 'click'].forEach(function (name) { document.addEventListener(name, unhover, true); });

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest(SEL);
    if (!a || e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();
    var rel = group(a);
    var links = rel ? Array.prototype.filter.call(document.querySelectorAll(SEL), function (b) { return group(b) === rel; }) : [a];
    open(links.map(function (b) {
      return { href: b.href, title: b.title, iframe: b.matches(FRAME), slide: b.matches('[rel~=cslide]') };
    }), links.indexOf(a));
  });

  // showTranspBg: chequerboard behind transparent images, for all links and calls that do not say otherwise
  // preview: the image at the mouse pointer while it is over a link, for all links that do not say otherwise
  var api = window.litebox = { open: open, close: close, texts: texts, showTranspBg: false, preview: false };
})();
