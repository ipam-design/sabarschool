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

// ---------------------------------------------------------------------------
// Hybrid header navigation
//  - desktop: hover/click mega menus anchored under the sticky header
//  - mobile: off-canvas drawer, one accordion open at a time
// ---------------------------------------------------------------------------
const navRoot = document.querySelector('[data-nav-root]');
const navGroups = navRoot ? Array.from(navRoot.querySelectorAll('[data-nav-group]')) : [];
const isPanelOpen = (group) => group.classList.contains('is-open');
if (navRoot) { navGroups.filter(isPanelOpen).forEach((g) => { const p = g.querySelector('[data-nav-panel]'); if (p) p.style.removeProperty('display'); }); }
const drawer = document.querySelector('[data-drawer]');
const drawerScrim = document.querySelector('[data-drawer-scrim]');
const drawerOpenBtn = document.querySelector('[data-drawer-open]');
const drawerCloseBtn = document.querySelector('[data-drawer-close]');
const drawerBody = drawer ? drawer.querySelector('.nav-drawer-body') : null;
const desktopQuery = window.matchMedia('(min-width: 961px)');
const canHover = window.matchMedia('(hover: hover) and (pointer: fine)');

/* ---------- Desktop mega menus ---------- */
if (navRoot) {
  const groups = Array.from(navRoot.querySelectorAll('[data-nav-group]'));
  let closeTimer = null;

  // Panels are positioned relative to the sticky header, not the trigger.
  const header = navRoot.closest('.site-header');
  const syncOffset = () => {
    if (!header) return;
    const rect = header.getBoundingClientRect();
    document.documentElement.style.setProperty('--nav-header-offset', `${Math.round(rect.bottom + 8)}px`);
  };
  syncOffset();
  window.addEventListener('resize', syncOffset, { passive: true });
  window.addEventListener('scroll', syncOffset, { passive: true });

  // Keep panels inside the viewport: centring under the header can overflow
  // when the trigger sits near an edge. Clamp with a translate offset.
  const clampPanel = (panel) => {
    panel.style.setProperty('--nav-panel-shift', '0px');
    const rect = panel.getBoundingClientRect();
    const margin = 16;
    let shift = 0;
    if (rect.right > window.innerWidth - margin) shift = window.innerWidth - margin - rect.right;
    if (rect.left + shift < margin) shift = margin - rect.left;
    if (shift) panel.style.setProperty('--nav-panel-shift', `${Math.round(shift)}px`);
  };

  const setGroup = (group, open) => {
    const trigger = group.querySelector('[data-nav-trigger]');
    const panel = group.querySelector('[data-nav-panel]');
    if (!trigger || !panel) return;
    group.classList.toggle('is-open', open);
    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    panel.hidden = !open;
    if (open) clampPanel(panel);
  };

  const closeAll = (except = null) => {
    groups.forEach((group) => { if (group !== except) setGroup(group, false); });
  };

  groups.forEach((group, index) => {
    const trigger = group.querySelector('[data-nav-trigger]');
    const panel = group.querySelector('[data-nav-panel]');

    trigger.addEventListener('click', () => {
      const open = trigger.getAttribute('aria-expanded') !== 'true';
      closeAll(group);
      setGroup(group, open);
    });

    group.addEventListener('pointerenter', () => {
      if (!canHover.matches || !desktopQuery.matches) return;
      clearTimeout(closeTimer);
      closeAll(group);
      setGroup(group, true);
    });

    group.addEventListener('pointerleave', () => {
      if (!canHover.matches || !desktopQuery.matches) return;
      closeTimer = setTimeout(() => setGroup(group, false), 140);
    });

    // Keyboard: focus leaving the group closes it
    group.addEventListener('focusout', (event) => {
      if (!group.contains(event.relatedTarget)) setGroup(group, false);
    });

    trigger.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowDown' && panel) {
        event.preventDefault();
        setGroup(group, true);
        panel.querySelector('a, button')?.focus();
      }
    });

    // Tabs inside the Program panel
    const tabbed = panel && panel.hasAttribute('data-nav-tabs');
    if (tabbed) {
      const tabs = Array.from(panel.querySelectorAll('[data-nav-tab]'));
      const panels = Array.from(panel.querySelectorAll('[data-nav-tabpanel]'));

      const selectTab = (target) => {
        tabs.forEach((tab) => {
          const selected = tab === target;
          tab.classList.toggle('is-selected', selected);
          tab.setAttribute('aria-selected', selected ? 'true' : 'false');
          tab.setAttribute('tabindex', selected ? '0' : '-1');
        });
        panels.forEach((pane) => {
          pane.hidden = pane.id !== target.getAttribute('aria-controls');
        });
      };

      tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => selectTab(tab));
        tab.addEventListener('pointerenter', () => selectTab(tab));
        tab.addEventListener('keydown', (event) => {
          const dir = event.key === 'ArrowDown' || event.key === 'ArrowRight' ? 1
            : event.key === 'ArrowUp' || event.key === 'ArrowLeft' ? -1 : 0;
          if (!dir) return;
          event.preventDefault();
          const next = tabs[(i + dir + tabs.length) % tabs.length];
          next.focus();
          selectTab(next);
        });
      });
    }
  });

  navRoot.querySelectorAll('[data-nav-close]').forEach((btn) => {
    btn.addEventListener('click', () => closeAll());
  });

  document.addEventListener('click', (event) => {
    if (!navRoot.contains(event.target)) closeAll();
  });

  window.addEventListener('resize', () => {
    const open = navGroups.find((g) => g.classList.contains('is-open'));
    if (!open) return;
    const panel = open.querySelector('[data-nav-panel]');
    if (panel) clampPanel(panel);
  }, { passive: true });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const open = groups.find((g) => g.classList.contains('is-open'));
    if (open) {
      setGroup(open, false);
      open.querySelector('[data-nav-trigger]')?.focus();
    }
  });

  desktopQuery.addEventListener('change', () => closeAll());
}

