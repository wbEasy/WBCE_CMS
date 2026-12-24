// news_img — backend. Markup: twig/*.twig, data-nwi-* marks what is wired here.

var MODULE_URL = WB_URL + '/modules/news_img';
var ICONS = WB_URL + '/modules/news_img/images';
var AJAX_PLUGINS =  WB_URL + '/modules/news_img/ajax';

// rows are dragged: the move up / move down links are for browsers without JS
$('.mod_news_img').addClass('nwi-js');

$(function() {
    var $root = $('.mod_news_img');

    // Load external ajax_dragdrop file
    if ($('.dragdrop_form').length > 0) {
        $.get(AJAX_PLUGINS + '/ajax_dragdrop.js');
    }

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

    $root.on('click', 'a[data-nwi-delete]', function(e) {
        e.preventDefault();
        confirm_link($(this).data('confirm'), $(this).data('nwi-delete'));
    });

    // mark all posts / start an action only with at least one marked
    $root.find('form[data-nwi-bulk]').each(function() {
        var $form = $(this);
        var posts = 'input[name="manage_posts[]"]';
        $form.on('change', '[data-nwi-all]', function() {
            $form.find(posts).prop('checked', this.checked);
        });
        $form.on('change', posts, function() {
            if (!this.checked) { $form.find('[data-nwi-all]').prop('checked', false); }
        });
        $form.on('submit', function() {
            return $form.find(posts + ':checked').length > 0;
        });
    });

    // ── settings ────────────────────────────────────────────────────────

    $root.on('click', '[data-nwi-size]', function() {
        var name = $(this).data('nwi-size'), size = $(this).data('value');
        $('#' + name + '_width, #' + name + '_height').val(size);
    });

    $('#toggle_mode').on('click', function() {
        $('form[name=modify_mode]').submit();
    });

    $root.on('change', 'input[name="use_second_block"]', function() {
        $root.find('[data-nwi-second-block]').prop('hidden', !this.checked);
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

    // ── post, tag ───────────────────────────────────────────────────────

    $root.find('[data-nwi-slug]').each(function() {
        $(this).slugIt({ output: $(this).data('nwi-slug') });
    });

    $root.find('[data-nwi-color]').each(function() {
        $(this).spectrum({ preferredFormat: 'hex', allowEmpty: true, showInput: true });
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
