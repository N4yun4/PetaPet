/**
 * PetaPet — Subtle Animations (yang normal-normal aja)
 */

/* ─────────────────────────────────
   1. FADE-IN CARDS ON LOAD
───────────────────────────────── */
(function fadeInCards() {
  const style = document.createElement('style');
  style.textContent = `
    .card, .stat-card, .alert {
      animation: fadeUp .4s ease both;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  `;
  document.head.appendChild(style);

  // Stagger delay tiap card
  document.querySelectorAll('.card, .stat-card').forEach((el, i) => {
    el.style.animationDelay = (i * 60) + 'ms';
  });
})();


/* ─────────────────────────────────
   2. COUNT-UP ANGKA STAT CARD
───────────────────────────────── */
(function countUp() {
  document.querySelectorAll('.stat-card h2').forEach(el => {
    const target = parseInt(el.textContent.trim(), 10);
    if (isNaN(target) || target === 0) return;
    el.textContent = '0';
    const duration = 800;
    const start = performance.now();
    function tick(now) {
      const p = Math.min((now - start) / duration, 1);
      const ease = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(ease * target);
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  });
})();


/* ─────────────────────────────────
   3. SMOOTH HOVER TABEL
───────────────────────────────── */
(function tableHover() {
  const style = document.createElement('style');
  style.textContent = `
    tbody tr { transition: background .15s ease; }
    tbody tr:hover { background: #f0f7f1 !important; }
  `;
  document.head.appendChild(style);
})();


/* ─────────────────────────────────
   4. INPUT FOCUS GLOW
───────────────────────────────── */
(function inputFocus() {
  const style = document.createElement('style');
  style.textContent = `
    .form-control, .form-select {
      transition: border-color .2s, box-shadow .2s;
    }
    .form-control:focus, .form-select:focus {
      border-color: #4f8a5b !important;
      box-shadow: 0 0 0 3px rgba(79,138,91,.18) !important;
    }
  `;
  document.head.appendChild(style);
})();


/* ─────────────────────────────────
   5. ALERT AUTO-DISMISS (success)
───────────────────────────────── */
(function autoDismiss() {
  document.querySelectorAll('.alert-success').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .4s ease';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 400);
    }, 3500);
  });
})();
