/* ============================================================
   JOURNAL — Interactions
   Theme toggle · Reading progress · Back-to-top · Scroll reveal
   ============================================================ */

(function () {
  'use strict';

  /* ---------- Theme toggle ---------- */
  const root = document.documentElement;
  const toggleBtn = document.getElementById('themeToggle');
  const themeIcon = document.getElementById('themeIcon');

  function syncIcon() {
    if (!themeIcon) return;
    themeIcon.className = root.getAttribute('data-theme') === 'dark'
      ? 'bi bi-sun'
      : 'bi bi-moon-stars';
  }
  syncIcon();

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('journal-theme', next); } catch (e) {}
      syncIcon();
    });
  }

  /* ---------- Reading progress ---------- */
  const progressTop = document.getElementById('progressTop');
  if (progressTop) {
    const updateProgress = function () {
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const percent = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
      progressTop.style.width = percent + '%';
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress);
    updateProgress();
  }

  /* ---------- Back to top ---------- */
  const toTop = document.getElementById('toTop');
  if (toTop) {
    window.addEventListener('scroll', function () {
      toTop.classList.toggle('show', window.scrollY > 400);
    }, { passive: true });

    toTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- Reveal on scroll ---------- */
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

    document.querySelectorAll('.reveal').forEach(function (el, i) {
      el.style.transitionDelay = (i % 4) * 60 + 'ms';
      observer.observe(el);
    });
  } else {
    // Fallback: show everything if IntersectionObserver isn't supported
    document.querySelectorAll('.reveal').forEach(function (el) {
      el.classList.add('in');
    });
  }

  /* ---------- Mobile nav icon toggle (optional polish) ---------- */
  const navToggle = document.querySelector('[data-bs-target="#navMenu"]');
  const navMenu = document.getElementById('navMenu');
  if (navToggle && navMenu) {
    navMenu.addEventListener('show.bs.collapse', function () {
      const i = navToggle.querySelector('i');
      if (i) i.className = 'bi bi-x-lg';
    });
    navMenu.addEventListener('hide.bs.collapse', function () {
      const i = navToggle.querySelector('i');
      if (i) i.className = 'bi bi-list';
    });
  }
})();