/* ============================================================
   Aurelia Hotels — Front-end interactivity
   ============================================================ */
(function () {
  'use strict';

  /* ---------- Toast system -------------------------------- */
  function toast(message, type = 'info', timeout = 4800) {
    ensureToastRegion();
    const region = document.getElementById('toast-region');
    const icons = {
      success: 'M9 12.75 11.25 15 15 9.75',
      error: 'M12 9v3.75m0 3.75h.008M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
      info: 'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.834a.75.75 0 0 0 1.073.84l.04-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
    };
    const el = document.createElement('div');
    el.className = 'toast ' + type;
    el.innerHTML =
      '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" style="width:1.4rem;height:1.4rem;flex:none;color:#c9a662">' +
      '<path stroke-linecap="round" stroke-linejoin="round" d="' + (icons[type] || icons.info) + '"/></svg>' +
      '<span class="text-sm leading-snug">' + escapeHtml(message) + '</span>' +
      '<button type="button" class="toast-close" aria-label="Dismiss">×</button>';
    el.querySelector('.toast-close').addEventListener('click', () => hide(el));
    region.appendChild(el);
    requestAnimationFrame(() => el.classList.add('show'));
    const t = setTimeout(() => hide(el), timeout);
    function hide(node) {
      clearTimeout(t);
      node.classList.remove('show');
      setTimeout(() => node.remove(), 500);
    }
  }
  function ensureToastRegion() {
    if (!document.getElementById('toast-region')) {
      const r = document.createElement('div');
      r.id = 'toast-region';
      r.setAttribute('role', 'status');
      r.setAttribute('aria-live', 'polite');
      document.body.appendChild(r);
    }
  }
  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({ '&':'&','<':'<','>':'>','"':'"',"'":'&#39;' }[c]));
  }

  /* render server-side flashes into toasts */
  function renderFlashes() {
    const meta = document.querySelector('meta[name="flashes"]');
    if (!meta) return;
    let arr;
    try { arr = JSON.parse(meta.content || '[]'); } catch (e) { return; }
    arr.forEach(f => toast(f.message, f.type));
  }

  /* ---------- Mobile menu --------------------------------- */
  function initMobileMenu() {
    const btn = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('mobileMenu');
    if (!btn || !menu) return;
    btn.addEventListener('click', () => {
      const open = menu.classList.toggle('open');
      menu.classList.toggle('closed', !open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      const icon = btn.querySelector('[data-icon]');
      if (icon) icon.innerHTML = open
        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>'
        : '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>';
    });
  }

  /* ---------- Header scroll state ------------------------- */
  function initHeaderScroll() {
    const header = document.getElementById('siteHeader');
    if (!header) return;
    const transparent = header.dataset.transparent === '1';
    function onScroll() {
      const y = window.scrollY;
      if (transparent) {
        if (y > 30) {
          header.classList.remove('bg-transparent', 'text-white');
          header.classList.add('bg-navy-900/95', 'backdrop-blur-md', 'text-white', 'shadow-lg', 'border-b', 'border-white/10');
        } else {
          header.classList.add('bg-transparent', 'text-white');
          header.classList.remove('bg-navy-900/95', 'backdrop-blur-md', 'shadow-lg', 'border-b', 'border-white/10');
        }
      }
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Image gallery (hotel detail) --------------- */
  function initGallery() {
    const root = document.querySelector('[data-gallery]');
    if (!root) return;
    const thumbs = root.querySelectorAll('[data-thumb]');
    const main = root.querySelector('[data-main]');
    const mainCaption = root.querySelector('[data-main-caption]');
    thumbs.forEach(t => {
      t.addEventListener('click', () => {
        const src = t.getAttribute('data-full');
        const cap = t.getAttribute('data-caption');
        main.src = src;
        main.classList.remove('img-fade'); void main.offsetWidth; main.classList.add('img-fade');
        thumbs.forEach(x => x.classList.remove('ring-2','ring-gold'));
        t.classList.add('ring-2','ring-gold');
        if (mainCaption && cap) mainCaption.textContent = cap;
      });
    });
  }

  /* ---------- Date helpers -------------------------------- */
  function tomorrow(offset = 1) {
    const d = new Date();
    d.setDate(d.getDate() + offset);
    return d.toISOString().split('T')[0];
  }
  function fillDefaultDates() {
    const ci = document.querySelector('input[name="check_in"]');
    const co = document.querySelector('input[name="check_out"]');
    if (ci && !ci.value) ci.value = tomorrow(1);
    if (co && !co.value) co.value = tomorrow(3);
  }
  function linkDates() {
    const ci = document.querySelector('input[name="check_in"]');
    const co = document.querySelector('input[name="check_out"]');
    if (!ci || !co) return;
    ci.addEventListener('change', () => {
      if (ci.value) {
        const min = ci.value;
        co.min = min;
        if (!co.value || co.value <= min) co.value = tomorrow(3).replace(tomorrowDateBase(), min);
      }
    });
  }
  function tomorrowDateBase() { return ''; }

  /* ---------- Price slider (search) ----------------------- */
  function initPriceSlider() {
    const slider = document.getElementById('priceRange');
    const display = document.getElementById('priceDisplay');
    const hidden = document.getElementById('priceMax');
    if (!slider || !display) return;
    function fmt(v) { return '$' + Number(v).toLocaleString(); }
    slider.addEventListener('input', () => {
      display.textContent = fmt(slider.value);
      if (hidden) hidden.value = slider.value;
    });
  }

  /* ---------- Star rating picker -------------------------- */
  function starBadge(r) {
    return '★'.repeat(r) + '☆'.repeat(5 - r);
  }

  /* ---------- Booking live price calc -------------------- */
  function initBookingCalc() {
    const form = document.getElementById('bookingForm');
    if (!form) return;
    const ci = form.querySelector('[name="check_in"]');
    const co = form.querySelector('[name="check_out"]');
    const ppn = Number(form.dataset.ppn || 0);
    const nightsOut = document.getElementById('nightsOut');
    const totalOut = document.getElementById('totalOut');
    const totalInput = form.querySelector('[name="total_amount"]');
    const nightsInput = form.querySelector('[name="nights"]');
    function recalc() {
      if (!ci.value || !co.value) return;
      const d1 = new Date(ci.value), d2 = new Date(co.value);
      const nights = Math.round((d2 - d1) / 86400000);
      const n = nights > 0 ? nights : 0;
      if (nightsOut) nightsOut.textContent = n + (n === 1 ? ' night' : ' nights');
      const total = ppn * n;
      if (totalOut) totalOut.textContent = '$' + total.toLocaleString();
      if (nightsInput) nightsInput.value = n;
      if (totalInput) totalInput.value = total;
    }
    [ci, co].forEach(el => el && el.addEventListener('change', recalc));
    recalc();
  }

  /* ---------- Booking multi-step nav ---------------------- */
  function initSteps() {
    const root = document.getElementById('stepper');
    if (!root) return;
    const steps = Array.from(root.querySelectorAll('[data-step]'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));
    const nextBtns = root.querySelectorAll('[data-next]');
    const prevBtns = root.querySelectorAll('[data-prev]');
    let current = 0;
    function show(i) {
      steps.forEach((s, idx) => s.classList.toggle('hidden', idx !== i));
      indicators.forEach((ind, idx) => {
        const done = idx < i, active = idx === i;
        ind.classList.toggle('bg-navy-900', done || active);
        ind.classList.toggle('text-white', done || active);
        ind.classList.toggle('bg-cream', !(done || active));
        ind.classList.toggle('text-navy-900', !(done || active));
        ind.classList.toggle('border-gold', active);
      });
      current = i;
      root.scrollIntoView({ behavior: 'smooth', block: 'start' });
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function validateStep(i) {
      const step = steps[i];
      let ok = true;
      step.querySelectorAll('[required]').forEach(field => {
        const wrap = field.closest('.field') || field.parentElement;
        if (!field.value || (field.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(field.value))) {
          field.classList.add('input-error'); ok = false;
          if (wrap) wrap.querySelector('.err-msg')?.classList.remove('hidden');
        } else {
          field.classList.remove('input-error');
          if (wrap) wrap.querySelector('.err-msg')?.classList.add('hidden');
        }
      });
      if (!ok) toast('Please complete all required fields.', 'error');
      return ok;
    }
    nextBtns.forEach(b => b.addEventListener('click', () => { if (validateStep(current)) show(current + 1); }));
    prevBtns.forEach(b => b.addEventListener('click', () => show(current - 1)));
    show(0);
  }

  /* ---------- Generic form validation hooks --------------- */
  function initForms() {
    document.querySelectorAll('form[data-validate]').forEach(form => {
      form.addEventListener('submit', (e) => {
        let ok = true;
        form.querySelectorAll('[required]').forEach(field => {
          const valid = field.value && !(field.type === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(field.value));
          field.classList.toggle('input-error', !valid);
          const wrap = field.closest('.field');
          if (wrap) wrap.querySelector('.err-msg')?.classList.toggle('hidden', !!valid);
          if (!valid) ok = false;
        });
        if (!ok) {
          e.preventDefault();
          toast('Please fix the highlighted fields.', 'error');
        }
      });
    });
  }

  /* ---------- Newsletter (demo) --------------------------- */
  function initNewsletter() {
    const f = document.getElementById('newsletterForm');
    if (!f) return;
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = f.querySelector('[name="email"]');
      if (email && /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value)) {
        toast('Thank you — you are subscribed to our letter.', 'success');
        f.reset();
      } else {
        toast('Please enter a valid email.', 'error');
      }
    });
  }

  /* ---------- Lazy fade-in on scroll ---------------------- */
  function initReveal() {
    const els = document.querySelectorAll('[data-reveal]');
    if (!els.length || !('IntersectionObserver' in window)) {
      els.forEach(e => e.classList.add('fade-in'));
      return;
    }
    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) { en.target.classList.add('fade-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    els.forEach(e => io.observe(e));
  }

  /* ---------- Initialise ---------------------------------- */
  document.addEventListener('DOMContentLoaded', () => {
    renderFlashes();
    initMobileMenu();
    initHeaderScroll();
    initGallery();
    fillDefaultDates();
    linkDates();
    initPriceSlider();
    initBookingCalc();
    initSteps();
    initForms();
    initNewsletter();
    initReveal();
  });

  // expose for inline scripts if needed
  window.Aurelia = { toast };
})();
