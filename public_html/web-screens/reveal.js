/* Premium motion: scroll-reveal frames/cards + number count-up.
   Gated by body.reveal-on so the page is fully visible without JS. */
(function () {
  if (!('IntersectionObserver' in window)) return;
  document.body.classList.add('reveal-on');

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      countUp(e.target);
      io.unobserve(e.target);
    });
  }, { threshold: 0.16, rootMargin: '0px 0px -7% 0px' });

  document.querySelectorAll('.frame, .mod-card, .lib-hero').forEach(function (el) { io.observe(el); });

  function easeOutCubic(p) { return 1 - Math.pow(1 - p, 3); }

  function countUp(scope) {
    var sel = '.s4value,.mc-value,.pm-val,.dh-num,.pcomp-lbl .n,.lib-stats .num';
    scope.querySelectorAll(sel).forEach(function (el) {
      if (el.dataset.cu) return;
      var m = el.textContent.trim().match(/^(\d+)(%?)$/);   // pure int or int% only
      if (!m) return;
      el.dataset.cu = '1';
      el.classList.add('counting');
      var target = +m[1], suf = m[2], dur = 950, t0 = null;
      el.textContent = '0' + suf;
      function step(ts) {
        if (!t0) t0 = ts;
        var p = Math.min(1, (ts - t0) / dur);
        el.textContent = Math.round(target * easeOutCubic(p)) + suf;
        if (p < 1) requestAnimationFrame(step); else el.textContent = target + suf;
      }
      requestAnimationFrame(step);
    });
  }
})();
