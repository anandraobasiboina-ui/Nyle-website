'use strict';

(function () {
  const coursesGrid = document.getElementById('coursesGrid');
  const internshipsGrid = document.getElementById('internshipsGrid');
  const jobsGrid = document.getElementById('jobsGrid');
  const searchInput = document.getElementById('catalogSearch');

  const enquiryForm = document.getElementById('enquiryForm');
  const enquiryTypeInput = document.getElementById('enquiryType');
  const programSelect = document.getElementById('fProgram');
  const programLabel = document.getElementById('programLabel');
  const formHeading = document.getElementById('formHeading');
  const submitBtn = document.getElementById('submitBtn');
  const formMsg = document.getElementById('formMsg');
  const typeTabs = Array.from(document.querySelectorAll('.type-tab'));

  const header = document.getElementById('siteHeader');
  const scrollProgress = document.getElementById('scrollProgress');
  const backToTop = document.getElementById('backToTop');
  const menuButton = document.querySelector('.mobile-menu-toggle');
  const navLinksList = document.querySelector('.nav-links');
  const navAnchors = Array.from(document.querySelectorAll('.nav-links a[href^="#"]'));
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let catalogData = null;

  function escapeHtml(text) {
    return String(text || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /* Mobile menu toggle */
  if (menuButton && navLinksList) {
    menuButton.addEventListener('click', () => {
      const expanded = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!expanded));
      navLinksList.classList.toggle('is-open', !expanded);
    });
    navLinksList.addEventListener('click', (ev) => {
      if (ev.target.closest('a')) {
        navLinksList.classList.remove('is-open');
        menuButton.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* Scroll progress bar, sticky header shadow & back-to-top */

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
    if (header) {
      header.classList.toggle('is-scrolled', scrollY > 18);
    }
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

  /* Active section highlight in nav */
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

  /* Scroll reveal & count-up metrics */
  let revealObserver = null;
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

  function observeReveals(root = document) {
    const targets = Array.from(root.querySelectorAll('[data-reveal]'));
    if (!targets.length) return;
    if (!('IntersectionObserver' in window) || prefersReducedMotion) {
      for (const el of targets) {
        el.classList.add('is-visible');
        el.querySelectorAll('[data-count]').forEach(animateCounter);
      }
      return;
    }
    if (!revealObserver) {
      revealObserver = new IntersectionObserver(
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
    }
    for (const el of targets) {
      if (!el.classList.contains('is-visible')) revealObserver.observe(el);
    }
  }
  observeReveals(document);

  function setEnquiryType(type, preferredProgram) {
    if (!enquiryTypeInput) return;
    enquiryTypeInput.value = type;
    for (const tab of typeTabs) {
      tab.classList.toggle('active', tab.dataset.type === type);
    }

    if (type === 'internship') {
      formHeading.textContent = 'Apply for an internship';
      programLabel.textContent = 'Internship Track';
      submitBtn.textContent = 'Submit internship application';
    } else if (type === 'career') {
      formHeading.textContent = 'Apply for a company role';
      programLabel.textContent = 'Job Opening';
      submitBtn.textContent = 'Submit job application';
    } else {
      formHeading.textContent = 'Get course or training details';
      programLabel.textContent = 'Course / Training Program';
      submitBtn.textContent = 'Send enquiry';
    }

    if (catalogData) {
      let options = [];
      if (type === 'internship') options = catalogData.internships.map((i) => i.title);
      else if (type === 'career') options = catalogData.jobs.map((j) => j.title);
      else options = catalogData.courses.map((c) => c.title);
      options.push('Other / General');
      programSelect.innerHTML = options.map((o) => `<option value="${escapeHtml(o)}">${escapeHtml(o)}</option>`).join('');
    }

    if (preferredProgram) {
      const match = Array.from(programSelect.options).find((o) => o.value === preferredProgram);
      if (match) programSelect.value = preferredProgram;
    }
  }

  function renderFilteredCatalog(data) {
    if (coursesGrid) {
      coursesGrid.innerHTML = data.courses.length
        ? data.courses
            .map(
              (c, idx) => `
          <article class="program-card is-visible" data-reveal style="--stagger:${idx % 4}">
            <div>
              <div class="meta">
                <span class="tag accent">${escapeHtml(c.category || 'Engineering')}</span>
                <span class="tag">${escapeHtml(c.duration || '6 Weeks')}</span>
                <span class="tag">${escapeHtml(c.mode || 'Classroom & Live Online')}</span>
              </div>
              <h3><a href="${escapeHtml(c.url)}">${escapeHtml(c.title)}</a></h3>
              <p>${escapeHtml(c.summary)}</p>
            </div>
            <div class="program-actions">
              <span>Level: ${escapeHtml(c.level || 'All Levels')}</span>
              <a class="btn sm" href="#enquire" data-prefill-type="course" data-prefill-program="${escapeHtml(c.title)}">Enquire</a>
            </div>
          </article>
        `
            )
            .join('')
        : '<div class="program-card is-visible"><p>No matching courses found.</p></div>';
    }
    if (internshipsGrid && data.internships.length) {
      internshipsGrid.innerHTML = data.internships
        .map(
          (i, idx) => `
        <article class="program-card is-visible" data-reveal style="--stagger:${idx % 3}">
          <div>
            <div class="meta">
              <span class="tag accent">${escapeHtml(i.department || 'Engineering')}</span>
              <span class="tag">${escapeHtml(i.duration || '3 Months')}</span>
              <span class="tag">${escapeHtml(i.mode || 'On-site / Hybrid')}</span>
            </div>
            <h3><a href="${escapeHtml(i.url)}">${escapeHtml(i.title)}</a></h3>
            <p>${escapeHtml(i.summary)}</p>
            <p><strong>Eligibility:</strong> ${escapeHtml(i.eligibility || '')}</p>
          </div>
          <div class="program-actions">
            <span>Certificate &amp; Live Project</span>
            <a class="btn sm" href="#enquire" data-prefill-type="internship" data-prefill-program="${escapeHtml(i.title)}">Apply now</a>
          </div>
        </article>
      `
        )
        .join('');
    }
    if (jobsGrid && data.jobs.length) {
      jobsGrid.innerHTML = data.jobs
        .map(
          (j, idx) => `
        <article class="program-card is-visible" data-reveal style="--stagger:${idx % 3}">
          <div>
            <div class="meta">
              <span class="tag accent">${escapeHtml(j.department || 'Engineering')}</span>
              <span class="tag">${escapeHtml(j.type || 'Full-time')}</span>
              <span class="tag">${escapeHtml(j.exp || '0–2 Years')}</span>
            </div>
            <h3><a href="${escapeHtml(j.url)}">${escapeHtml(j.title)}</a></h3>
            <p>${escapeHtml(j.summary)}</p>
            <p><strong>Location:</strong> ${escapeHtml(j.location || 'On-site / Hybrid')}</p>
          </div>
          <div class="program-actions">
            <span>Direct Company Role</span>
            <a class="btn sm" href="#enquire" data-prefill-type="career" data-prefill-program="${escapeHtml(j.title)}">Apply for role</a>
          </div>
        </article>
      `
        )
        .join('');
    }
  }

  function applyStoredPrefill() {
    try {
      const stored = JSON.parse(sessionStorage.getItem('nylePrefill'));
      sessionStorage.removeItem('nylePrefill');
      if (stored) setEnquiryType(stored[0], stored[1]);
    } catch {}
  }

  for (const tab of typeTabs) {
    tab.addEventListener('click', () => setEnquiryType(tab.dataset.type));
  }

  document.addEventListener('click', (ev) => {
    const trigger = ev.target.closest('[data-prefill-type]');
    if (!trigger) return;
    if (!enquiryForm) {
      /* The form is on the home page: remember the choice and apply it there. */
      try {
        sessionStorage.setItem('nylePrefill', JSON.stringify([trigger.dataset.prefillType, trigger.dataset.prefillProgram]));
      } catch {}
      return;
    }
    setEnquiryType(trigger.getAttribute('data-prefill-type'), trigger.getAttribute('data-prefill-program'));
  });

  if (window.NyleWP && window.NyleWP.restCatalogUrl) {
    fetch(window.NyleWP.restCatalogUrl)
      .then((r) => (r.ok ? r.json() : null))
      .then((data) => {
        if (data) catalogData = data;
        if (data && enquiryForm) applyStoredPrefill();
      })
      .catch(() => {});
  }

  if (searchInput && window.NyleWP && window.NyleWP.restCatalogUrl) {
    let timer = null;
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        const q = searchInput.value.trim();
        const url = q
          ? `${window.NyleWP.restCatalogUrl}?q=${encodeURIComponent(q)}`
          : window.NyleWP.restCatalogUrl;
        fetch(url)
          .then((r) => r.json())
          .then(renderFilteredCatalog)
          .catch(() => {});
      }, 180);
    });
  }

  if (enquiryForm) {
    enquiryForm.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      formMsg.className = '';
      formMsg.textContent = 'Submitting...';
      submitBtn.disabled = true;

      const body = new URLSearchParams({
        action: 'nyle_submit_enquiry',
        nonce: (window.NyleWP && window.NyleWP.nonce) || '',
        type: enquiryTypeInput.value,
        name: document.getElementById('fName').value.trim(),
        mobile: document.getElementById('fMobile').value.trim(),
        email: document.getElementById('fEmail').value.trim(),
        program_or_role: programSelect.value,
        message: document.getElementById('fMessage').value.trim(),
      });

      try {
        const res = await fetch(window.NyleWP.ajaxUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: body.toString(),
        });
        const json = await res.json();
        if (!res.ok || !json.success) {
          formMsg.className = 'err';
          formMsg.textContent = (json.data && json.data.message) || 'Please check your details and try again.';
        } else {
          formMsg.className = 'ok';
          formMsg.textContent = json.data.message;
          enquiryForm.reset();
          setEnquiryType(enquiryTypeInput.value);
        }
      } catch {
        formMsg.className = 'err';
        formMsg.textContent = 'Connection error. Please try again.';
      } finally {
        submitBtn.disabled = false;
      }
    });
  }
})();
