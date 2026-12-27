/**
 * JsAdmin — Drag & Drop (jQuery UI Sortable)
 *
 * Replaces the YUI 2.x drag-drop implementation (2006).
 * Requires: jQuery; the page tree also jQuery UI (sortable widget).
 *
 * Handles:
 *   admin/pages/index.php  — nested page tree, each level independently sortable
 *   admin/pages/sections.php — flat section list, one <ul>, own pointer code
 */
(function ($) {
    'use strict';

    // ── Drop-flash ────────────────────────────────────────────────────────────
    // Inline-style approach: no CSS animation, no fill-mode, no class state.
    // Sets background via inline style, transitions to transparent, then removes
    // all inline styles — element is guaranteed clean afterwards.
    function flashItems($tds) {
        $tds.css({ transition: 'none', 'background-color': '#E8FFD9' });
        // Two rAF frames ensure the green is painted before the transition starts.
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                $tds.css({ transition: 'background-color 2s linear', 'background-color': 'rgba(232,255,217,0)' });
                var cleaned = false;
                function cleanup() {
                    if (cleaned) return;
                    cleaned = true;
                    $tds.css({ 'background-color': '', transition: '' });
                }
                $tds.first().one('transitionend webkitTransitionEnd', cleanup);
                setTimeout(cleanup, 2300); // safety net
            });
        });
    }

    // ── Status indicator (reuses existing jsadmin body classes) ──────────────
    function setStatus(state) {
        $('body')
            .removeClass('jsadmin_busy jsadmin_success jsadmin_failure')
            .addClass('jsadmin_' + state);
    }

    // ── Pages ─────────────────────────────────────────────────────────────────

    /**
     * After a drag-drop reorder, fix up/down arrow visibility for all siblings
     * in the affected <ul>.  Titles are read from existing DOM links so they
     * stay localised without hardcoding strings here.
     */
    function updateSiblingArrows($ul) {
        var $items    = $ul.children('li[id^="pageID_"]');
        var count     = $items.length;

        // Read title text + icon class from the first existing arrow anywhere on
        // the page — works for any theme without hardcoding strings or class names.
        var SEL_UP   = 'td.btnup, td.page-move-up';
        var SEL_DOWN = 'td.btndown, td.page-move-down';
        var $anyUp   = $(SEL_UP   + ' a').first();
        var $anyDown = $(SEL_DOWN + ' a').first();
        var titleUp   = $anyUp.attr('title')              || '';
        var titleDown = $anyDown.attr('title')            || '';
        var iconUp    = $anyUp.find('i').attr('class')    || 'fa fa-chevron-circle-up';
        var iconDown  = $anyDown.find('i').attr('class')  || 'fa fa-chevron-circle-down';

        $items.each(function (i) {
            var pageId  = $(this).data('page-id');
            var $tdUp   = $(this).find('> table').find(SEL_UP);
            var $tdDown = $(this).find('> table').find(SEL_DOWN);

            // ── Up arrow ──────────────────────────────────────────────────────
            if (i === 0) {
                $tdUp.empty();
            } else if (!$tdUp.find('a').length) {
                $tdUp.html(
                    '<a href="' + JsAdmin.ADMIN_URL + '/pages/move_up.php?page_id=' + pageId + '&movekey=' + encodeURIComponent(JsAdmin.MOVEKEY || '') + '"' +
                    (titleUp ? ' title="' + titleUp + '"' : '') + '>' +
                    '<i class="' + iconUp + '" aria-hidden="true"></i></a>'
                );
            }

            // ── Down arrow ────────────────────────────────────────────────────
            if (i === count - 1) {
                $tdDown.empty();
            } else if (!$tdDown.find('a').length) {
                $tdDown.html(
                    '<a href="' + JsAdmin.ADMIN_URL + '/pages/move_down.php?page_id=' + pageId + '&movekey=' + encodeURIComponent(JsAdmin.MOVEKEY || '') + '"' +
                    (titleDown ? ' title="' + titleDown + '"' : '') + '>' +
                    '<i class="' + iconDown + '" aria-hidden="true"></i></a>'
                );
            }
        });
    }


    /**
     * The PHP renderer places child <ul id="pN"> as siblings of <li>, not
     * children.  Move each such list into its preceding <li> so jQuery UI
     * sortable can reason about the tree correctly.
     *
     * Before:  <li>…</li>  <ul id="p2">…</ul>
     * After:   <li>…  <ul id="p2">…</ul>  </li>
     */
    function fixTreeStructure() {
        // Work bottom-up: deepest lists first so parents are moved intact.
        var $lists = $('ul[id^="p"]').get().reverse();
        $($lists).each(function () {
            var $ul   = $(this);
            var $prev = $ul.prev('li');
            if ($prev.length) {
                $ul.appendTo($prev);
            }
        });
    }

    function initPagesSortable() {
        // Argos theme renders child <ul> as siblings of <li> — move them inside.
        // Flat theme already nests correctly, so this is a no-op there.
        fixTreeStructure();

        $('ul[id^="p"]').each(function () {
            var $ul = $(this);

            // Only enable when there are at least two addressable items.
            if ($ul.children('li[id^="pageID_"]').length < 2) return;

            $ul.sortable({
                items:                '> li[id^="pageID_"]',
                opacity:              0.75,
                cursor:               'move',
                placeholder:          'jsadmin-sort-placeholder',
                forcePlaceholderSize: true,
                tolerance:            'pointer',
                revert:               150,
                start: function (e, ui) {
                    ui.placeholder.height(ui.item.outerHeight());
                    $(this).find('td.btnup a, td.btndown a').css({
                        transition: 'opacity 80ms linear',
                        opacity:    0.15
                    });
                },
                stop: function (e, ui) {
                    flashItems(ui.item.children('table').find('td'));
                    var $arrows = $(this).find('td.btnup a, td.btndown a');
                    $arrows.css({ transition: 'opacity 1250ms linear', opacity: '' });
                    setTimeout(function () { $arrows.css('transition', ''); }, 300);
                },
                update: function () {
                    var $ul     = $(this);
                    var pageIDs = [];
                    $ul.children('li[id^="pageID_"]').each(function () {
                        pageIDs.push(this.id.replace('pageID_', ''));
                    });
                    updateSiblingArrows($ul);
                    postPageOrder(pageIDs);
                }
            });
        });
    }

    function postPageOrder(pageIDs) {
        setStatus('busy');
        $.ajax({
            type:     'POST',
            url:      JsAdmin.ADMIN_URL + '/pages/ajax/ajax_dragdrop.php',
            data:     { action: 'updateArray', pageID: pageIDs, idkey: JsAdmin.IDKEY },
            dataType: 'json',
            success:  function (res) { setStatus(res.success ? 'success' : 'failure'); },
            error:    function ()    { setStatus('failure'); }
        });
    }

    // ── Sections ──────────────────────────────────────────────────────────────

    // One <li> per section (pages_sections.twig). Dragging works like the post
    // list of News with Images (modules/news_img/backend_body.js): pointer
    // events, so mouse, finger and pen; the row itself follows the pointer
    // inside its list and changes places with a neighbour once it is half over
    // it. Escape puts it back, the arrow keys on the handle move it too.
    function initSectionsSortable() {
        var $list = $('.sections-dnd').first();
        var list  = $list[0];
        if ($list.children('li.sectionrow').length < 2) return;

        var pageId = $list.data('page-id');
        if (!pageId) return;

        // gives the header row and the sections a column for the handle
        $list.parent().addClass('has-grip');
        var $handle = $('<span class="jsadmin-drag-handle" role="button" tabindex="0">⋮⋮</span>')
            .attr('aria-label', $list.data('handle-label'));
        $list.children('li.sectionrow').prepend($handle);

        // "sectionID[]=12&sectionID[]=7…", what the endpoint reads
        function order() {
            return $list.children('li.sectionrow').map(function () {
                return 'sectionID[]=' + this.id.replace('sectionID_', '');
            }).get().join('&');
        }

        var saved = order(), keyTimer;

        function save() {
            clearTimeout(keyTimer);
            var now = order();
            if (now === saved) return;
            saved = now;
            setStatus('busy');
            $.ajax({
                type:     'POST',
                url:      JsAdmin.ADMIN_URL + '/pages/ajax/ajax_dragdrop_sections.php',
                data:     now + '&action=updateArray&page_id=' + pageId
                          + '&idkey=' + encodeURIComponent(JsAdmin.IDKEY),
                dataType: 'json',
                success:  function (res) { setStatus(res.success ? 'success' : 'failure'); },
                error:    function ()    { setStatus('failure'); }
            });
        }

        // The row above or below takes the place of this one. The neighbour is
        // what moves in the document: this row keeps the focus and the pointer.
        function neighbour(row, up) {
            return $(row)[up ? 'prevAll' : 'nextAll']('li.sectionrow')[0];
        }
        function swap(row, up) {
            if (up) { $(row).after(neighbour(row, up)); } else { $(row).before(neighbour(row, up)); }
        }

        $list.on('keydown', '.jsadmin-drag-handle', function (e) {
            if (e.key !== 'ArrowUp' && e.key !== 'ArrowDown') return;
            e.preventDefault();
            var row = this.closest('li'), up = e.key === 'ArrowUp';
            if (!neighbour(row, up)) return;
            swap(row, up);
            this.scrollIntoView({ block: 'nearest' });
            clearTimeout(keyTimer);
            keyTimer = setTimeout(save, 600);
        });
        $list.on('focusout', '.jsadmin-drag-handle', save);

        $list.on('pointerdown', '.jsadmin-drag-handle', function (e) {
            if (e.button || !e.originalEvent.isPrimary) return;
            e.preventDefault();
            var handle = this, row = handle.closest('li');
            var y = e.clientY, grab = y - row.getBoundingClientRect().top, shift = 0, frame;
            var before = $list.children('li.sectionrow').get();

            function place() {
                shift += y - grab - row.getBoundingClientRect().top;
                [true, false].forEach(function (up) {
                    var other;
                    while ((other = neighbour(row, up)) && (up ? -shift : shift) > other.offsetHeight / 2) {
                        var top = row.offsetTop;
                        swap(row, up);
                        shift += top - row.offsetTop;
                    }
                    if (!other) { shift = up ? Math.max(0, shift) : Math.min(0, shift); }
                });
                row.style.transform = 'translateY(' + shift + 'px)';
            }
            function scroll() { // at the edges of the window
                var by = y < 100 ? y - 100 : Math.max(0, y - window.innerHeight + 60);
                if (by) { window.scrollBy(0, by / 6); place(); }
                frame = requestAnimationFrame(scroll);
            }
            function move(e) {
                if (!frame) {
                    if (Math.abs(e.clientY - y) < 4) return;
                    row.classList.add('sec-drag');
                    frame = requestAnimationFrame(scroll);
                }
                y = e.clientY;
                place();
            }
            function key(e) {
                if (e.key !== 'Escape' || !frame) return;
                e.preventDefault();
                e.stopPropagation();
                before.forEach(function (li) { if (li !== row) { list.appendChild(li); } });
                list.insertBefore(row, before[before.indexOf(row) + 1] || null);
                end();
            }
            function end() {
                handle.removeEventListener('pointermove', move);
                handle.removeEventListener('lostpointercapture', end);
                window.removeEventListener('keydown', key, true);
                cancelAnimationFrame(frame);
                row.style.transform = '';
                if (!frame) return;
                row.classList.remove('sec-drag');
                if (order() !== saved) { flashItems($(row)); }
                save();
            }
            handle.setPointerCapture(e.originalEvent.pointerId);
            handle.addEventListener('pointermove', move);
            handle.addEventListener('lostpointercapture', end);
            window.addEventListener('keydown', key, true);
        });
    }

    // ── Public entry point ────────────────────────────────────────────────────

    var _initialized = false;

    function init() {
        if (_initialized) return;
        _initialized = true;

        if ($('#p0').length) {
            initPagesSortable();
        } else if ($('.sections-dnd').length) {
            initSectionsSortable();
        }
    }

    // Called by JsAdmin.loadHandler if available.
    JsAdmin.init_drag_drop = init;

    // Self-contained fallback: initialize on DOM-ready regardless of loadHandler.
    jQuery(function () { init(); });

}(jQuery));
