/* ============================================================
   Bodhira LMS — Premium Motion Enhancements
   Dependency-free progressive enhancement. Pairs with the
   "PREMIUM MOTION + DEPTH LAYER" in app-web/styles.css.
   Everything here is additive and FOUC-safe: it only ever
   hides content that is already below the fold.
   ============================================================ */
(function () {
  'use strict';

  var reduce = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ready = function (fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  };

  /* ---- 1. Scroll reveal (below-the-fold blocks only) ------ */
  function initReveal() {
    if (reduce || !('IntersectionObserver' in window)) return;
    var selectors = [
      '.section', '.pov-bottom', '.pov-grid', '.card-grid-3',
      '.grid', '.quiz-q', '.lesson-row', '.pb-card', '.ach-card',
      '[data-reveal]'
    ];
    var vh = window.innerHeight || document.documentElement.clientHeight;
    var seen = new Set();
    var targets = [];
    selectors.forEach(function (sel) {
      document.querySelectorAll(sel).forEach(function (el) {
        if (seen.has(el) || el.closest('.sidebar')) return;
        // Only animate things that start below the fold — avoids any flash.
        var top = el.getBoundingClientRect().top;
        if (top > vh * 0.9) { seen.add(el); targets.push(el); }
      });
    });
    if (!targets.length) return;

    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('in');
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    targets.forEach(function (el, i) {
      el.classList.add('reveal');
      if (i % 4 === 1) el.classList.add('d1');
      else if (i % 4 === 2) el.classList.add('d2');
      else if (i % 4 === 3) el.classList.add('d3');
      io.observe(el);
    });
  }

  /* ---- 2. Animated counters ------------------------------- */
  function animateCount(el) {
    var raw = el.getAttribute('data-pm-raw');
    if (raw == null) { raw = el.textContent.trim(); el.setAttribute('data-pm-raw', raw); }
    // prefix (non-digits) + integer (with commas) + suffix (non-digits)
    var m = raw.match(/^(\D*)(\d[\d,]*)(\D*)$/);
    if (!m) return;
    var prefix = m[1], digits = m[2], suffix = m[3];
    var hasComma = digits.indexOf(',') !== -1;
    var target = parseInt(digits.replace(/,/g, ''), 10);
    if (!isFinite(target) || target <= 0) return;
    var dur = Math.min(1500, 500 + target * 6);
    var start = null;
    var fmt = function (n) {
      var s = hasComma ? n.toLocaleString('en-US') : String(n);
      return prefix + s + suffix;
    };
    function step(ts) {
      if (start === null) start = ts;
      var p = Math.min(1, (ts - start) / dur);
      var eased = 1 - Math.pow(1 - p, 3); // easeOutCubic
      el.textContent = fmt(Math.round(eased * target));
      if (p < 1) requestAnimationFrame(step);
      else el.textContent = raw;
    }
    requestAnimationFrame(step);
  }

  function initCounters() {
    if (reduce) return;
    var sel = '.s4value, .dh-num, .pm-val, .mc-score, .mc-value, .pcomp-lbl .n, .stat-cell .value, .result-hero .score';
    var els = [].slice.call(document.querySelectorAll(sel)).filter(function (el) {
      return /^\D*\d[\d,]*\D*$/.test(el.textContent.trim()) &&
             el.textContent.indexOf('/') === -1;
    });
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) { els.forEach(animateCount); return; }
    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { animateCount(e.target); obs.unobserve(e.target); }
      });
    }, { threshold: 0.5 });
    els.forEach(function (el) { io.observe(el); });
  }

  /* ---- 3. Button ripple ----------------------------------- */
  function initRipple() {
    if (reduce) return;
    document.addEventListener('pointerdown', function (ev) {
      var btn = ev.target.closest('.btn, .btn-violet, .lx-submit');
      if (!btn) return;
      var r = btn.getBoundingClientRect();
      var size = Math.max(r.width, r.height);
      var s = document.createElement('span');
      s.className = 'pm-ripple';
      s.style.width = s.style.height = size + 'px';
      s.style.left = (ev.clientX - r.left - size / 2) + 'px';
      s.style.top = (ev.clientY - r.top - size / 2) + 'px';
      btn.appendChild(s);
      setTimeout(function () { s.remove(); }, 620);
    }, { passive: true });
  }

  /* ---- 4. Pointer tilt on interactive cards --------------- */
  function initTilt() {
    if (reduce || matchMedia('(hover: none)').matches) return;
    var cards = document.querySelectorAll('.subject-card, .metric-card');
    cards.forEach(function (card) {
      card.classList.add('tilt');
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        var px = (e.clientX - r.left) / r.width - 0.5;
        var py = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform =
          'perspective(700px) rotateX(' + (-py * 5).toFixed(2) + 'deg) rotateY(' +
          (px * 6).toFixed(2) + 'deg) translateY(-3px)';
      });
      card.addEventListener('pointerleave', function () { card.style.transform = ''; });
    });
  }

  /* ---- 5. Hero parallax on mouse -------------------------- */
  function initParallax() {
    if (reduce || matchMedia('(hover: none)').matches) return;
    var hero = document.querySelector('.hero-card, .lx-scene');
    if (!hero) return;
    var main = hero.closest('.main') || document.body;
    main.addEventListener('pointermove', function (e) {
      var r = main.getBoundingClientRect();
      var px = (e.clientX - r.left) / r.width - 0.5;
      var py = (e.clientY - r.top) / r.height - 0.5;
      hero.style.setProperty('transform', 'translate(' + (px * 6).toFixed(1) + 'px,' + (py * 5).toFixed(1) + 'px)');
      hero.style.transition = 'transform .25s var(--ease-out)';
    });
  }

  /* ---- 6. Mobile sidebar drawer --------------------------- */
  function initSidebar() {
    var sidebar = document.querySelector('.app-shell .sidebar');
    if (!sidebar) return;
    var css = document.createElement('style');
    css.textContent =
      '@media(max-width:900px){' +
      '.app-shell .sidebar{position:fixed;top:0;left:0;height:100vh;width:262px;z-index:120;' +
      'transform:translateX(-100%);transition:transform .32s var(--ease-out);box-shadow:0 24px 60px rgba(0,0,0,.4)}' +
      '.app-shell.pm-nav-open .sidebar{transform:none}' +
      '.pm-burger{position:fixed;top:14px;left:14px;z-index:115;width:44px;height:44px;border:none;cursor:pointer;' +
      'border-radius:13px;background:var(--brand-grad,#2A0E13);color:#E2B873;font-size:19px;display:flex;' +
      'align-items:center;justify-content:center;box-shadow:var(--shadow-md)}' +
      '.pm-scrim{position:fixed;inset:0;background:rgba(20,8,10,.5);backdrop-filter:blur(3px);z-index:118;' +
      'opacity:0;visibility:hidden;transition:opacity .3s}' +
      '.app-shell.pm-nav-open .pm-scrim{opacity:1;visibility:visible}' +
      '.main{padding-top:64px!important}}' +
      '@media(min-width:901px){.pm-burger,.pm-scrim{display:none}}';
    document.head.appendChild(css);

    var shell = document.querySelector('.app-shell');
    var burger = document.createElement('button');
    burger.className = 'pm-burger'; burger.setAttribute('aria-label', 'Menu'); burger.innerHTML = '☰';
    var scrim = document.createElement('div'); scrim.className = 'pm-scrim';
    document.body.appendChild(burger); document.body.appendChild(scrim);
    var toggle = function (open) { shell.classList.toggle('pm-nav-open', open); burger.innerHTML = open ? '✕' : '☰'; };
    burger.addEventListener('click', function () { toggle(!shell.classList.contains('pm-nav-open')); });
    scrim.addEventListener('click', function () { toggle(false); });
    sidebar.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { toggle(false); });
    });
  }

  /* ---- 7. Toast API --------------------------------------- */
  function ensureToastHost() {
    var host = document.getElementById('pm-toasts');
    if (!host) { host = document.createElement('div'); host.id = 'pm-toasts'; document.body.appendChild(host); }
    return host;
  }
  window.pmToast = function (msg, type) {
    var host = ensureToastHost();
    var t = document.createElement('div');
    t.className = 'pm-toast ' + (type || 'ok');
    var ic = type === 'err' ? '⚠️' : type === 'ai' ? '🤖' : '✅';
    t.innerHTML = '<span class="ic">' + ic + '</span><span>' + msg + '</span>';
    host.appendChild(t);
    setTimeout(function () {
      t.classList.add('out');
      setTimeout(function () { t.remove(); }, 320);
    }, 3600);
  };

  /* ---- 8b. Theme (dark / light / classic) ---------------- */
  window.pmSetTheme = function (name) {
    var root = document.documentElement;
    if (name === 'dark' || name === 'light') root.setAttribute('data-theme', name);
    else { root.removeAttribute('data-theme'); name = 'classic'; }
    try { localStorage.setItem('bodhira-theme', name); } catch (e) {}
    document.querySelectorAll('[data-theme-opt]').forEach(function (el) {
      el.classList.toggle('active', el.getAttribute('data-theme-opt') === name);
    });
    return name;
  };
  // apply saved theme ASAP (also handled inline in <head> to avoid flash)
  (function () {
    try {
      var saved = localStorage.getItem('bodhira-theme');
      if (saved === 'dark' || saved === 'light') document.documentElement.setAttribute('data-theme', saved);
    } catch (e) {}
  })();

  /* ---- 8c. Card color mode (plain / colorful) ----------- */
  window.pmSetCards = function (mode) {
    var root = document.documentElement;
    if (mode === 'colorful') root.setAttribute('data-cards', 'colorful');
    else { root.removeAttribute('data-cards'); mode = 'plain'; }
    try { localStorage.setItem('bodhira-cards', mode); } catch (e) {}
    document.querySelectorAll('[data-cards-opt]').forEach(function (el) {
      el.classList.toggle('active', el.getAttribute('data-cards-opt') === mode);
    });
    return mode;
  };
  (function () {
    try { if (localStorage.getItem('bodhira-cards') === 'colorful') document.documentElement.setAttribute('data-cards', 'colorful'); } catch (e) {}
  })();

  /* ---- 8. Active-link smooth scroll-into-view in sidebar -- */
  function initActiveNav() {
    var active = document.querySelector('.sidebar .nav-link.active');
    if (active && active.scrollIntoView) {
      try { active.scrollIntoView({ block: 'nearest' }); } catch (e) {}
    }
  }

  ready(function () {
    initReveal();
    initCounters();
    initRipple();
    initTilt();
    initParallax();
    initSidebar();
    initActiveNav();
  });
})();