/* ---------- Mobile drawer with exclusive accordions ---------- */
if (drawer) {
  let lastFocused = null;

  const openDrawer = () => {
    lastFocused = document.activeElement;
    drawerScrim.hidden = false;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    drawerOpenBtn?.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    drawerCloseBtn?.focus();
  };

  const closeDrawer = () => {
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    drawerOpenBtn?.setAttribute('aria-expanded', 'false');
    drawerScrim.hidden = true;
    document.body.style.overflow = '';
    if (lastFocused instanceof HTMLElement) lastFocused.focus();
  };

  drawerOpenBtn?.addEventListener('click', openDrawer);
  drawerCloseBtn?.addEventListener('click', closeDrawer);
  drawerScrim?.addEventListener('click', closeDrawer);

  drawer.querySelectorAll('[data-drawer-group]').forEach((group) => {
    const trigger = group.querySelector('[data-drawer-trigger]');
    const panel = group.querySelector('.drawer-panel');
    if (!trigger || !panel) return;

    trigger.addEventListener('click', () => {
      const willOpen = trigger.getAttribute('aria-expanded') !== 'true';
      // Exclusive: close every other section first
      drawer.querySelectorAll('[data-drawer-group]').forEach((other) => {
        if (other === group) return;
        const otherTrigger = other.querySelector('[data-drawer-trigger]');
        const otherPanel = other.querySelector('.drawer-panel');
        other.classList.remove('is-open');
        otherTrigger?.setAttribute('aria-expanded', 'false');
        if (otherPanel) otherPanel.hidden = true;
      });

      group.classList.toggle('is-open', willOpen);
      trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      panel.hidden = !willOpen;
      if (willOpen) drawerBody?.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  // Sub-groups behave like accordions too: opening one closes its siblings
  drawer.querySelectorAll('.drawer-subgroup').forEach((details) => {
    details.addEventListener('toggle', () => {
      if (!details.open) return;
      details.parentElement
        ?.querySelectorAll(':scope > .drawer-subgroup[open]')
        .forEach((sibling) => { if (sibling !== details) sibling.open = false; });
    });
  });

  drawer.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeDrawer);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer();
  });

  // Simple focus trap while the drawer is open
  drawer.addEventListener('keydown', (event) => {
    if (event.key !== 'Tab') return;
    const focusables = drawer.querySelectorAll('a[href], button:not([disabled]), summary');
    if (!focusables.length) return;
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });

  desktopQuery.addEventListener('change', (event) => {
    if (event.matches && drawer.classList.contains('is-open')) closeDrawer();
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
