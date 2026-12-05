/* =========================================================
   Booking form pre-fill (works with the EXISTING form in book.php)

   Arriving from a service card:  book.php?service=<id>&price=..&duration=..
   -> the existing "Service Type" <select id="service"> is set to that
      service automatically, and a small summary shows its price/duration.
   Arriving directly (no query string): the form behaves exactly as before.

   The dropdown options are built from services-data.js so they always
   match the services page. The hard-coded options in book.php remain
   as a fallback if this script cannot run.
   ========================================================= */
(function () {
    'use strict';
    var select = document.getElementById('service');
    var form = document.getElementById('bookingForm');
    if (!select || !form) return;

    var SERVICES = window.SERVICES || [];
    var CATS = window.SERVICE_CATEGORIES || [];
    var fmt = window.SiteServices;

    /* 1. Rebuild the dropdown from the catalog (grouped by category) */
    if (SERVICES.length && fmt) {
        var previous = select.value;   // keep what the server already selected (e.g. after a validation error)
        var html = '<option value="">Select a service</option>';
        CATS.forEach(function (c) {
            var items = SERVICES.filter(function (s) { return s.cat === c.id; });
            if (!items.length) return;
            html += '<optgroup label="' + c.name.replace(/&/g, '&amp;') + '">' + items.map(function (s) {
                var label = s.name + ' - ' + (s.from ? 'from ' : '') + fmt.peso(s.price);
                return '<option value="' + s.id + '">' + label.replace(/&/g, '&amp;') + '</option>';
            }).join('') + '</optgroup>';
        });
        html += '<option value="other">Other Service</option>';
        select.innerHTML = html;
        if (previous) select.value = previous;
    }

    /* 2. Hidden fields so price / duration travel with the booking */
    function hidden(id, name) {
        var el = document.getElementById(id);
        if (!el) {
            el = document.createElement('input');
            el.type = 'hidden'; el.id = id; el.name = name;
            form.appendChild(el);
        }
        return el;
    }
    var priceField = hidden('servicePrice', 'servicePrice');
    var durationField = hidden('serviceDuration', 'serviceDuration');

    /* 3. Summary shown under the form heading */
    var summary = document.createElement('div');
    summary.className = 'selected-service';
    summary.id = 'selectedService';
    summary.setAttribute('aria-live', 'polite');
    summary.hidden = true;
    form.parentNode.insertBefore(summary, form);

    function refresh() {
        var s = fmt ? fmt.byId(select.value) : null;
        if (!s) {
            summary.hidden = true; summary.innerHTML = '';
            priceField.value = ''; durationField.value = '';
            return;
        }
        priceField.value = s.price;
        durationField.value = s.duration;
        summary.hidden = false;
        summary.innerHTML =
            '<span class="selected-service-label">Selected service</span>' +
            '<strong></strong>' +
            '<span class="selected-service-meta">' + (s.from ? 'from ' : '') + fmt.peso(s.price) +
            ' &middot; about ' + fmt.duration(s.duration) + '</span>' +
            '<a href="services.php">Change in menu</a>';
        summary.querySelector('strong').textContent = s.name;   // textContent: no HTML injection
    }

    /* 4. Read the query string and pre-select the service */
    var params = new URLSearchParams(window.location.search);
    var wanted = params.get('service');
    if (wanted && fmt && fmt.byId(wanted)) {
        select.value = wanted;
    }
    refresh();

    /* 5. Cards on this page: pick the service in place (keeps anything already typed) */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.svc-card .btn-book');
        if (!btn) return;
        var card = btn.closest('.svc-card');
        if (!card || !fmt || !fmt.byId(card.dataset.id)) return;
        e.preventDefault();
        select.value = card.dataset.id;
        refresh();
        if (history.replaceState) history.replaceState(null, '', fmt.bookingUrl(fmt.byId(card.dataset.id)));
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        select.focus({ preventScroll: true });
    });

    select.addEventListener('change', refresh);
    form.addEventListener('reset', function () { setTimeout(refresh, 0); });
})();
