/* Admin panel: mobile menu, confirm prompts, double-submit guard. No external code. */
(function () {
    'use strict';
    var burger = document.getElementById('burger');
    var side = document.getElementById('side');
    if (burger && side) {
        burger.addEventListener('click', function () {
            var open = side.classList.toggle('is-open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { side.classList.remove('is-open'); burger.setAttribute('aria-expanded', 'false'); }
        });
        document.addEventListener('click', function (e) {
            if (side.classList.contains('is-open') && !side.contains(e.target) && !burger.contains(e.target)) {
                side.classList.remove('is-open'); burger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Buttons with data-confirm (reject / cancel) ask first.
    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-confirm]');
        if (b && !window.confirm(b.getAttribute('data-confirm'))) { e.preventDefault(); }
    });

    // Prevent a second click while a change is being saved (and the email is being sent).
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form.dataset.busy === '1') { e.preventDefault(); return; }
        form.dataset.busy = '1';
        setTimeout(function () {
            form.querySelectorAll('button[type=submit]').forEach(function (btn) { btn.disabled = true; });
        }, 0);
    });
    // Back/forward cache: make sure buttons work again.
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { document.querySelectorAll('form').forEach(function (f) { f.dataset.busy = ''; f.querySelectorAll('button').forEach(function (b) { b.disabled = false; }); }); }
    });
})();
