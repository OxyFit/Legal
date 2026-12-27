/* OxyFit Legal — mobile navigation drawer and print action. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  function initMenu() {
    var sidebar = $('#legal-sidebar');
    var btn = $('[data-legal-menu]');
    var scrim = $('[data-legal-scrim]');
    if (!sidebar || !btn) return;
    function setOpen(open) {
      sidebar.classList.toggle('is-open', open);
      if (scrim) scrim.classList.toggle('is-visible', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.classList.toggle('legal-menu-open', open);
    }
    btn.addEventListener('click', function () { setOpen(!sidebar.classList.contains('is-open')); });
    if (scrim) scrim.addEventListener('click', function () { setOpen(false); });
    $$('#legal-sidebar a').forEach(function (a) {
      a.addEventListener('click', function () { if (window.innerWidth <= 900) setOpen(false); });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 900) setOpen(false); });
  }

  function initPrint() {
    $$('[data-legal-print]').forEach(function (btn) {
      btn.addEventListener('click', function () { window.print(); });
    });
  }

  function boot() { initMenu(); initPrint(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
  else boot();
})();
