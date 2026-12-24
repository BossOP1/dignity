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

  // Cookie consent. Choice is kept in localStorage ("dbh-consent").
  // Tags that need consent go in as <script type="text/plain" data-consent="analytics|marketing">;
  // they run only after the visitor agrees. Google Consent Mode is updated too.
  (function () {
    var KEY = 'dbh-consent', VERSION = 1;
    var box = document.getElementById('cookie-consent');
    if (!box) return;
    var prefs = document.getElementById('cookie-prefs');
    var btn = function (a) { return box.querySelector('[data-consent-action="' + a + '"]'); };
    var toggles = Array.prototype.slice.call(box.querySelectorAll('[data-consent-toggle]'));

    function read() {
      try { var c = JSON.parse(localStorage.getItem(KEY)); return c && c.v === VERSION ? c : null; } catch (e) { return null; }
    }
    function apply(c) {
      var a = c.analytics ? 'granted' : 'denied', m = c.marketing ? 'granted' : 'denied';
      if (typeof window.gtag === 'function') {
        window.gtag('consent', 'update', { analytics_storage: a, ad_storage: m, ad_user_data: m, ad_personalization: m });
      }
      document.querySelectorAll('script[type="text/plain"][data-consent]').forEach(function (old) {
        if (!c[old.dataset.consent]) return;
        var s = document.createElement('script');
        Array.prototype.forEach.call(old.attributes, function (at) {
          if (at.name !== 'type' && at.name !== 'data-consent') s.setAttribute(at.name, at.value);
        });
        s.text = old.text;
        old.replaceWith(s);
      });
      document.dispatchEvent(new CustomEvent('dbh:consent', { detail: c }));
    }
    function save(analytics, marketing) {
      var c = { v: VERSION, analytics: !!analytics, marketing: !!marketing, date: new Date().toISOString() };
      try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {}
      apply(c);
      close();
    }
    function showPrefs(on) {
      prefs.classList.toggle('hidden', !on);
      btn('save').classList.toggle('hidden', !on);
      btn('customize').classList.toggle('hidden', on);
      btn('customize').setAttribute('aria-expanded', String(on));
    }
    function open(withPrefs) {
      var c = read() || {};
      toggles.forEach(function (t) { t.checked = !!c[t.dataset.consentToggle]; });
      showPrefs(!!withPrefs);
      box.classList.remove('hidden');
      if (withPrefs) (toggles[0] || btn('save')).focus();
    }
    function close() { box.classList.add('hidden'); }
    function val(k) { var t = box.querySelector('[data-consent-toggle="' + k + '"]'); return t && t.checked; }

    btn('accept').addEventListener('click', function () { save(true, true); });
    btn('reject').addEventListener('click', function () { save(false, false); });
    btn('customize').addEventListener('click', function () { showPrefs(true); (toggles[0] || btn('save')).focus(); });
    btn('save').addEventListener('click', function () { save(val('analytics'), val('marketing')); });
    document.addEventListener('click', function (e) {
      if (e.target.closest('[data-cookie-settings]')) { e.preventDefault(); open(true); }
    });

    var saved = read();
    if (saved) apply(saved); else open(false);
    window.dbhConsent = { get: read, open: function () { open(true); } };
  })();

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
  // Contact page: /contact-us/#form-<key> opens that service's form (linked from the homepage)
  function formFromHash() {
    var m = /^#form-([a-z]+)$/.exec(location.hash);
    if (!m || !document.querySelector('[data-panel="' + m[1] + '"]')) return;
    selectService(m[1]);
    var block = document.querySelector('[data-hs-forms]');
    var section = block && block.closest('section');
    if (section) section.scrollIntoView({ block: 'start' });
  }
  formFromHash();
  window.addEventListener('hashchange', formFromHash);

  // HubSpot: load the embed script (current "hs-form-frame" forms) once a form block nears the viewport.
  // The script renders every .hs-form-frame on the page, including those in hidden tab panels.
  var hs = window.DBH_HUBSPOT || {};
  var hsLoading = false;
  function loadHubSpot() {
    if (hsLoading || !hs.portal_id || !document.querySelector('.hs-form-frame')) return;
    hsLoading = true;
    var s = document.createElement('script');
    s.src = 'https://js.hsforms.net/forms/embed/' + encodeURIComponent(hs.portal_id) + '.js';
    s.defer = true;
    document.head.appendChild(s);
  }
  var hsBlock = document.querySelector('[data-hs-forms]');
  if (hsBlock && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries, obs) {
      if (entries[0].isIntersecting) { loadHubSpot(); obs.disconnect(); }
    }, { rootMargin: '400px' }).observe(hsBlock);
  } else if (hsBlock) {
    loadHubSpot();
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

  // Services tabs (one detail card at a time)
  var svc = document.querySelector('[data-svc]');
  if (svc) {
    var svcTabs = Array.prototype.slice.call(svc.querySelectorAll('[data-svc-tab]'));
    var svcPanels = Array.prototype.slice.call(svc.querySelectorAll('[data-svc-panel]'));
    function showSvc(key, focus) {
      svcTabs.forEach(function (t) {
        var on = t.dataset.svcTab === key;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        if (on && focus) t.focus();
      });
      svcPanels.forEach(function (p) { p.classList.toggle('js-hidden', p.dataset.svcPanel !== key); });
    }
    svcTabs.forEach(function (t, i) {
      t.addEventListener('click', function () { showSvc(t.dataset.svcTab); });
      t.addEventListener('keydown', function (e) {
        var dir = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (!dir) return;
        e.preventDefault();
        showSvc(svcTabs[(i + dir + svcTabs.length) % svcTabs.length].dataset.svcTab, true);
      });
    });
    // Links like /#service-medication open that service's tab and scroll to the section
    // (nav, footer and other pages link here until the service pages exist).
    var svcSection = document.getElementById('services');
    function openSvcFromHash(hash) {
      var m = /^#service-([a-z]+)$/.exec(hash || '');
      if (!m || !svc.querySelector('[data-svc-panel="' + m[1] + '"]')) return false;
      showSvc(m[1]);
      if (svcSection) svcSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      return true;
    }
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href*="#service-"]');
      if (!a || a.pathname !== location.pathname) return;
      if (openSvcFromHash(a.hash)) {
        e.preventDefault();
        history.replaceState(null, '', a.hash);   // the mobile menu closes itself on link clicks
      }
    });
    if (location.hash) setTimeout(function () { openSvcFromHash(location.hash); }, 0);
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
