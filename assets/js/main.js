/* Dignity Brain Health: tiny vanilla JS (no frameworks). */
(function () {
  'use strict';

  // Sticky header shadow once the page scrolls
  var header = document.getElementById('site-header');
  var menuOpen = false;
  var onScroll = function () {
    if (!header) return;
    var scrolled = window.scrollY > 24;
    header.classList.toggle('is-scrolled', scrolled);
    header.classList.toggle('is-solid', scrolled || menuOpen);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu
  var toggle = document.getElementById('nav-toggle');
  var menu = document.getElementById('mobile-nav');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      toggle.setAttribute('aria-label', open ? 'Open menu' : 'Close menu');
      menu.classList.toggle('hidden', open);
      menuOpen = !open; onScroll();
      toggle.querySelector('.menu-open-icon').classList.toggle('hidden', !open);
      toggle.querySelector('.menu-close-icon').classList.toggle('hidden', open);
    });
    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) { toggle.click(); }
    });
  }

  // Service tabs in the "Get started" section
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.service-tab'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('.service-panel'));
  function selectService(key, focus) {
    if (!document.querySelector('[data-panel="' + key + '"]')) return;
    tabs.forEach(function (t) {
      var on = t.dataset.tab === key;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      if (on && focus) t.focus();
    });
    panels.forEach(function (p) { p.classList.toggle('js-hidden', p.dataset.panel !== key); });
    loadHubSpot(key);
  }
  tabs.forEach(function (t, i) {
    t.tabIndex = t.getAttribute('aria-selected') === 'true' ? 0 : -1;
    t.addEventListener('click', function () { selectService(t.dataset.tab); });
    t.addEventListener('keydown', function (e) {
      var dir = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
      if (!dir) return;
      e.preventDefault();
      selectService(tabs[(i + dir + tabs.length) % tabs.length].dataset.tab, true);
    });
  });
  // Any CTA with data-service preselects the matching form
  document.addEventListener('click', function (e) {
    var link = e.target.closest('a[data-service]');
    if (link) selectService(link.dataset.service);
  });

  // HubSpot: load the embed script only when the form section is near the viewport
  var hs = window.DBH_HUBSPOT || {};
  var hsLoaded = false, hsLoading = false, pending = [];
  function loadHubSpot(key) {
    var el = document.getElementById('hs-form-' + key);
    if (!el || el.dataset.rendered || !hs.portal_id) return;
    if (hsLoaded) return renderForm(el);
    pending.push(el);
    if (hsLoading) return;
    hsLoading = true;
    var s = document.createElement('script');
    s.src = 'https://js.hsforms.net/forms/embed/v2.js';
    s.async = true;
    s.onload = function () { hsLoaded = true; pending.forEach(renderForm); pending = []; };
    document.head.appendChild(s);
  }
  function renderForm(el) {
    if (el.dataset.rendered || !window.hbspt) return;
    el.dataset.rendered = '1';
    el.innerHTML = '';
    window.hbspt.forms.create({ region: hs.region || 'na1', portalId: hs.portal_id, formId: el.dataset.formId, target: '#' + el.id });
  }
  var start = document.getElementById('get-started');
  if (start && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries, obs) {
      if (entries[0].isIntersecting) {
        var active = document.querySelector('.service-tab[aria-selected="true"]');
        loadHubSpot(active ? active.dataset.tab : 'tms');
        obs.disconnect();
      }
    }, { rootMargin: '400px' }).observe(start);
  }

  // Review slider: native scroll-snap + arrows, dots and gentle autoplay
  document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var track = slider.querySelector('.slider-track');
    var slides = Array.prototype.slice.call(track.querySelectorAll('.slide'));
    var scope = slider.closest('section') || slider;
    var prev = scope.querySelector('.slider-prev');
    var next = scope.querySelector('.slider-next');
    var dotsWrap = slider.querySelector('.slider-dots');
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var dots = [];
    var timer = null;
    var paused = false;
    var visible = false;

    function step() {
      if (slides.length < 2) return track.clientWidth;
      return slides[1].offsetLeft - slides[0].offsetLeft;
    }
    function maxIndex() {
      var perView = Math.max(1, Math.round(track.clientWidth / step()));
      return Math.max(0, slides.length - perView);
    }
    function current() { return Math.min(maxIndex(), Math.round(track.scrollLeft / step())); }
    function goTo(i) {
      var max = maxIndex();
      if (i > max) i = 0;
      if (i < 0) i = max;
      track.scrollTo({ left: i * step(), behavior: reduce ? 'auto' : 'smooth' });
    }
    function buildDots() {
      var count = maxIndex() + 1;
      if (dots.length === count) return;
      dotsWrap.innerHTML = '';
      dots = [];
      for (var i = 0; i < count; i++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'flex h-6 min-w-[24px] items-center justify-center px-1';
        b.innerHTML = '<span class="block h-2.5 rounded-full bg-brand-200 transition-all duration-300"></span>';
        b.setAttribute('aria-label', 'Go to review ' + (i + 1));
        b.addEventListener('click', goTo.bind(null, i));
        dotsWrap.appendChild(b);
        dots.push(b);
      }
      dotsWrap.hidden = count < 2;
    }
    function update() {
      var c = current();
      dots.forEach(function (d, i) {
        var on = i === c;
        var pip = d.firstChild;
        pip.style.width = on ? '1.75rem' : '0.625rem';
        pip.classList.toggle('bg-brand-600', on);
        pip.classList.toggle('bg-brand-200', !on);
        d.setAttribute('aria-current', on ? 'true' : 'false');
      });
    }
    function play() {
      clearInterval(timer);
      if (reduce || paused || !visible) return;
      timer = setInterval(function () { goTo(current() + 1); }, 6000);
    }
    function pause() { paused = true; clearInterval(timer); }
    function resume() { paused = false; play(); }

    if (prev) prev.addEventListener('click', function () { goTo(current() - 1); play(); });
    if (next) next.addEventListener('click', function () { goTo(current() + 1); play(); });
    var raf;
    track.addEventListener('scroll', function () { cancelAnimationFrame(raf); raf = requestAnimationFrame(update); }, { passive: true });
    track.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current() + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(current() - 1); }
    });
    [slider, prev, next].forEach(function (el) {
      if (!el) return;
      el.addEventListener('mouseenter', pause);
      el.addEventListener('mouseleave', resume);
      el.addEventListener('focusin', pause);
      el.addEventListener('focusout', resume);
    });
    track.addEventListener('touchstart', pause, { passive: true });
    window.addEventListener('resize', function () { buildDots(); update(); });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) { visible = entries[0].isIntersecting; play(); }, { threshold: 0.3 }).observe(slider);
    }
    buildDots();
    update();
  });

  // Subtle fade-up on scroll
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // Services showcase (split tabs + photo panel on desktop, inline order on <1024px)
  var showcase = document.querySelector('[data-service-showcase]');
  if (showcase) {
    var svcTabs = Array.prototype.slice.call(showcase.querySelectorAll('[data-svc-tab]'));
    var svcPanels = Array.prototype.slice.call(showcase.querySelectorAll('[data-svc-panel]'));
    var svcBox = showcase.querySelector('[data-svc-panelbox]');
    var narrowMq = window.matchMedia('(max-width: 1023px)');
    var hoverMq = window.matchMedia('(hover: hover) and (min-width: 1024px)');
    var activeIdx = '0';

    function placePanels() {
      if (!svcBox) return;
      svcTabs.forEach(function (tab) {
        if (narrowMq.matches) tab.style.order = String(parseInt(tab.dataset.svcTab, 10) * 2);
        else tab.style.removeProperty('order');
      });
      if (narrowMq.matches) svcBox.style.order = String(parseInt(activeIdx, 10) * 2 + 1);
      else svcBox.style.removeProperty('order');
    }

    function showService(idx, focusTab) {
      activeIdx = String(idx);
      svcTabs.forEach(function (tab) {
        var on = tab.dataset.svcTab === activeIdx;
        tab.setAttribute('data-active', String(on));
        tab.setAttribute('aria-expanded', String(on));
        if (on && focusTab) tab.focus();
      });
      svcPanels.forEach(function (panel) {
        var on = panel.dataset.svcPanel === activeIdx;
        panel.setAttribute('data-active', String(on));
        panel.setAttribute('aria-hidden', String(!on));
      });
      placePanels();
    }

    svcTabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { showService(tab.dataset.svcTab); });
      tab.addEventListener('focus', function () { showService(tab.dataset.svcTab); });
      tab.addEventListener('mouseenter', function () {
        if (hoverMq.matches) showService(tab.dataset.svcTab);
      });
      tab.addEventListener('keydown', function (e) {
        var dir = (e.key === 'ArrowDown' || e.key === 'ArrowRight') ? 1 : (e.key === 'ArrowUp' || e.key === 'ArrowLeft') ? -1 : 0;
        if (!dir) return;
        e.preventDefault();
        var nextTab = svcTabs[(i + dir + svcTabs.length) % svcTabs.length];
        showService(nextTab.dataset.svcTab, true);
      });
    });

    if (narrowMq.addEventListener) narrowMq.addEventListener('change', placePanels);
    placePanels();
  }

  // Visit our office interactive photo switcher
  var office = document.querySelector('[data-office-gallery]');
  if (office) {
    var oSlides = Array.prototype.slice.call(office.querySelectorAll('[data-office-slide]'));
    var oThumbs = Array.prototype.slice.call(office.querySelectorAll('[data-office-thumb]'));
    var oPrev = office.querySelector('[data-office-prev]');
    var oNext = office.querySelector('[data-office-next]');
    var oTitle = office.querySelector('[data-office-title]');
    var oCaption = office.querySelector('[data-office-caption]');
    var oIdx = 0;

    function showOffice(idx) {
      oIdx = (idx + oSlides.length) % oSlides.length;
      oSlides.forEach(function (slide, i) {
        var on = i === oIdx;
        slide.setAttribute('data-active', String(on));
        slide.setAttribute('aria-hidden', String(!on));
        if (on) {
          if (oTitle) oTitle.textContent = slide.dataset.title || '';
          if (oCaption) oCaption.textContent = slide.dataset.caption || '';
        }
      });
      oThumbs.forEach(function (thumb, i) {
        var on = i === oIdx;
        thumb.setAttribute('data-active', String(on));
        thumb.setAttribute('aria-pressed', String(on));
      });
    }

    oThumbs.forEach(function (thumb, i) {
      thumb.addEventListener('click', function () { showOffice(i); });
    });
    if (oPrev) oPrev.addEventListener('click', function () { showOffice(oIdx - 1); });
    if (oNext) oNext.addEventListener('click', function () { showOffice(oIdx + 1); });
    office.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { e.preventDefault(); showOffice(oIdx - 1); }
      if (e.key === 'ArrowRight') { e.preventDefault(); showOffice(oIdx + 1); }
    });
  }
})();
