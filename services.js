/* =========================================================
   Renders service cards from services-data.js.
   - services.html : full catalog with category tabs + search
   - index.html    : featured (popular) services
   Every card's "Book This Service" button links to the existing
   booking form (book.html) with the service pre-selected.
   ========================================================= */
(function () {
    'use strict';

    var SERVICES = window.SERVICES || [];
    var CATEGORIES = window.SERVICE_CATEGORIES || [];
    var catById = {};
    CATEGORIES.forEach(function (c) { catById[c.id] = c; });

    /* ---- inline SVG icons (no external icon font needed) ---- */
    var ICONS = {
        scissors: '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.1 15.9M14.5 14.5 20 20M8.1 8.1 12 12"/>',
        palette: '<circle cx="13.5" cy="6.5" r=".6"/><circle cx="17.5" cy="10.5" r=".6"/><circle cx="8.5" cy="7.5" r=".6"/><circle cx="6.5" cy="12.5" r=".6"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.9 0 1.6-.7 1.6-1.7 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1a1.6 1.6 0 0 1 1.7-1.7h2c3 0 5.5-2.5 5.5-5.5C22 6 17.5 2 12 2z"/>',
        wave: '<path d="M2 8c2.5-3 5-3 7.5 0s5 3 7.5 0 3-2 5-1M2 16c2.5-3 5-3 7.5 0s5 3 7.5 0 3-2 5-1"/>',
        drop: '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>',
        nail: '<path d="M8 21V9a4 4 0 0 1 8 0v12"/><path d="M10.5 7h3"/>',
        sparkle: '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 15l.7 1.8 1.8.7-1.8.7L19 20l-.7-1.8-1.8-.7 1.8-.7z"/>',
        remove: '<path d="M4 20h16"/><path d="M5 15 15 5l4 4-10 10H5z"/>',
        wax: '<path d="M5 19c0-8 6-14 14-14 0 8-6 14-14 14z"/><path d="M5 19 13 11"/>',
        eye: '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>'
    };
    function icon(name, cls) {
        return '<svg class="' + (cls || 'ico') + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ICONS[name] || '') + '</svg>';
    }
    window.siteIcon = icon;

    /* ---- helpers ---- */
    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function peso(n) { return '₱' + Number(n).toLocaleString('en-PH'); }
    function duration(min) {
        var h = Math.floor(min / 60), m = min % 60;
        if (!h) return m + ' min';
        return h + ' hr' + (m ? ' ' + m + ' min' : '');
    }
    /* Link to the EXISTING booking form with the service pre-selected. */
    function bookingUrl(s) {
        return 'book.html?service=' + encodeURIComponent(s.id) +
            '&price=' + encodeURIComponent(s.price) +
            '&duration=' + encodeURIComponent(s.duration);
    }
    window.SiteServices = { peso: peso, duration: duration, bookingUrl: bookingUrl, byId: function (id) {
        for (var i = 0; i < SERVICES.length; i++) if (SERVICES[i].id === id) return SERVICES[i];
        return null;
    } };

    function card(s) {
        var cat = catById[s.cat] || { name: '', icon: 'scissors' };
        var visual = s.image
            ? '<img src="./' + esc(s.image) + '" alt="' + esc(s.name) + '" loading="lazy">'
            : '<span class="svc-glyph">' + icon(cat.icon, 'ico ico-xl') + '</span>';
        return '' +
            '<article class="svc-card cat-' + esc(s.cat) + '" data-id="' + esc(s.id) + '" data-cat="' + esc(s.cat) + '">' +
                '<div class="svc-visual' + (s.image ? ' has-photo' : '') + '">' + visual +
                    '<span class="svc-cat">' + esc(cat.name) + '</span>' +
                '</div>' +
                '<div class="svc-body">' +
                    '<h3>' + esc(s.name) + '</h3>' +
                    '<p>' + esc(s.desc) + '</p>' +
                    '<div class="svc-meta">' +
                        '<span class="svc-price">' + (s.from ? '<small>from</small>' : '') + peso(s.price) + '</span>' +
                        '<span class="svc-time">' + icon('clock', 'ico ico-sm') + '~' + duration(s.duration) + '</span>' +
                    '</div>' +
                    '<a class="btn-book" href="' + bookingUrl(s) + '" aria-label="Book This Service: ' + esc(s.name) + '">Book This Service ' + icon('arrow', 'ico ico-sm') + '</a>' +
                '</div>' +
            '</article>';
    }

    /* click a card to select it (highlights it; the button does the booking) */
    function enableSelect(root) {
        root.addEventListener('click', function (e) {
            if (e.target.closest('a')) return;
            var c = e.target.closest('.svc-card');
            if (!c) return;
            var was = c.classList.contains('is-selected');
            root.querySelectorAll('.svc-card.is-selected').forEach(function (x) { x.classList.remove('is-selected'); });
            if (!was) c.classList.add('is-selected');
        });
    }

    /* ---- home: featured services ---- */
    var featured = document.getElementById('featuredServices');
    if (featured) {
        featured.innerHTML = SERVICES.filter(function (s) { return s.popular; }).map(card).join('');
        enableSelect(featured);
    }
    var countEls = document.querySelectorAll('[data-service-count]');
    countEls.forEach(function (el) { el.textContent = SERVICES.length; });

    /* ---- services page: full catalog ---- */
    var catalog = document.getElementById('serviceCatalog');
    if (!catalog) return;

    var tabs = document.getElementById('serviceTabs');
    var search = document.getElementById('serviceSearch');
    var status = document.getElementById('serviceStatus');
    var activeCat = 'all';

    tabs.innerHTML = '<button type="button" class="chip is-active" data-cat="all">All <span>' + SERVICES.length + '</span></button>' +
        CATEGORIES.map(function (c) {
            var n = SERVICES.filter(function (s) { return s.cat === c.id; }).length;
            return '<button type="button" class="chip" data-cat="' + c.id + '">' + icon(c.icon, 'ico ico-sm') + c.name + ' <span>' + n + '</span></button>';
        }).join('');

    catalog.innerHTML = CATEGORIES.map(function (c) {
        var items = SERVICES.filter(function (s) { return s.cat === c.id; });
        return '<section class="svc-group" id="cat-' + c.id + '" data-cat="' + c.id + '">' +
            '<header class="svc-group-head"><span class="svc-group-icon cat-' + c.id + '">' + icon(c.icon, 'ico ico-lg') + '</span>' +
            '<div><h2>' + esc(c.name) + '</h2><p>' + esc(c.blurb) + '</p></div></header>' +
            '<div class="svc-grid">' + items.map(card).join('') + '</div></section>';
    }).join('') + '<p class="svc-empty" id="serviceEmpty" hidden>No services match your search. Try a different word, or <a href="contact.html">ask us</a>.</p>';

    enableSelect(catalog);

    function apply() {
        var q = (search.value || '').trim().toLowerCase();
        var shown = 0;
        catalog.querySelectorAll('.svc-group').forEach(function (g) {
            var catOk = activeCat === 'all' || g.dataset.cat === activeCat;
            var any = 0;
            g.querySelectorAll('.svc-card').forEach(function (c) {
                var s = window.SiteServices.byId(c.dataset.id);
                var hit = !q || (s.name + ' ' + s.desc).toLowerCase().indexOf(q) !== -1;
                c.hidden = !hit;
                if (hit) any++;
            });
            g.hidden = !catOk || !any;
            if (!g.hidden) shown += any;
        });
        document.getElementById('serviceEmpty').hidden = shown !== 0;
        status.textContent = shown + (shown === 1 ? ' service' : ' services') + ' shown';
    }
    function setCat(id) {
        activeCat = id;
        tabs.querySelectorAll('.chip').forEach(function (b) { b.classList.toggle('is-active', b.dataset.cat === id); });
        apply();
    }
    tabs.addEventListener('click', function (e) {
        var b = e.target.closest('.chip');
        if (!b) return;
        setCat(b.dataset.cat);
        if (history.replaceState) history.replaceState(null, '', b.dataset.cat === 'all' ? location.pathname : '#' + b.dataset.cat);
    });
    search.addEventListener('input', apply);

    var h = (location.hash || '').replace('#', '').replace('cat-', '');
    setCat(catById[h] ? h : 'all');
})();
