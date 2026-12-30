// news_img — backend. Markup: twig/*.twig, data-nwi-* marks what is wired here,
// hx-* are requests htmx sends by itself; the answers: functions.inc.php.

$(function() {
    var $root = $('.mod_news_img');

    // A toast; without message (no answer, or not from us) with the status.
    // An expired session has its own notice, see include/SessionTimeout.
    function toast(message, type) {
        if (window.showToast) { showToast(message, type, type === 'error' ? 0 : 4000); }
    }
    function failed(xhr) {
        if (xhr.status !== 401 && xhr.status !== 403) {
            toast(xhr.status ? 'HTTP ' + xhr.status : 'Error', 'error');
        }
    }

    // colour of a tag; only for these fields, others on the page have their own
    if (window.WbeColoris) {
        WbeColoris.setInstance('[data-nwi-color]', { alpha: false, format: 'hex', okButton: true });
    }

    // ── every element that comes into the page, now or with htmx ────────

    function start(box) {
        var $box = $(box);
        var find = function(selector) { return $box.find(selector).addBack(selector); };

        find('[data-nwi-sort]').each(function() {
            this.nwiSaved = this.nwiSent = order(this);
        });

        find('[data-nwi-color]').each(function() {
            if (window.WbeColoris) { WbeColoris.wrap(this); }
        });

        // select with icons; without include/wbeSelect it stays a plain one
        find('[data-nwi-select]').each(function() {
            if (window.WbeSelect) { WbeSelect.init(this, { useSearch: false }); }
        });
    }

    // ── order of the rows: nwiSent is on its way, nwiSaved is in the database ──

    function order(tbody) {
        return $(tbody).children('[data-id]').map(function() { return this.dataset.id; }).get().join();
    }
    function saveOrder(tbody) {
        clearTimeout(tbody.nwiTimer);
        var ids = order(tbody);
        if (ids === tbody.nwiSent || !window.htmx) { return; }
        tbody.nwiSent = ids;
        htmx.ajax('POST', WB_URL + '/modules/news_img/save_order.php', {
            source: tbody,
            values: { kind: tbody.dataset.nwiSort, ids: ids }
        });
    }
    document.addEventListener('htmx:afterRequest', function(e) {
        var tbody = e.target;
        if (!tbody.matches || !tbody.matches('[data-nwi-sort]')) { return; }
        if (e.detail.successful) {
            tbody.nwiSaved = e.detail.requestConfig.parameters.ids;
            return;
        }
        // Not saved: back to the order in the database. Moving the row with the
        // focus takes the focus from it, and "focusout" must not save halfway.
        var focus = document.activeElement, rows = {};
        clearTimeout(tbody.nwiTimer);
        tbody.nwiSent = order(tbody);
        if (tbody.contains(focus)) { focus.blur(); } else { focus = null; }
        if (closeQuestion) { closeQuestion(); }
        $(tbody).children('[data-id]').each(function() { rows[this.dataset.id] = this; });
        tbody.nwiSaved.split(',').forEach(function(id) { if (rows[id]) { tbody.append(rows[id]); } });
        tbody.nwiSent = tbody.nwiSaved;
        if (focus) { focus.focus(); }
    });
    // The row above or below takes the place of this one. The neighbour is what
    // moves in the document: this row keeps the focus and the pointer.
    function neighbour(row, up) {
        return $(row)[up ? 'prevAll' : 'nextAll']('[data-id]')[0];
    }
    function swap(row, up) {
        if (up) { $(row).after(neighbour(row, up)); } else { $(row).before(neighbour(row, up)); }
    }

    $root.on('keydown', '.nwi-handle', function(e) {
        if (e.key !== 'ArrowUp' && e.key !== 'ArrowDown') { return; }
        e.preventDefault();
        if (closeQuestion) { closeQuestion(); }
        var row = this.closest('tr'), tbody = row.parentNode, up = e.key === 'ArrowUp';
        if (!neighbour(row, up)) { return; }
        swap(row, up);
        this.scrollIntoView({ block: 'nearest' });
        clearTimeout(tbody.nwiTimer);
        tbody.nwiTimer = setTimeout(function() { saveOrder(tbody); }, 600);
    });

    // Dragging with mouse, finger or pen. The row follows the pointer inside its
    // list and changes places with a neighbour once it is half over it. Escape
    // puts it back.
    $root.on('pointerdown', '.nwi-handle', function(e) {
        if (e.button || !e.originalEvent.isPrimary) { return; }
        if (closeQuestion) { closeQuestion(); }     // its row would stay behind
        var handle = this, row = handle.closest('tr'), tbody = row.parentNode;
        var y = e.clientY, grab = y - row.getBoundingClientRect().top, shift = 0, before = order(tbody), frame;

        function place() {
            shift += y - grab - row.getBoundingClientRect().top;
            [true, false].forEach(function(up) {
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
        function scroll() {                         // at the edges of the window
            var by = y < 100 ? y - 100 : Math.max(0, y - window.innerHeight + 60);
            if (by) { window.scrollBy(0, by / 6); place(); }
            frame = requestAnimationFrame(scroll);
        }
        function move(e) {
            if (!frame) {
                if (Math.abs(e.clientY - y) < 4) { return; }
                row.classList.add('nwi-drag');
                frame = requestAnimationFrame(scroll);
            }
            y = e.clientY;
            place();
        }
        function key(e) {
            if (e.key !== 'Escape' || !frame) { return; }
            e.preventDefault();
            e.stopPropagation();
            while (order(tbody) !== before) { swap(row, before.split(',').indexOf(row.dataset.id) < $(row).prevAll('[data-id]').length); }
            end();
        }
        function end() {
            handle.removeEventListener('pointermove', move);
            handle.removeEventListener('lostpointercapture', end);
            window.removeEventListener('keydown', key, true);
            cancelAnimationFrame(frame);
            row.classList.remove('nwi-drag');
            row.style.transform = '';
            if (frame) { saveOrder(tbody); }
        }
        handle.setPointerCapture(e.pointerId);
        handle.addEventListener('pointermove', move);
        handle.addEventListener('lostpointercapture', end);
        window.addEventListener('keydown', key, true);
    });
    $root.on('focusout', '.nwi-handle', function() { saveOrder($(this).closest('tbody')[0]); });

    start(document);
    // clean up what is replaced; the colour picker's panel is at the end of <body>
    document.addEventListener('htmx:beforeCleanupElement', function(e) {
        if (!e.target.matches) { return; }
        if (e.target.matches('[data-nwi-color]') && window.WbeColoris) { WbeColoris.close(); }
        if (e.target.matches('[data-nwi-select]') && window.WbeSelect && WbeSelect.get(e.target)) { WbeSelect.get(e.target).destroy(); }
    });
    document.addEventListener('htmx:load', function(e) {
        if (e.target !== document.body && $(e.target).closest('.mod_news_img').length) { start(e.target); }
    });
    ['htmx:responseError', 'htmx:sendError', 'htmx:timeout'].forEach(function(name) {
        document.addEventListener(name, function(e) {
            if ($(e.target).closest('.mod_news_img').length) { failed(e.detail.xhr); }
        });
    });

    // an error message next to its form, see mod_nwi_error()
    document.addEventListener('htmx:afterSwap', function(e) {
        if (!e.target.matches || !e.target.matches('[data-nwi-msg]')) { return; }
        var box = e.target.getBoundingClientRect();
        if (box.top < 0 || box.bottom > window.innerHeight) { e.target.scrollIntoView({ block: 'center' }); }
    });

    // ── overview ────────────────────────────────────────────────────────

    // tabs; without JS they are links to the same page
    $root.on('click', 'a[data-nwi-tab]', function(e) {
        if (e.ctrlKey || e.metaKey || e.shiftKey) { return; }
        e.preventDefault();
        var tab = $(this).data('nwi-tab');
        var $box = $(this).closest('.mod_news_img');
        $box.find('a[data-nwi-tab]').removeClass('sel');
        $(this).addClass('sel');
        $box.find('[data-nwi-pane]').each(function() {
            this.hidden = $(this).data('nwi-pane') !== tab;
        });
    });

    // mark all posts
    var posts = '.nwi-list input[name="manage_posts[]"]';
    $root.on('change', '[data-nwi-all]', function() {
        $(this).closest('form').find(posts).prop('checked', this.checked);
    });
    $root.on('change', posts, function() {
        if (!this.checked) { $(this).closest('form').find('[data-nwi-all]').prop('checked', false); }
    });

    // Marked posts stay marked when the list or a row is replaced, except
    // after the mass action they were marked for.
    var marked = {};
    document.addEventListener('htmx:beforeSwap', function(e) {
        var $box = $(e.target).closest('.mod_news_img');
        if (!$box.length) { return; }
        marked = {};
        if ($(e.detail.requestConfig && e.detail.requestConfig.elt).is('form[name="manage"]')) { return; }
        $box.find(posts + ':checked').each(function() { marked[this.value] = true; });
    });
    document.addEventListener('htmx:load', function(e) {
        $(e.target).find('input[name="manage_posts[]"]').filter('.nwi-list input').each(function() {
            if (marked[this.value]) { this.checked = true; }
        });
    });

    // the question of a mass action, below the list
    $root.on('click', '[data-nwi-close]', function(e) {
        e.preventDefault();
        $(this).closest('form').remove();
    });

    // "Delete?" takes the place of the row, as in the Droplets tool. The row is
    // only hidden: its link sends the request, and "cancel" shows it again.
    var closeQuestion = null;
    document.addEventListener('htmx:confirm', function(e) {
        var link = e.detail.elt, $row = $(link).closest('.nwi-list tbody tr');
        if (!e.detail.question || !$(link).is('.nwi-delete') || !$row.length) { return; }
        e.preventDefault();
        if (closeQuestion) { closeQuestion(); }

        var texts = $row.closest('.mod_news_img')[0].dataset;
        var cells = $row.children().filter(':visible').length;
        var name  = $row.find('.edit-link-name a').text();
        var $no   = $('<button type="button" class="btn-inline red">').text(texts.textCancel);
        var $yes  = $('<button type="button" class="btn-inline green">').text(texts.textDelete);
        // the first cell stays empty: cp-table has a style of its own for it
        var $ask  = $('<tr class="on-delete">').append(
            '<td></td>',
            $('<td>').attr('colspan', cells - 1).css('height', $row.outerHeight()).append(
                $('<div class="nwi-ask">').append(
                    $('<b>').text(name), $('<span>').text(e.detail.question), $no, $yes
                )
            )
        );
        function close() {
            $ask.remove();
            $row.prop('hidden', false);
            closeQuestion = null;
        }
        function cancel() {
            close();
            link.focus();
        }
        $no.on('click', cancel);
        $ask.on('keydown', function(key) {
            if (key.key === 'Escape') { cancel(); }
        });
        $yes.on('click', function(click) {
            // second half of a double click on the trash can, which was here
            if (click.detail > 1) { return; }
            $ask.find('button').prop('disabled', true);
            // not deleted: the row is still there
            link.addEventListener('htmx:afterRequest', close, { once: true });
            e.detail.issueRequest(true);
        });
        $row.prop('hidden', true).after($ask);
        closeQuestion = close;
        $no.trigger('focus');
    });

    // a tag edited in its row
    $root.on('keydown', '[data-nwi-edit] input', function(e) {
        if (e.key !== 'Enter' && e.key !== 'Escape') { return; }
        e.preventDefault();
        $(this).closest('tr').find(e.key === 'Enter' ? '[data-nwi-ok]' : '[data-nwi-cancel]').trigger('click');
    });

    // the colour in the list opens with the keyboard, too
    $root.on('keydown', '.nwi-pick input', function(e) {
        if (e.key !== 'Enter' && e.key !== ' ') { return; }
        e.preventDefault();
        e.stopPropagation();
        this.click();
    });
    $root.on('input', '.nwi-pick input', function() { this.title = this.value; });

    // ── forms with editors ──────────────────────────────────────────────
    //
    // On "submit" the editors (TinyMCE, CodeMirror …) write their text into the
    // form. So htmx gets it afterwards, with an event of our own; without htmx
    // the browser sends the form as usual.

    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (e.defaultPrevented || !window.htmx || !form.matches('.mod_news_img [data-nwi-save]')) { return; }
        e.preventDefault();
        (window.WBCE_WYSIWYG_FLUSH || []).forEach(function(flush) { flush(); });
        form.nwiButton = e.submitter;
        $(form).find('[data-nwi-msg]').empty();
        htmx.trigger(form, 'nwi:save');
    });
    document.addEventListener('htmx:configRequest', function(e) {
        var button = e.target.nwiButton;
        if (button && button.name) { e.detail.parameters[button.name] = button.value; }
    });
    ['htmx:beforeRequest', 'htmx:afterRequest'].forEach(function(name) {
        document.addEventListener(name, function(e) {
            if (e.target.matches && e.target.matches('[data-nwi-save]')) {
                $(e.target).find('button[type="submit"]').prop('disabled', name === 'htmx:beforeRequest');
            }
        });
    });

    // ── settings ────────────────────────────────────────────────────────

    $root.on('click', '[data-nwi-size]', function() {
        var name = $(this).data('nwi-size'), size = $(this).data('value');
        $('#' + name + '_width, #' + name + '_height').val(size);
    });

    // CodeMirror cannot measure itself while it is hidden
    function show($what, visible) {
        $what.prop('hidden', !visible).find('.CodeMirror').each(function() { this.CodeMirror.refresh(); });
    }

    $root.on('change', 'input[type="checkbox"][name="use_gallery"]', function() {
        show($root.find('[data-nwi-gallery-only]'), this.checked);
    });

    $root.on('change', 'input[name="use_second_block"]', function() {
        show($root.find('[data-nwi-second-block]'), this.checked);
    });

    // expert mode: saved right away, the other fields keep what was typed
    // a slider and the number field it belongs to
    $root.on('input', '[data-nwi-range]', function() {
        document.getElementById(this.dataset.nwiRange).value = this.value;
    });
    $root.on('input', '.nwi-range-field input[type="number"]', function() {
        $(this).prevAll('[data-nwi-range]').val(this.value || 0);
    });
    // a typed number goes to the nearest step, as in mod_nwi_posts_per_page()
    $root.on('change', '.nwi-range-field input[type="number"]', function() {
        var number = Math.round(this.value) || 0, step = +this.step;
        this.value = number < 1 ? 0 : Math.max(step, Math.min(this.max, Math.round(number / step) * step));
        $(this).prevAll('[data-nwi-range]').val(this.value);
    });

    $('#toggle_mode').on('change', function() {
        this.form.requestSubmit();
    });
    document.addEventListener('htmx:afterRequest', function(e) {
        var form = e.target;
        if (!form.matches || !form.matches('form[name="modify_mode"], [data-nwi-settings]')) { return; }
        var answer = {};
        if (e.detail.successful) {
            try { answer = JSON.parse(e.detail.xhr.responseText); } catch (err) { /* an error, shown as a toast */ }
        }
        if (form.name === 'modify_mode') {
            if (answer.mode) {
                form.elements.mode.value = answer.mode === 'advanced' ? 'default' : 'advanced';
                show($root.find('[data-nwi-expert]'), answer.mode === 'advanced');
            }
            $('#toggle_mode').prop('checked', form.elements.mode.value === 'default');
        }
        // what the server has made of the values, or taken from a view or gallery
        $.each(answer.fields || {}, function(name, value) {
            var field = $(form).find('[name="' + name + '"]')[0];
            if (!field) { return; }
            var editor = $(field).next('.CodeMirror')[0];
            if (field.type === 'checkbox') {
                if (field.checked !== value) { $(field).prop('checked', value).trigger('change'); }
            } else if (editor) {
                value = value.replace(/\r\n?/g, '\n');
                if (editor.CodeMirror.getValue() !== value) { editor.CodeMirror.setValue(value); }
            } else {
                field.value = value;
            }
        });
    });

    // another gallery overwrites the markup of the image loop
    $root.find('[data-nwi-gallery]').each(function() {
        var current = this.value;
        $(this).on('change', function() {
            if (confirm($(this).data('confirm'))) {
                current = this.value;
            } else {
                this.value = current;
            }
        });
    });

    // ── post ────────────────────────────────────────────────────────────

    $root.find('[data-nwi-slug]').each(function() {
        $(this).slugIt({ output: $(this).data('nwi-slug') });
    });

    // The address of a post can change when it is saved, with the link or with
    // "active": the field, and "view" in the header of the backend.
    document.addEventListener('nwiSaved', function(e) {
        var form = e.target;
        form.elements.link.value = e.detail.link;
        $('a').filter(function() { return this.getAttribute('href') === form.dataset.nwiView; }).attr('href', e.detail.view);
        form.dataset.nwiView = e.detail.view;
    });

    $root.find('[data-nwi-dates]').each(function() {
        var start = document.getElementById('publishdate');
        var end   = document.getElementById('enddate');
        if (!window.flatpickr || !start || !end) { return; }
        flatpickr(start, {
            locale:        (flatpickr.l10ns && flatpickr.l10ns[$(this).data('locale')]) || {},
            dateFormat:    $(this).data('format'),
            allowInput:    true,
            disableMobile: true,
            enableTime:    true,
            time_24hr:     true,
            plugins:       [new wbeRangePlugin({ input: end })]
        });
    });
    $root.on('click', '[data-nwi-pick]', function() {
        var field = document.getElementById($(this).data('nwi-pick'));
        if (field && field._flatpickr) { field._flatpickr.open(); }
    });
    $root.on('click', '[data-nwi-clear]', function() {
        var field = document.getElementById($(this).data('nwi-clear'));
        if (field && field._flatpickr) { field._flatpickr.clear(); } else { $(field).val(''); }
    });
});

/*
    Cross-Browser Tooltip von Mathias Karstädt steht unter einer Creative Commons Namensnennung 3.0 Unported Lizenz.
    http://webmatze.de/ein-einfacher-cross-browser-tooltip-mit-javascript-und-css/
*/
(function(window, document, undefined){
    var XBTooltip = function(element, userConf, tooltip) {
        var config = {
            id: userConf.id || undefined,
            className: userConf.className || undefined,
            x: userConf.x || 20,
            y: userConf.y || 20,
            text: userConf.text || undefined
        };
        var over = function(event) {
            tooltip.style.display = "block";
        },
        out = function(event) {
            tooltip.style.display = "none";
        },
        move = function(event) {
            event = event ? event : window.event;
            if ( event.pageX == null && event.clientX != null ) {
                var doc = document.documentElement, body = document.body;
                event.pageX = event.clientX + (doc && doc.scrollLeft || body && body.scrollLeft || 0) - (doc && doc.clientLeft || body && body.clientLeft || 0);
                event.pageY = event.clientY + (doc && doc.scrollTop  || body && body.scrollTop  || 0) - (doc && doc.clientTop  || body && body.clientTop  || 0);
            }
            tooltip.style.top = (event.pageY+config.y) + "px";
            tooltip.style.left = (event.pageX+config.x) + "px";
        }
        if (tooltip === undefined && config.id) {
            tooltip = document.getElementById(config.id);
            if (tooltip) tooltip = tooltip.parentNode.removeChild(tooltip)
        }
        if (tooltip === undefined && config.text) {
            tooltip = document.createElement("div");
            if (config.id) tooltip.id= config.id;
            tooltip.innerHTML = config.text;
        }
        if (config.className) tooltip.className = config.className;
        tooltip = document.body.appendChild(tooltip);
        tooltip.style.position = "absolute";
        tooltip.style.zIndex = "999";
        element.onmouseover = over;
        element.onmouseout = out;
        element.onmousemove = move;
        over();
    };
    window.XBTooltip = window.XBT = XBTooltip;
})(this, this.document);
