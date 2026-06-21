/* Game-feel login interactions: starfield, typewriter, parallax, toggles */
(function () {
  // ── Starfield ──
  document.querySelectorAll('.gl-stars').forEach((box) => {
    const n = 55;
    let html = '';
    for (let i = 0; i < n; i++) {
      const sz = (Math.random() * 2 + 1).toFixed(1);
      html += `<i style="left:${(Math.random()*100).toFixed(2)}%;top:${(Math.random()*100).toFixed(2)}%;`
            + `width:${sz}px;height:${sz}px;animation-delay:${(Math.random()*3).toFixed(2)}s;opacity:${(Math.random()*.6+.2).toFixed(2)}"></i>`;
    }
    box.innerHTML = html;
  });

  // ── Typewriter ──
  document.querySelectorAll('[data-type]').forEach((el) => {
    let phrases;
    try { phrases = JSON.parse(el.getAttribute('data-type')); } catch (e) { phrases = [el.textContent]; }
    let p = 0, c = 0, del = false;
    const tick = () => {
      const word = phrases[p];
      c += del ? -1 : 1;
      el.innerHTML = `<span class="cur">${word.slice(0, c)}</span><span style="opacity:.5">▌</span>`;
      if (!del && c === word.length) { del = true; return setTimeout(tick, 1400); }
      if (del && c === 0) { del = false; p = (p + 1) % phrases.length; }
      setTimeout(tick, del ? 38 : 70);
    };
    tick();
  });

  // ── Pointer parallax ──
  document.querySelectorAll('.gl-root').forEach((root) => {
    root.addEventListener('pointermove', (e) => {
      const r = root.getBoundingClientRect();
      const dx = (e.clientX - r.left) / r.width - 0.5;
      const dy = (e.clientY - r.top) / r.height - 0.5;
      root.querySelectorAll('.gl-blob').forEach((b, i) => {
        const f = (i + 1) * 14;
        b.style.translate = `${dx * f}px ${dy * f}px`;
      });
      const scene = root.querySelector('.gl-core-wrap');
      if (scene) scene.style.translate = `${dx * -18}px ${dy * -18}px`;
    });
  });

  // ── Role pills ──
  document.querySelectorAll('.gl-roles').forEach((grp) => {
    grp.querySelectorAll('.gl-role').forEach((r) => {
      r.addEventListener('click', () => {
        grp.querySelectorAll('.gl-role').forEach((x) => x.classList.remove('active'));
        r.classList.add('active');
      });
    });
  });

  // ── Password eye (game + cinematic) ──
  document.querySelectorAll('.gl-input .eye, .cin-input .eye').forEach((btn) => {
    btn.addEventListener('click', () => {
      const inp = btn.parentElement.querySelector('input');
      if (!inp) return;
      const show = inp.type === 'password';
      inp.type = show ? 'text' : 'password';
      btn.textContent = show ? '🙈' : '👁';
    });
  });

  // ── Cinematic role tabs ──
  document.querySelectorAll('.cin-tabs').forEach((grp) => {
    grp.querySelectorAll('.cin-tab').forEach((t) => {
      t.addEventListener('click', () => {
        grp.querySelectorAll('.cin-tab').forEach((x) => x.classList.remove('active'));
        t.classList.add('active');
      });
    });
  });
})();
