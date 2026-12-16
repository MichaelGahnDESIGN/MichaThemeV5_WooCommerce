/* MichaThemeV5 - Woo: Glocke nur sichtbar wenn echte Einträge, Herzen nach Ajax abgleichen. Keine Drittanbieter. */
(function () {
  'use strict';

  // Glocke aus MGD Notification Center - Plugin zeigt sie auch bei 0 Einträgen, deshalb Wrapper hidden
  function watchBell(wrap) {
    var list = wrap.querySelector('.mgd-notification-center__list');
    if (!list) { return; }
    function check() { wrap.hidden = list.children.length === 0; }
    check();
    if (typeof MutationObserver !== 'undefined') {
      new MutationObserver(check).observe(list, { childList: true });
    }
  }
  // Menue-Knopf am Handy: Menue auf/zu, Esc schliesst, Fokus zurueck auf den Knopf
  function burger(btn) {
    var nav = document.getElementById(btn.getAttribute('aria-controls'));
    if (!nav) { return; }
    var openLabel = btn.getAttribute('aria-label');
    function set(open) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? btn.getAttribute('data-label-close') : openLabel);
      nav.classList.toggle('is-open', open);
    }
    btn.addEventListener('click', function () { set(btn.getAttribute('aria-expanded') !== 'true'); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') { set(false); btn.focus(); }
    });
    // beim Wechsel auf breit wieder zu, sonst bleibt is-open haengen
    if (window.matchMedia) {
      window.matchMedia('(min-width: 48rem)').addEventListener('change', function (m) { if (m.matches) { set(false); } });
    }
  }
  function init() {
    document.querySelectorAll('[data-mt-notify-item]').forEach(watchBell);
    document.querySelectorAll('.mt-burger').forEach(burger);
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }

  // Woo lädt Karten per Ajax nach (jQuery-Event)
  if (window.jQuery) {
    window.jQuery(document.body).on('updated_wc_div wc_fragments_refreshed', function () {
      document.dispatchEvent(new Event('mt:favs-sync'));
    });
  }

  // Galerie: Pfeile mittig aufs Hauptbild, auch bei nicht quadratischen Bildern
  var gal = document.querySelector('.woocommerce-product-gallery');
  if (gal && 'ResizeObserver' in window) {
    var setH = function () {
      var vp = gal.querySelector('.flex-viewport');
      if (vp) { gal.style.setProperty('--mt-gallery-h', vp.offsetHeight + 'px'); }
    };
    new ResizeObserver(setH).observe(gal);
    if (window.jQuery) { window.jQuery(gal).on('wc-product-gallery-after-init', setH); }
  }

  // Vorschau-Zeile läuft mit, aktives Bild immer sichtbar (nur die Zeile scrollt, nicht die Seite)
  if (gal && 'MutationObserver' in window) {
    new MutationObserver(function (list) {
      list.forEach(function (m) {
        var img = m.target;
        if (!img.classList || !img.classList.contains('flex-active')) { return; }
        var row = img.closest('.flex-control-thumbs');
        var li = img.parentElement;
        if (!row || !li) { return; }
        var l = li.offsetLeft - row.offsetLeft;
        if (l < row.scrollLeft || l + li.offsetWidth > row.scrollLeft + row.clientWidth) {
          row.scrollTo({ left: Math.max(0, l - (row.clientWidth - li.offsetWidth) / 2), behavior: 'smooth' });
        }
      });
    }).observe(gal, { subtree: true, attributes: true, attributeFilter: ['class'] });
  }
})();

// Footer: am Handy starten die Gruppen zugeklappt (ohne JS bleiben sie offen)
(function () {
  'use strict';
  var mq = window.matchMedia('(max-width: 768px)');
  document.querySelectorAll('details[data-mt-fcol]').forEach(function (d) {
    if (mq.matches) { d.open = false; }
    // am Rechner immer offen (auch per Tastatur nicht zuklappen)
    d.addEventListener('toggle', function () { if (!mq.matches && !d.open) { d.open = true; } });
  });
})();

// Lese-Layout: Tabellen wischbar, ab 4 Zwischenueberschriften die Liste "Auf dieser Seite" (laeuft beim Lesen mit)
(function () {
  'use strict';
  var MIN = 4;
  document.querySelectorAll('[data-mt-prose]').forEach(function (prose) {
    prose.querySelectorAll('table').forEach(function (t) {
      if (t.parentElement.classList.contains('mt-table-scroll')) { return; }
      var w = document.createElement('div');
      w.className = 'mt-table-scroll';
      w.tabIndex = 0;
      t.parentNode.insertBefore(w, t);
      w.appendChild(t);
    });
    var hs = Array.prototype.filter.call(prose.querySelectorAll('h2'), function (h) { return h.textContent.trim() !== ''; });
    var box = prose.closest('.mt-read');
    // Schalter content_toc in MGD Tools aus > keine Liste
    if (hs.length < MIN || !box || document.documentElement.getAttribute('data-mt-content-toc') === '0') { return; }
    var nav = document.createElement('nav');
    nav.className = 'mt-toc';
    nav.setAttribute('aria-label', document.documentElement.lang.indexOf('de') === 0 ? 'Auf dieser Seite' : 'On this page');
    var title = document.createElement('p');
    title.className = 'mt-toc__title';
    title.textContent = nav.getAttribute('aria-label');
    var ul = document.createElement('ul');
    var links = [];
    hs.forEach(function (h, i) {
      if (!h.id) { h.id = 'mt-abschnitt-' + (i + 1); }
      var a = document.createElement('a');
      a.href = '#' + h.id;
      a.textContent = h.textContent.trim();
      var li = document.createElement('li');
      li.appendChild(a);
      ul.appendChild(li);
      links.push(a);
    });
    nav.appendChild(title);
    nav.appendChild(ul);
    box.appendChild(nav);
    box.classList.add('mt-read--toc');
    if (!('IntersectionObserver' in window)) { return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) { return; }
        links.forEach(function (a) { a.removeAttribute('aria-current'); });
        var on = links[hs.indexOf(e.target)];
        if (on) { on.setAttribute('aria-current', 'true'); }
      });
    }, { rootMargin: '0px 0px -70% 0px' });
    hs.forEach(function (h) { io.observe(h); });
  });
})();
