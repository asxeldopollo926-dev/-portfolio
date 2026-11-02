/* =========================================================
   ASXEL — interactions
   Motion (motion.dev) + Lucide + effets inspirés de
   Magic UI, Aceternity UI et React Bits, portés en vanilla JS.
   ========================================================= */
(() => {
  const M = window.Motion || null;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(pointer: fine)').matches;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ---------- Lucide ---------- */
  window.lucide?.createIcons();

  /* ---------- Nav ---------- */
  const nav = $('#nav');
  const onScroll = () => nav.classList.toggle('scrolled', scrollY > 30);
  addEventListener('scroll', onScroll, { passive: true }); onScroll();
  const burger = $('#burger'), links = $('#navLinks');
  burger?.addEventListener('click', () => {
    const open = links.classList.toggle('open');
    document.body.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', open);
    burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    burger.innerHTML = `<i data-lucide="${open ? 'x' : 'menu'}"></i>`;
    window.lucide?.createIcons();
    if (open && M && !reduce) M.animate('#navLinks a', { opacity: [0, 1], x: [-30, 0] }, { delay: M.stagger(0.06, { start: 0.2 }), duration: 0.5 });
  });
  $$('#navLinks a').forEach(a => a.addEventListener('click', () => links.classList.contains('open') && burger.click()));
  addEventListener('resize', () => { if (innerWidth > 1024 && links.classList.contains('open')) burger.click(); });

  /* ---------- Photo « morph » : du hero jusqu'au centre du header ---------- */
  const morph = $('#morph'), morphImg = morph?.querySelector('img'), anchor = $('#photoAnchor');
  if (morph) {
    const AV = () => (innerWidth < 560 ? 40 : 46);            // taille de l'avatar dans le header
    const lerp = (a, b, t) => a + (b - a) * t;
    const ease = t => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
    let startOpacity = 1, ticking = false;
    const readOpacity = () => { if (anchor) startOpacity = parseFloat(getComputedStyle(anchor).opacity) || 1; };
    readOpacity(); addEventListener('resize', () => { readOpacity(); update(); });

    function update() {
      ticking = false;
      const n = nav.getBoundingClientRect(), size = AV();
      const end = { x: innerWidth / 2 - size / 2, y: n.top + n.height / 2 - size / 2, w: size, h: size };
      let p = 1, s = end;
      if (anchor) {
        const r = anchor.getBoundingClientRect();
        s = { x: r.left, y: r.top, w: r.width, h: r.height };
        // la photo arrive au header quand on a défilé ~60% du hero
        p = Math.min(1, Math.max(0, scrollY / (anchor.offsetHeight * 0.6)));
        // pendant le trajet, la photo part du point de départ « fixé » à l'écran (pas emportée par le scroll)
        s.y += scrollY * (1 - Math.min(1, scrollY / (anchor.offsetHeight * 0.6)));
      }
      const e = ease(p);
      const x = lerp(s.x, end.x, e), y = lerp(s.y, end.y, e), w = lerp(s.w, end.w, e), h = lerp(s.h, end.h, e);
      morph.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      morph.style.width = w + 'px';
      morph.style.height = h + 'px';
      morph.style.setProperty('--p', e.toFixed(3));
      morph.style.setProperty('--m', Math.max(0, (e - 0.65) / 0.35).toFixed(3)); // fondu doux jusqu'à la fin
      morph.style.opacity = lerp(startOpacity, 1, e);
      morphImg.style.transform = `scale(${1 + e * 0.9})`;
      morph.classList.toggle('docked', e > 0.55);
    }
    addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    nav.addEventListener('transitionend', update);
    update();
  }

  /* ---------- Icônes flottantes : parallaxe souris ---------- */
  const chips = $$('.chip');
  if (chips.length && fine && !reduce) addEventListener('pointermove', e => {
    const cx = e.clientX / innerWidth - 0.5, cy = e.clientY / innerHeight - 0.5;
    chips.forEach((c, i) => { const d = 14 + (i % 3) * 14; c.style.translate = `${-cx * d}px ${-cy * d}px`; });
  }, { passive: true });

  /* ---------- Clock (Cotonou, UTC+1) ---------- */
  const clock = $('#clock');
  if (clock) {
    const fmt = new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit', timeZone: 'Africa/Porto-Novo' });
    const tick = () => clock.textContent = fmt.format(new Date());
    tick(); setInterval(tick, 10000);
  }

  /* ---------- React Bits · DecryptedText ---------- */
  const glyphs = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789<>/#*+=';
  function scramble(el, delay = 0) {
    const text = el.dataset.text; if (reduce) { el.textContent = text; return; }
    let frame = 0; const total = 22 + text.length;
    el.textContent = text.replace(/\S/g, ' ');
    setTimeout(() => {
      const id = setInterval(() => {
        el.textContent = [...text].map((ch, i) => {
          if (ch === ' ') return ' ';
          const reveal = frame - i * 1.1;
          return reveal > 10 ? ch : reveal > 0 ? glyphs[(Math.random() * glyphs.length) | 0] : ' ';
        }).join('');
        if (++frame > total + 12) { clearInterval(id); el.textContent = text; }
      }, 34);
    }, delay);
  }
  $$('.scramble').forEach((el, i) => scramble(el, 350 + i * 260));

  /* ---------- Reveal + counters (Motion inView / Magic UI NumberTicker) ---------- */
  const countUp = el => {
    const target = +el.dataset.count;
    if (!M || reduce) { el.textContent = String(target).padStart(2, '0'); return; }
    M.animate(0, target, { duration: 1.6, ease: [0.2, 0.8, 0.2, 1], onUpdate: v => el.textContent = String(Math.round(v)).padStart(2, '0') });
  };

  if (M && !reduce) {
    const { animate, inView, stagger } = M;

    // Dot-matrix logo
    animate('.dot-logo span.on', { scale: [0, 1], opacity: [0, 1] }, { delay: stagger(0.045, { from: 'first' }), duration: 0.5, ease: [0.34, 1.56, 0.64, 1] });
    animate('.dot-logo .spark', { opacity: [0, 0.6, 0.15, 0.6] }, { duration: 2.4, repeat: Infinity, delay: stagger(0.4) });

    inView('.reveal', ({ target }) => {
      target.classList.add('in-view');
      const ctl = animate(target, { opacity: [0, 1], y: [28, 0] }, { duration: 0.9, ease: [0.2, 0.8, 0.2, 1], delay: (target.dataset.i || 0) * 0.08 });
      const done = () => { target.style.opacity = ''; target.style.transform = ''; };
      ctl.then(done);
      // sécurité : si l'animation est bloquée (onglet en arrière-plan, mobile lent…), on affiche quand même
      setTimeout(() => { try { ctl.complete(); } catch (_) {} done(); }, 2000);
      $$('[data-count]', target).forEach(countUp);
    }, { amount: 0.15 });

    // stagger index inside grids
    $$('.projects, .process, .wip-grid, .features, .widgets').forEach(g => [...g.children].forEach((c, i) => c.dataset.i = i));

  } else {
    $$('.reveal').forEach(el => { el.style.opacity = 1; el.style.transform = 'none'; el.classList.add('in-view'); });
    $$('.dot-logo span.on').forEach(s => s.style.transform = 'scale(1)');
    $$('[data-count]').forEach(countUp);
  }

  /* ---------- Aceternity · Spotlight card ---------- */
  $$('.spotlight').forEach(card => card.addEventListener('pointermove', e => {
    const r = card.getBoundingClientRect();
    card.style.setProperty('--mx', `${e.clientX - r.left}px`);
    card.style.setProperty('--my', `${e.clientY - r.top}px`);
  }));

  /* ---------- Aceternity · 3D tilt card ---------- */
  if (fine && !reduce) $$('.tilt').forEach(card => {
    card.addEventListener('pointermove', e => {
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
      card.style.transform = `perspective(1000px) rotateX(${-y * 5}deg) rotateY(${x * 5}deg) translateY(-4px)`;
    });
    card.addEventListener('pointerleave', () => card.style.transform = '');
  });

  /* ---------- React Bits · Magnet ---------- */
  if (fine && !reduce) $$('.magnetic').forEach(el => {
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      el.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.18}px, ${(e.clientY - r.top - r.height / 2) * 0.3}px)`;
    });
    el.addEventListener('pointerleave', () => { el.style.transition = 'transform .5s cubic-bezier(.2,.8,.2,1), background .3s, color .3s, box-shadow .3s'; el.style.transform = ''; });
    el.addEventListener('pointerenter', () => el.style.transition = 'background .3s, color .3s, box-shadow .3s');
  });

  /* ---------- Cursor glow ---------- */
  const glow = $('.cursor-glow');
  if (fine && glow) addEventListener('pointermove', e => { glow.style.left = e.clientX + 'px'; glow.style.top = e.clientY + 'px'; }, { passive: true });

  /* ---------- React Bits · ClickSpark ---------- */
  if (!reduce) addEventListener('click', e => {
    for (let i = 0; i < 8; i++) {
      const s = document.createElement('i');
      const a = (Math.PI * 2 * i) / 8;
      s.style.cssText = `position:fixed;left:${e.clientX}px;top:${e.clientY}px;width:2px;height:10px;background:#e4f24f;pointer-events:none;z-index:200;transform-origin:center;transform:translate(-50%,-50%) rotate(${a + Math.PI / 2}rad)`;
      document.body.appendChild(s);
      s.animate([
        { transform: `translate(-50%,-50%) rotate(${a + Math.PI / 2}rad) translateY(0)`, opacity: 1 },
        { transform: `translate(-50%,-50%) rotate(${a + Math.PI / 2}rad) translateY(-26px)`, opacity: 0 },
      ], { duration: 420, easing: 'cubic-bezier(.2,.8,.2,1)' }).onfinish = () => s.remove();
    }
  });

  /* ---------- React Bits · Dot Grid (hero) ---------- */
  const field = $('#dotField');
  if (field && !reduce) {
    const ctx = field.getContext('2d');
    let w, h, dots = [], mouse = { x: -999, y: -999 };
    const gap = 34, dpr = Math.min(devicePixelRatio, 2);
    const resize = () => {
      w = field.offsetWidth; h = field.offsetHeight;
      field.width = w * dpr; field.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      dots = [];
      for (let y = gap / 2; y < h; y += gap) for (let x = gap / 2; x < w; x += gap) dots.push({ x, y, ox: x, oy: y });
    };
    resize(); addEventListener('resize', resize);
    field.parentElement.addEventListener('pointermove', e => { const r = field.getBoundingClientRect(); mouse.x = e.clientX - r.left; mouse.y = e.clientY - r.top; });
    field.parentElement.addEventListener('pointerleave', () => mouse.x = mouse.y = -999);
    let visible = true;
    new IntersectionObserver(([en]) => visible = en.isIntersecting).observe(field);
    (function draw() {
      requestAnimationFrame(draw);
      if (!visible) return;
      ctx.clearRect(0, 0, w, h);
      for (const d of dots) {
        const dx = d.ox - mouse.x, dy = d.oy - mouse.y, dist = Math.hypot(dx, dy), R = 140;
        const f = dist < R ? (1 - dist / R) : 0;
        d.x += (d.ox + (dx / (dist || 1)) * f * 18 - d.x) * 0.15;
        d.y += (d.oy + (dy / (dist || 1)) * f * 18 - d.y) * 0.15;
        ctx.fillStyle = f > 0 ? `rgba(228,242,79,${0.25 + f * 0.75})` : 'rgba(255,255,255,0.13)';
        ctx.beginPath(); ctx.arc(d.x, d.y, 1 + f * 1.4, 0, 6.283); ctx.fill();
      }
    })();
  }

  /* ---------- Silk ribbons (process background) ---------- */
  const silk = $('#silk');
  if (silk) {
    const ctx = silk.getContext('2d');
    let w, h, t = 0, visible = false;
    const dpr = Math.min(devicePixelRatio, 2);
    const resize = () => { w = silk.offsetWidth; h = silk.offsetHeight; silk.width = w * dpr; silk.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); };
    resize(); addEventListener('resize', resize);
    new IntersectionObserver(([en]) => visible = en.isIntersecting).observe(silk);
    const ribbon = (offset, color, width, amp, speed) => {
      ctx.beginPath();
      for (let x = -50; x <= w + 50; x += 12) {
        const y = h * offset + Math.sin(x * 0.004 + t * speed) * amp + Math.sin(x * 0.009 - t * speed * 0.7) * amp * 0.45 + (x / w) * h * -0.25;
        x === -50 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
      }
      ctx.strokeStyle = color; ctx.lineWidth = width; ctx.stroke();
    };
    (function draw() {
      requestAnimationFrame(draw);
      if (!visible && t) return;
      t += reduce ? 0 : 0.008;
      ctx.clearRect(0, 0, w, h);
      ctx.filter = 'blur(28px)';
      ribbon(0.62, 'rgba(255,43,43,.55)', 70, 70, 1);
      ribbon(0.8, 'rgba(160,10,10,.6)', 110, 90, 0.7);
      ctx.filter = 'blur(6px)';
      ribbon(0.66, 'rgba(255,90,90,.35)', 6, 70, 1);
      ctx.filter = 'blur(1px)';
      ribbon(0.32, 'rgba(228,242,79,.55)', 1.2, 50, 0.6);
      ribbon(0.7, 'rgba(255,255,255,.12)', 1, 80, 0.9);
      ctx.filter = 'none';
      if (!t) t = 0.001;
    })();
  }

  /* ---------- Project filters ---------- */
  $$('.filters button').forEach(btn => btn.addEventListener('click', () => {
    $$('.filters button').forEach(b => b.classList.toggle('active', b === btn));
    const f = btn.dataset.filter;
    $$('.project').forEach(p => {
      const show = f === 'all' || p.dataset.cat === f;
      p.classList.toggle('hide', !show);
      if (show && M && !reduce) M.animate(p, { opacity: [0, 1], scale: [0.96, 1] }, { duration: 0.5 });
    });
  }));

})();
