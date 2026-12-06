/**
 * AWIVEST prototype behaviour, adapted for multi-page WordPress.
 * Single-page switching (hash routing / popstate) removed: every former in-page
 * link is now a real URL rendered by PHP, which also marks the current item.
 * Kept: mobile menu, mobile submenu, desktop dropdown, accordions, investment/event/gallery
 * filters, gallery lightbox, search overlay, toast, image error flagging.
 * Inline onclick handlers from the prototype are bound here instead.
 */
(function () {
  'use strict';
  var cfg = window.awivestProto || { urls: {}, searchUrl: '/?s=' };

  function toggleMobileSubmenu(btn) {
    var group = btn.closest('.mobile-nav-group');
    if (!group) return;
    var open = group.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Collapse Past Events submenu' : 'Expand Past Events submenu');
  }
  function setMobileMenu(open) {
    var nav = document.getElementById('mobileNav');
    var btn = document.querySelector('.menu-toggle');
    if (!nav || !btn) return;
    nav.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    btn.textContent = open ? '\u00d7' : '\u2630';
    document.body.classList.toggle('mobile-menu-open', open);
  }
  function toggleMobile() {
    var nav = document.getElementById('mobileNav');
    if (nav) setMobileMenu(!nav.classList.contains('open'));
  }
  function closeLightbox() {
    var lb = document.getElementById('lightbox');
    if (lb) lb.classList.remove('open');
  }
  function toast(msg) {
    var t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.style.display = 'block';
    clearTimeout(window.toastTimer);
    window.toastTimer = setTimeout(function () { t.style.display = 'none'; }, 3800);
  }
  function openSearch() {
    var s = document.getElementById('searchbox');
    if (!s) return;
    s.classList.add('open');
    var i = document.getElementById('searchInput');
    if (i) i.focus();
  }
  function closeSearch() {
    var s = document.getElementById('searchbox');
    if (s) s.classList.remove('open');
  }
  function runSearch() {
    var input = document.getElementById('searchInput');
    var raw = input ? input.value.trim() : '';
    var q = raw.toLowerCase();
    var map = [['about', 'about'], ['mission', 'about'], ['values', 'about'], ['invest', 'investments'], ['bond', 'investments'], ['stock', 'investments'], ['portal', 'portal'], ['login', 'portal'], ['register', 'portal'], ['summit', 'events'], ['event', 'events'], ['conference', 'conference2019'], ['2019', 'conference2019'], ['2025', 'summit2025'], ['gallery', 'gallery'], ['photo', 'gallery'], ['news', 'news'], ['contact', 'contact'], ['email', 'contact']];
    var found = null;
    for (var k = 0; k < map.length; k++) { if (q.indexOf(map[k][0]) !== -1) { found = map[k]; break; } }
    closeSearch();
    if (found && cfg.urls[found[1]]) { window.location.href = cfg.urls[found[1]]; return; }
    // No keyword match: fall back to the real WordPress search (the prototype showed the home page).
    window.location.href = cfg.searchUrl + encodeURIComponent(raw);
  }
  // Keep the prototype's global names available for any inline usage.
  window.toggleMobileSubmenu = toggleMobileSubmenu;
  window.setMobileMenu = setMobileMenu;
  window.toggleMobile = toggleMobile;
  window.closeLightbox = closeLightbox;
  window.toast = toast;
  window.openSearch = openSearch;
  window.closeSearch = closeSearch;
  window.runSearch = runSearch;

  function each(sel, fn) { Array.prototype.forEach.call(document.querySelectorAll(sel), fn); }

  function init() {
    var menuBtn = document.querySelector('.menu-toggle');
    if (menuBtn) menuBtn.addEventListener('click', toggleMobile);
    each('.mobile-submenu-toggle', function (b) { b.addEventListener('click', function () { toggleMobileSubmenu(b); }); });
    each('.js-open-search', function (b) { b.addEventListener('click', openSearch); });
    each('.js-run-search', function (b) { b.addEventListener('click', runSearch); });
    each('.js-close-search', function (b) { b.addEventListener('click', closeSearch); });
    var si = document.getElementById('searchInput');
    if (si) si.addEventListener('keydown', function (e) { if (e.key === 'Enter') runSearch(); });
    var lb = document.getElementById('lightbox');
    if (lb) lb.addEventListener('click', closeLightbox);

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setMobileMenu(false); closeSearch(); } });
    // 1.7.1: sponsor logo carousel - 5 visible, arrows, swipe, gentle autoplay (paused on hover/focus or reduced motion).
    each('.sponsors-grouped .sponsors-grid, .sponsors-grouped .strategic-grid', function (strip) {
      if (strip.dataset.carousel) return;
      strip.dataset.carousel = '1';
      var wrap = document.createElement('div');
      wrap.className = 'logo-carousel';
      strip.parentNode.insertBefore(wrap, strip);
      wrap.appendChild(strip);
      function step() { var img = strip.querySelector('img'); return img ? img.getBoundingClientRect().width + 16 : strip.clientWidth / 5; }
      function go(dir) {
        var max = strip.scrollWidth - strip.clientWidth - 2;
        if (dir > 0 && strip.scrollLeft >= max) { strip.scrollTo({ left: 0 }); return; }
        if (dir < 0 && strip.scrollLeft <= 2) { strip.scrollTo({ left: max }); return; }
        strip.scrollBy({ left: dir * step() });
      }
      [['prev', -1, '\u2039', 'Previous logos'], ['next', 1, '\u203a', 'Next logos']].forEach(function (b) {
        var btn = document.createElement('button');
        btn.type = 'button'; btn.className = 'logo-nav ' + b[0]; btn.textContent = b[2]; btn.setAttribute('aria-label', b[3]);
        btn.addEventListener('click', function () { go(b[1]); });
        wrap.appendChild(btn);
      });
      function syncStatic() { wrap.classList.toggle('is-static', strip.scrollWidth <= strip.clientWidth + 4); }
      syncStatic(); window.addEventListener('resize', syncStatic); window.addEventListener('load', syncStatic);
      /* 1.8.6: re-check once each logo has loaded (slow connections measured an empty strip and hid the arrows) */
      strip.querySelectorAll('img').forEach(function (im) { if (!im.complete) { im.addEventListener('load', syncStatic); } });
      if (window.ResizeObserver) { new ResizeObserver(syncStatic).observe(strip); }
      var paused = false;
      ['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) { wrap.addEventListener(ev, function () { paused = true; }, { passive: true }); });
      ['mouseleave', 'focusout'].forEach(function (ev) { wrap.addEventListener(ev, function () { paused = false; }); });
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!reduce) { setInterval(function () { if (!paused && strip.scrollWidth > strip.clientWidth + 4) go(1); }, 3500); }
    });
    var sb = document.getElementById('searchbox');
    if (sb) sb.addEventListener('click', function (e) { if (e.target === sb) closeSearch(); });
    document.addEventListener('click', function (e) {
      var nav = document.getElementById('mobileNav');
      var header = document.querySelector('header.nav');
      if (nav && nav.classList.contains('open') && header && !header.contains(e.target)) setMobileMenu(false);
    });
    // Close the mobile menu when a link inside it is followed (the prototype did this when switching pages).
    each('#mobileNav a', function (a) { a.addEventListener('click', function () { setMobileMenu(false); }); });

    each('.acc-trigger', function (b) { b.addEventListener('click', function () { b.parentElement.classList.toggle('open'); }); });

    // Prototype-only tabs and demo forms: harmless no-ops when the markup is absent.
    each('[data-tab]', function (b) {
      b.addEventListener('click', function () {
        each('[data-tab]', function (x) { x.classList.toggle('active', x === b); });
        var lp = document.getElementById('loginPanel'), rp = document.getElementById('registerPanel');
        if (lp) lp.style.display = b.dataset.tab === 'login' ? 'block' : 'none';
        if (rp) rp.style.display = b.dataset.tab === 'register' ? 'block' : 'none';
      });
    });
    each('.demo-form', function (f) {
      f.addEventListener('submit', function (e) {
        e.preventDefault();
        var s = f.querySelector('.success'), b = f.querySelector('button[type=submit]');
        if (s) s.style.display = 'block';
        if (b) b.textContent = 'Submitted \u2713';
      });
    });

    // Investments category filter (all / markets / liquid / alternatives).
    each('[data-filter]', function (b) {
      b.addEventListener('click', function () {
        each('[data-filter]', function (x) { x.classList.toggle('active', x === b); });
        each('#assetGrid .card', function (c) { c.style.display = b.dataset.filter === 'all' || c.dataset.category === b.dataset.filter ? '' : 'none'; });
      });
    });
    each('[data-event-filter]', function (b) {
      b.addEventListener('click', function () {
        each('[data-event-filter]', function (x) { x.classList.toggle('active', x === b); });
        each('#eventGrid [data-event]', function (c) { c.style.display = b.dataset.eventFilter === 'all' || c.dataset.event === b.dataset.eventFilter ? '' : 'none'; });
      });
    });
    each('[data-gallery-filter]', function (b) {
      b.addEventListener('click', function () {
        each('[data-gallery-filter]', function (x) { x.classList.toggle('active', x === b); });
        each('[data-gallery-year]', function (g) { g.style.display = b.dataset.galleryFilter === 'all' || g.dataset.galleryYear === b.dataset.galleryFilter ? '' : 'none'; });
      });
    });

    // 1.8.0 gallery: collapse long event grids, lightbox with previous/next, counter and caption.
    // 1.8.1 gallery: album preview (feature photo + four), "View the full album" / "Show less", no photo counts.
    each('.gallery-year-grid', function (grid) {
      var items = grid.querySelectorAll(':scope > button');
      if (items.length > 5) {
        grid.classList.add('is-collapsed');
        var more = document.createElement('div'); more.className = 'gy-more';
        var btn = document.createElement('button'); btn.type = 'button'; btn.textContent = 'View the full album';
        btn.addEventListener('click', function () {
          var open = grid.classList.toggle('is-collapsed');
          btn.textContent = open ? 'View the full album' : 'Show less';
          if (open) { var top = grid.closest('.gallery-year'); if (top) top.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
        more.appendChild(btn); grid.parentNode.appendChild(more);
      }
    });
    var lbList = [], lbIndex = 0, lbTitle = '';
    var lbImg = document.getElementById('lightboxImg');
    var lbMeta = null;
    if (lb && lbImg) {
      [['lb-nav lb-prev', '\u2039', 'Previous photo', -1], ['lb-nav lb-next', '\u203a', 'Next photo', 1]].forEach(function (d) {
        var b = document.createElement('button'); b.type = 'button'; b.className = d[0]; b.textContent = d[1]; b.setAttribute('aria-label', d[2]);
        b.addEventListener('click', function (e) { e.stopPropagation(); showLb(lbIndex + d[3]); });
        lb.appendChild(b);
      });
      lbMeta = document.createElement('div'); lbMeta.className = 'lb-meta'; lb.appendChild(lbMeta);
      lbImg.addEventListener('click', function (e) { e.stopPropagation(); });
      var sx = null;
      lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
      lb.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 45) showLb(lbIndex + (dx < 0 ? 1 : -1)); sx = null; });
      document.addEventListener('keydown', function (e) {
        if (!lb.classList.contains('open')) return;
        if (e.key === 'ArrowRight') showLb(lbIndex + 1);
        if (e.key === 'ArrowLeft') showLb(lbIndex - 1);
        if (e.key === 'Escape') lb.classList.remove('open');
      });
    }
    function showLb(i) {
      if (!lbList.length || !lbImg) return;
      lbIndex = (i + lbList.length) % lbList.length;
      var image = lbList[lbIndex].querySelector('img');
      if (!image) return;
      lbImg.src = image.getAttribute('data-full') || image.currentSrc || image.src;
      lbImg.alt = image.alt || 'AWIVEST gallery photograph';
      if (lbMeta) lbMeta.textContent = lbTitle;
    }
    function openLightboxFrom(button, event) {
      if (event) event.stopPropagation();
      var grid = button.parentNode;
      lbList = grid ? Array.prototype.slice.call(grid.querySelectorAll(':scope > button')) : [button];
      var block = button.closest('.gallery-year');
      var h = block ? block.querySelector('h2') : null;
      lbTitle = h ? h.textContent : '';
      if (lb) { showLb(lbList.indexOf(button)); lb.classList.add('open'); }
    }
    each('#galleryGrid button, .gallery-year-grid button', function (b) { b.addEventListener('click', function (e) { openLightboxFrom(b, e); }); });

    // Desktop "Past events" dropdown.
    each('.nav-drop-trigger', function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var wrap = btn.closest('.nav-dropdown');
        var open = wrap.classList.toggle('open');
        btn.setAttribute('aria-expanded', String(open));
      });
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.nav-dropdown')) each('.nav-dropdown.open', function (d) {
        d.classList.remove('open');
        var tr = d.querySelector('.nav-drop-trigger');
        if (tr) tr.setAttribute('aria-expanded', 'false');
      });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { closeSearch(); closeLightbox(); each('.nav-dropdown.open', function (d) { d.classList.remove('open'); }); }
    });

    each('img', function (img) {
      img.addEventListener('error', function () {
        img.classList.add('image-load-error');
        img.setAttribute('data-image-error', 'true');
      }, { once: true });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
