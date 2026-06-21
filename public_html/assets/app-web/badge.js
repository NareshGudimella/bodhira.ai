/* ============================================================
   Bodhira LMS — Badge Celebration
   Dependency-free confetti + medal motion for the full-screen
   achievement reveal. Lazy-loaded only on the quiz-result page
   when a newly-earned badge is flashed to the session.
   ============================================================ */
(function () {
  'use strict';
  var root = document.getElementById('badge-celebration');
  if (!root) return;

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var medal  = document.getElementById('bc-medal');
  var canvas = root.querySelector('.bc-confetti');

  // lock background scroll while the overlay is open
  var prevOverflow = document.body.style.overflow;
  document.body.style.overflow = 'hidden';

  function cssVar(name, fallback) {
    var v = getComputedStyle(root).getPropertyValue(name).trim();
    return v || fallback;
  }

  /* ---- 1. Reveal sequence: float + progress + XP count-up ---- */
  function start() {
    if (medal) setTimeout(function () { medal.classList.add('bc-float'); }, 1200);

    // progress bar: from -> to
    var fill = root.querySelector('.bc-progress-fill');
    if (fill) {
      var from = +root.getAttribute('data-from') || 0;
      var to   = +root.getAttribute('data-to') || 0;
      fill.style.width = from + '%';
      requestAnimationFrame(function () { requestAnimationFrame(function () { fill.style.width = to + '%'; }); });
    }

    // XP count-up
    var xpEl = root.querySelector('.bc-xp-num');
    if (xpEl) {
      var target = +xpEl.getAttribute('data-to') || 0;
      if (reduce || target <= 0) { xpEl.textContent = target; }
      else {
        var dur = 1100, st = null, delay = 1450;
        var step = function (ts) {
          if (st === null) st = ts;
          var p = Math.min(1, (ts - st) / dur);
          xpEl.textContent = Math.round((1 - Math.pow(1 - p, 3)) * target);
          if (p < 1) requestAnimationFrame(step);
        };
        setTimeout(function () { requestAnimationFrame(step); }, delay);
      }
    }
  }

  /* ---- 2. Confetti burst (canvas) ---- */
  function confetti() {
    if (reduce || !canvas || !canvas.getContext) return;
    var ctx = canvas.getContext('2d');
    var DPR = Math.min(2, window.devicePixelRatio || 1);
    function resize() { canvas.width = innerWidth * DPR; canvas.height = innerHeight * DPR; ctx.setTransform(DPR, 0, 0, DPR, 0, 0); }
    resize(); window.addEventListener('resize', resize);

    var colors = [cssVar('--t1', '#FFF1C9'), cssVar('--t2', '#F5C84B'), cssVar('--t3', '#C9982E'),
                  '#FFFFFF', '#A78BFA', '#4ADE80', '#F472B6', '#60A5FA'];
    var P = [], cx = innerWidth / 2, cy = innerHeight * 0.4;
    function spawn(n, burst) {
      for (var i = 0; i < n; i++) {
        var a = Math.random() * Math.PI * 2, sp = burst ? (6 + Math.random() * 9) : (2 + Math.random() * 3);
        P.push({
          x: burst ? cx : Math.random() * innerWidth, y: burst ? cy : -20,
          vx: burst ? Math.cos(a) * sp : (Math.random() - 0.5) * 2,
          vy: burst ? Math.sin(a) * sp - 4 : (2 + Math.random() * 3),
          g: 0.12 + Math.random() * 0.1, w: 6 + Math.random() * 7, h: 8 + Math.random() * 8,
          rot: Math.random() * 6.28, vr: (Math.random() - 0.5) * 0.3,
          color: colors[(Math.random() * colors.length) | 0], life: 1,
          shape: Math.random() < 0.35 ? 'circle' : 'rect'
        });
      }
    }
    spawn(150, true);                                   // big burst
    var drips = setInterval(function () { spawn(8, false); }, 180);
    setTimeout(function () { clearInterval(drips); }, 2200);

    var stop = false, fade = 0;
    setTimeout(function () { fade = 1; }, 3600);
    (function frame() {
      ctx.clearRect(0, 0, innerWidth, innerHeight);
      for (var i = P.length - 1; i >= 0; i--) {
        var p = P[i];
        p.vy += p.g; p.x += p.vx; p.y += p.vy; p.rot += p.vr; p.vx *= 0.995;
        if (fade) p.life -= 0.02;
        if (p.y > innerHeight + 40 || p.life <= 0) { P.splice(i, 1); continue; }
        ctx.save(); ctx.globalAlpha = Math.max(0, p.life); ctx.translate(p.x, p.y); ctx.rotate(p.rot); ctx.fillStyle = p.color;
        if (p.shape === 'circle') { ctx.beginPath(); ctx.arc(0, 0, p.w / 2, 0, 6.28); ctx.fill(); }
        else ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
        ctx.restore();
      }
      if (!stop && (P.length || !fade)) requestAnimationFrame(frame);
      else ctx.clearRect(0, 0, innerWidth, innerHeight);
    })();
    setTimeout(function () { stop = true; }, 6000);
  }

  /* ---- 3. Premium sound (Web Audio arpeggio) ---- */
  function chime() {
    if (reduce) return;
    try {
      var AC = window.AudioContext || window.webkitAudioContext; if (!AC) return;
      var ac = new AC();
      var notes = [523.25, 659.25, 783.99, 1046.5]; // C5 E5 G5 C6
      notes.forEach(function (f, i) {
        var o = ac.createOscillator(), g = ac.createGain();
        o.type = 'triangle'; o.frequency.value = f;
        var t = ac.currentTime + i * 0.12;
        g.gain.setValueAtTime(0, t);
        g.gain.linearRampToValueAtTime(0.18, t + 0.02);
        g.gain.exponentialRampToValueAtTime(0.0001, t + 0.5);
        o.connect(g); g.connect(ac.destination); o.start(t); o.stop(t + 0.55);
      });
      // shimmer tail
      var o2 = ac.createOscillator(), g2 = ac.createGain();
      o2.type = 'sine'; o2.frequency.value = 1568;
      var tt = ac.currentTime + 0.5;
      g2.gain.setValueAtTime(0, tt); g2.gain.linearRampToValueAtTime(0.06, tt + 0.05);
      g2.gain.exponentialRampToValueAtTime(0.0001, tt + 0.9);
      o2.connect(g2); g2.connect(ac.destination); o2.start(tt); o2.stop(tt + 1);
    } catch (e) {}
  }

  /* ---- 4. 3D tilt + click-to-expand ---- */
  function interactions() {
    if (medal && !matchMedia('(hover: none)').matches && !reduce) {
      medal.addEventListener('pointermove', function (e) {
        if (medal.classList.contains('bc-expanded')) return;
        var r = medal.getBoundingClientRect();
        var px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
        medal.style.transform = 'perspective(700px) rotateX(' + (-py * 16).toFixed(1) + 'deg) rotateY(' + (px * 16).toFixed(1) + 'deg)';
        medal.classList.remove('bc-float');
      });
      medal.addEventListener('pointerleave', function () {
        medal.style.transform = ''; medal.classList.add('bc-float');
      });
    }
    if (medal) medal.addEventListener('click', function () { medal.classList.toggle('bc-expanded'); chime(); });
  }

  /* ---- 5. Close handling ---- */
  function close() {
    root.classList.add('bc-closing');
    document.body.style.overflow = prevOverflow;
    setTimeout(function () { root.remove(); }, 400);
  }
  var skip = document.getElementById('bc-skip');
  if (skip) skip.addEventListener('click', close);
  root.addEventListener('click', function (e) { if (e.target === root) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });

  /* ---- go ---- */
  start();
  setTimeout(confetti, 250);
  interactions();
  // attempt sound; if blocked by autoplay policy, retry on first interaction
  chime();
  var armed = false;
  function armSound() { if (armed) return; armed = true; chime(); window.removeEventListener('pointerdown', armSound); }
  window.addEventListener('pointerdown', armSound, { once: true });
})();
