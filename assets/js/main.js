/* =====================================================================
   Premium Restaurant Website  --  Front-end interactions
   ===================================================================== */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ----- Sticky header on scroll ----- */
    var header = document.querySelector('.site-header');
    function onScroll() {
      if (!header) return;
      if (window.scrollY > 40) header.classList.add('scrolled');
      else header.classList.remove('scrolled');
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ----- Mobile nav toggle ----- */
    var toggle = document.querySelector('.nav-toggle');
    var menu = document.querySelector('.nav-menu');
    var backdrop = document.querySelector('.nav-backdrop');
    function closeNav() {
      if (toggle) toggle.classList.remove('open');
      if (menu) menu.classList.remove('open');
      if (backdrop) backdrop.classList.remove('show');
      document.body.classList.remove('nav-open');
    }
    if (toggle && menu) {
      toggle.addEventListener('click', function () {
        var open = menu.classList.toggle('open');
        toggle.classList.toggle('open', open);
        if (backdrop) backdrop.classList.toggle('show', open);
        document.body.classList.toggle('nav-open', open);
      });
      menu.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', closeNav);
      });
    }
    if (backdrop) backdrop.addEventListener('click', closeNav);

    /* ----- Reveal on scroll ----- */
    var reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && reveals.length) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      reveals.forEach(function (el) { io.observe(el); });
    } else {
      reveals.forEach(function (el) { el.classList.add('in'); });
    }

    /* ----- FAQ accordion ----- */
    document.querySelectorAll('.faq-q').forEach(function (q) {
      q.addEventListener('click', function () {
        var item = q.closest('.faq-item');
        var isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(function (i) { i.classList.remove('open'); });
        if (!isOpen) item.classList.add('open');
      });
    });

    /* ----- Menu filter + search ----- */
    var chips = document.querySelectorAll('.filter-chips .chip');
    var searchInput = document.querySelector('#menuSearch');
    var dishes = document.querySelectorAll('[data-dish]');
    var noResults = document.querySelector('.no-results');
    var activeCat = 'all';
    var activeType = 'all';

    function applyFilters() {
      var term = (searchInput && searchInput.value || '').toLowerCase().trim();
      var visible = 0;
      dishes.forEach(function (d) {
        var cat = d.getAttribute('data-cat') || '';
        var type = d.getAttribute('data-type') || '';
        var name = (d.getAttribute('data-name') || '').toLowerCase();
        var okCat = activeCat === 'all' || cat === activeCat;
        var okType = activeType === 'all' || type === activeType;
        var okTerm = !term || name.indexOf(term) !== -1;
        var show = okCat && okType && okTerm;
        d.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      if (noResults) noResults.style.display = visible === 0 ? 'block' : 'none';
    }

    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        var group = chip.getAttribute('data-group') || 'cat';
        chip.parentElement.querySelectorAll('.chip').forEach(function (c) { c.classList.remove('active'); });
        chip.classList.add('active');
        if (group === 'type') activeType = chip.getAttribute('data-filter');
        else activeCat = chip.getAttribute('data-filter');
        applyFilters();
      });
    });
    if (searchInput) searchInput.addEventListener('input', applyFilters);

    /* ----- Lightbox gallery ----- */
    var galleryItems = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));
    var lightbox = document.querySelector('.lightbox');
    if (galleryItems.length && lightbox) {
      var lbImg = lightbox.querySelector('img');
      var current = 0;
      function openLb(i) {
        current = i;
        lbImg.src = galleryItems[i].getAttribute('data-full') || galleryItems[i].querySelector('img').src;
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
      }
      function closeLb() {
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
      }
      function step(dir) {
        current = (current + dir + galleryItems.length) % galleryItems.length;
        openLb(current);
      }
      galleryItems.forEach(function (item, i) {
        item.addEventListener('click', function () { openLb(i); });
      });
      lightbox.querySelector('.lb-close').addEventListener('click', closeLb);
      var prev = lightbox.querySelector('.lb-prev');
      var next = lightbox.querySelector('.lb-next');
      if (prev) prev.addEventListener('click', function (e) { e.stopPropagation(); step(-1); });
      if (next) next.addEventListener('click', function (e) { e.stopPropagation(); step(1); });
      lightbox.addEventListener('click', function (e) { if (e.target === lightbox) closeLb(); });
      document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'Escape') closeLb();
        if (e.key === 'ArrowLeft') step(-1);
        if (e.key === 'ArrowRight') step(1);
      });
    }

    /* ----- Booking date: set min to today ----- */
    var dateInput = document.querySelector('input[type="date"][name="booking_date"]');
    if (dateInput) {
      var today = new Date().toISOString().split('T')[0];
      dateInput.setAttribute('min', today);
    }

    /* ----- Active nav link highlight by path ----- */
    var path = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-menu a').forEach(function (a) {
      var href = a.getAttribute('href') || '';
      if (href.indexOf(path) !== -1 && path !== '') a.classList.add('active');
    });

    /* ----- Current year in footer ----- */
    document.querySelectorAll('[data-year]').forEach(function (el) {
      el.textContent = new Date().getFullYear();
    });

  });
})();
