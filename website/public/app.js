// Light / Dark Mode toggle with localStorage persistence & system sync
const themeToggle = document.querySelector('#theme-toggle');
const applyTheme = (theme, persist = true) => {
  document.documentElement.dataset.theme = theme;
  if (persist) localStorage.setItem('sabar-theme', theme);
  if (themeToggle) {
    const isDark = theme === 'dark';
    themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    themeToggle.setAttribute('title', isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap');
  }
};

if (themeToggle) {
  applyTheme(document.documentElement.dataset.theme || 'light', false);
  themeToggle.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!document.startViewTransition || reduceMotion) {
      applyTheme(next, true);
      return;
    }

    const rect = themeToggle.getBoundingClientRect();
    const x = rect.left + rect.width / 2;
    const y = rect.top + rect.height / 2;
    const endRadius = Math.hypot(
      Math.max(x, window.innerWidth - x),
      Math.max(y, window.innerHeight - y)
    );

    document.documentElement.classList.add('is-theme-transitioning');
    const transition = document.startViewTransition(() => {
      applyTheme(next, true);
    });

    transition.ready.then(() => {
      document.documentElement.animate(
        {
          clipPath: [
            `circle(0px at ${x}px ${y}px)`,
            `circle(${endRadius}px at ${x}px ${y}px)`,
          ],
        },
        {
          duration: 480,
          easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
          pseudoElement: '::view-transition-new(root)',
        }
      );
    });

    transition.finished.finally(() => {
      document.documentElement.classList.remove('is-theme-transitioning');
    });
  });
}

// Mobile navigation drawer toggle + outside click & Escape dismiss
const navToggle = document.querySelector('.nav-toggle');
const primaryNav = document.querySelector('#primary-nav');
const siteHeader = document.querySelector('.site-header');

if (navToggle && primaryNav) {
  const setMenuOpen = (open) => {
    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    primaryNav.classList.toggle('is-open', open);
  };

  navToggle.addEventListener('click', (event) => {
    event.stopPropagation();
    const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
    setMenuOpen(!isOpen);
  });

  primaryNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenuOpen(false));
  });

  document.addEventListener('click', (event) => {
    if (
      primaryNav.classList.contains('is-open') &&
      !primaryNav.contains(event.target) &&
      !navToggle.contains(event.target)
    ) {
      setMenuOpen(false);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setMenuOpen(false);
  });
}

// Compact sticky header on scroll so navigation never steals screen space
if (siteHeader) {
  const syncHeaderState = () => {
    siteHeader.classList.toggle('is-scrolled', window.scrollY > 24);
  };
  syncHeaderState();
  window.addEventListener('scroll', syncHeaderState, { passive: true });
}

// Article reading progress bar (only on article detail pages)
const articlePost = document.querySelector('.wp-post');
if (articlePost) {
  const progressBar = document.createElement('div');
  progressBar.className = 'reading-progress';
  progressBar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(progressBar);

  const updateProgress = () => {
    const rect = articlePost.getBoundingClientRect();
    const total = Math.max(1, articlePost.offsetHeight - window.innerHeight * 0.5);
    const read = Math.min(total, Math.max(0, -rect.top + 80));
    progressBar.style.transform = `scaleX(${read / total})`;
  };
  updateProgress();
  window.addEventListener('scroll', updateProgress, { passive: true });
  window.addEventListener('resize', updateProgress, { passive: true });
}

// Smooth scroll-reveal for major sections (respecting prefers-reduced-motion)
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Smooth page-to-page transition motion for internal navigation
const mainContent = document.querySelector('#main-content');
if (mainContent && !prefersReducedMotion) {
  const transitionBar = document.createElement('div');
  transitionBar.className = 'page-transition-bar';
  transitionBar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(transitionBar);

  window.addEventListener('pageshow', () => {
    mainContent.classList.remove('is-leaving');
    transitionBar.classList.remove('is-active');
  });

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const link = event.target.closest('a');
    if (!link) return;
    if (link.hasAttribute('download') || link.getAttribute('target') === '_blank') return;

    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

    const targetUrl = new URL(link.href, window.location.href);
    if (targetUrl.origin !== window.location.origin) return;
    if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) return;

    // Let native CSS @view-transition handle cross-document morph cleanly without double-fading.
    if (CSS && CSS.supports && CSS.supports('view-transition-name: none')) {
      transitionBar.classList.add('is-active');
      return;
    }

    event.preventDefault();
    mainContent.classList.add('is-leaving');
    transitionBar.classList.add('is-active');
    window.setTimeout(() => {
      window.location.href = targetUrl.href;
    }, 180);
  });
}
const revealTargets = document.querySelectorAll(
  'section[data-spec-id]:not(.hero), .wp-post, .wp-card, .curriculum-card, .news-card'
);

if (revealTargets.length > 0 && 'IntersectionObserver' in window && !prefersReducedMotion) {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
  );

  revealTargets.forEach((el) => {
    el.classList.add('reveal-ready');
    observer.observe(el);
  });
}

// Gallery controls + responsive pointer/touch swipe gesture
const gallery = document.querySelector('.book-gallery');
const shiftGallery = (direction) => {
  if (!gallery || !gallery.firstElementChild) return;
  const cls = direction > 0 ? 'is-shifting-next' : 'is-shifting-prev';
  if (!prefersReducedMotion) {
    gallery.classList.remove('is-shifting-next', 'is-shifting-prev');
    void gallery.offsetWidth;
    gallery.classList.add(cls);
    window.setTimeout(() => gallery.classList.remove(cls), 340);
  }
  if (direction > 0) gallery.append(gallery.firstElementChild);
  else gallery.prepend(gallery.lastElementChild);
};

document.querySelectorAll('[data-direction]').forEach((button) => {
  button.addEventListener('click', () => shiftGallery(Number(button.dataset.direction)));
});

if (gallery) {
  let startX = null;
  let currentDelta = 0;

  gallery.addEventListener('pointerdown', (event) => {
    if (event.target.closest('button, a')) return;
    startX = event.clientX;
    currentDelta = 0;
    gallery.style.transition = 'none';
  });

  gallery.addEventListener('pointermove', (event) => {
    if (startX === null || prefersReducedMotion) return;
    currentDelta = Math.max(-72, Math.min(72, event.clientX - startX));
    gallery.style.transform = `translateX(${currentDelta * 0.45}px)`;
  });

  const settleSwipe = () => {
    if (startX === null) return;
    gallery.style.transition = '';
    gallery.style.transform = '';
    const delta = currentDelta;
    startX = null;
    currentDelta = 0;
    if (Math.abs(delta) >= 36) {
      shiftGallery(delta < 0 ? 1 : -1);
    }
  };

  gallery.addEventListener('pointerup', settleSwipe);
  gallery.addEventListener('pointercancel', settleSwipe);
  gallery.addEventListener('pointerleave', settleSwipe);
}

// No submission endpoint is specified. Keep the form local and be explicit.
const signupForm = document.querySelector('.signup form');
if (signupForm) {
  signupForm.addEventListener('submit', (event) => {
    event.preventDefault();
    document.querySelector('#signup-status').textContent = 'Preview only — no email has been sent.';
  });
}
