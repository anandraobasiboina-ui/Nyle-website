'use strict';

(() => {
  const search = document.getElementById('catalogSearch');
  const courseCards = Array.from(document.querySelectorAll('#coursesGrid .program-card'));
  const noResults = document.getElementById('noCourseResults');
  const tabs = Array.from(document.querySelectorAll('.type-tab'));
  const formHeading = document.getElementById('formHeading');
  const programLabel = document.getElementById('programLabel');
  const menuButton = document.querySelector('.mobile-menu-toggle');
  const nav = document.querySelector('.nav-links');
  const header = document.getElementById('siteHeader');
  const scrollProgress = document.getElementById('scrollProgress');
  const backToTop = document.getElementById('backToTop');
  const navAnchors = Array.from(document.querySelectorAll('.nav-links a[href^="#"]'));
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const formCopy = {
    course: ['Get course or training details', 'Course / Training Program'],
    internship: ['Apply for an internship', 'Internship Track'],
    career: ['Apply for a company role', 'Job Opening'],
  };


  function revealVisibleOrAbove() {
    const thresholdY = window.innerHeight * 0.96;
    const pending = document.querySelectorAll('[data-reveal]:not(.is-visible)');
    for (const el of pending) {
      const rect = el.getBoundingClientRect();
      if (rect.top <= thresholdY) {
        el.classList.add('is-visible');
        el.querySelectorAll('[data-count]').forEach(animateCounter);
      }
    }
  }

  function updateScrollUI() {
    const scrollY = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', scrollY > 18);
    if (scrollProgress) {
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollY / docHeight)) : 0;
      scrollProgress.style.transform = `scaleX(${ratio.toFixed(4)})`;
    }
    if (backToTop) {
      const show = scrollY > 420;
      backToTop.hidden = !show;
      backToTop.classList.toggle('is-visible', show);
    }
  }
  window.addEventListener('scroll', () => { updateScrollUI(); revealVisibleOrAbove(); }, { passive: true });
  window.addEventListener('hashchange', () => setTimeout(revealVisibleOrAbove, 120));
  updateScrollUI();
  revealVisibleOrAbove();

  if ('IntersectionObserver' in window && navAnchors.length) {
    const sections = navAnchors
      .map((a) => document.querySelector(a.getAttribute('href')))
      .filter(Boolean);
    const navObserver = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue;
          const id = `#${entry.target.id}`;
          for (const a of navAnchors) {
            a.classList.toggle('is-active', a.getAttribute('href') === id);
          }
        }
      },
      { rootMargin: '-32% 0px -58% 0px', threshold: 0.01 }
    );
    for (const sec of sections) navObserver.observe(sec);
  }

  function animateCounter(el) {
    if (el.dataset.counted === '1') return;
    el.dataset.counted = '1';
    const target = parseInt(el.dataset.count || '0', 10);
    const suffix = el.dataset.suffix || '';
    if (!target || prefersReducedMotion) {
      el.textContent = `${target}${suffix}`;
      return;
    }
    const duration = 900;
    const start = performance.now();
    function tick(now) {
      const t = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - t, 3);
      el.textContent = `${Math.round(target * eased)}${suffix}`;
      if (t < 1) requestAnimationFrame(tick);
      else el.textContent = `${target}${suffix}`;
    }
    requestAnimationFrame(tick);
  }

  const revealTargets = Array.from(document.querySelectorAll('[data-reveal]'));
  if (!('IntersectionObserver' in window) || prefersReducedMotion) {
    for (const el of revealTargets) {
      el.classList.add('is-visible');
      el.querySelectorAll('[data-count]').forEach(animateCounter);
    }
  } else {
    const revealObserver = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue;
          entry.target.classList.add('is-visible');
          entry.target.querySelectorAll('[data-count]').forEach(animateCounter);
          revealObserver.unobserve(entry.target);
        }
      },
      { threshold: 0.12, rootMargin: '0px 0px -36px 0px' }
    );
    for (const el of revealTargets) revealObserver.observe(el);
  }

  search.addEventListener('input', () => {
    const query = search.value.trim().toLowerCase();
    let visible = 0;
    for (const card of courseCards) {
      const match = card.dataset.search.includes(query);
      card.hidden = !match;
      if (match) {
        card.classList.add('is-visible');
        visible += 1;
      }
    }
    noResults.hidden = visible !== 0;
  });

  function setPreviewType(type, preferredProgram) {
    const copy = formCopy[type] || formCopy.course;
    formHeading.textContent = copy[0];
    programLabel.textContent = copy[1];
    for (const tab of tabs) {
      const active = tab.dataset.type === type;
      tab.classList.toggle('active', active);
      tab.setAttribute('aria-pressed', String(active));
    }
    if (preferredProgram) {
      const option = Array.from(document.getElementById('fProgram').options)
        .find((item) => item.textContent === preferredProgram);
      if (option) option.selected = true;
    }
  }

  for (const tab of tabs) {
    tab.addEventListener('click', () => setPreviewType(tab.dataset.type));
  }

  document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-prefill-type]');
    if (link) setPreviewType(link.dataset.prefillType, link.dataset.prefillProgram);
    if (event.target.closest('.nav-links a')) {
      nav.classList.remove('is-open');
      menuButton.setAttribute('aria-expanded', 'false');
    }
  });

  menuButton.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    nav.classList.toggle('is-open', !expanded);
  });
})();
