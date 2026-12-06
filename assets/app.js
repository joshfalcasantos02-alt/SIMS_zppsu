(() => {
  'use strict';

  /* ---------- Color Scheme Toggle (System <-> Opposite Override) ---------- */
  const metaTheme = document.querySelector('meta[name="color-scheme"]');
  const themeButtons = document.querySelectorAll('[data-theme-toggle]');
  const darkQuery = window.matchMedia('(prefers-color-scheme: dark)');

  function getStoredTheme() {
    try {
      return localStorage.getItem('color-scheme');
    } catch {
      return null;
    }
  }

  function applyThemeMeta(value) {
    if (!metaTheme) return;
    metaTheme.setAttribute('content', value || 'light dark');
    const resolvedDark = value ? value === 'dark' : darkQuery.matches;
    themeButtons.forEach((btn) => {
      btn.setAttribute('aria-pressed', value ? 'true' : 'false');
      const label = resolvedDark ? 'Switch to light theme' : 'Switch to dark theme';
      btn.setAttribute('aria-label', label);
      btn.setAttribute('title', label);
    });
  }

  themeButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const stored = getStoredTheme();
      const currentlyDark = stored ? stored === 'dark' : darkQuery.matches;
      const target = currentlyDark ? 'light' : 'dark';
      const systemTarget = darkQuery.matches ? 'dark' : 'light';
      const next = target === systemTarget ? null : target;

      try {
        if (next) localStorage.setItem('color-scheme', next);
        else localStorage.removeItem('color-scheme');
      } catch {
        // Storage blocked; apply for current page only
      }
      applyThemeMeta(next);
    });
  });

  window.addEventListener('storage', (event) => {
    if (event.key === 'color-scheme') {
      applyThemeMeta(event.newValue);
    }
  });

  darkQuery.addEventListener('change', () => {
    applyThemeMeta(getStoredTheme());
  });

  applyThemeMeta(getStoredTheme());

  /* ---------- Mobile Navigation Drawer ---------- */
  const drawer = document.getElementById('mobile-drawer');
  const drawerOpen = document.getElementById('drawer-open');
  const drawerClose = document.getElementById('drawer-close');

  if (drawer && drawerOpen && drawerClose) {
    const syncDrawerAria = (open) => {
      drawerOpen.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    drawerOpen.addEventListener('click', () => {
      drawer.showModal();
      syncDrawerAria(true);
    });

    drawerClose.addEventListener('click', () => {
      drawer.close();
    });

    drawer.addEventListener('close', () => {
      syncDrawerAria(false);
    });

    drawer.addEventListener('click', (event) => {
      const sheet = drawer.querySelector('.mobile-drawer-sheet');
      if (sheet && !sheet.contains(event.target)) {
        drawer.close();
      }
    });

    const desktopMQ = window.matchMedia('(min-width: 921px)');
    desktopMQ.addEventListener('change', (e) => {
      if (e.matches && drawer.open) drawer.close();
    });
  }

  /* ---------- Flash Banner Dismiss ---------- */
  document.querySelectorAll('[data-flash-close]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.flash-banner')?.remove();
    });
  });

  /* ---------- Password Visibility Toggle ---------- */
  document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
    const wrap = btn.closest('.password-wrap');
    const input = wrap?.querySelector('input');
    if (!input) return;

    btn.addEventListener('click', () => {
      const showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
      btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
      const eyeOpen = btn.querySelector('.eye-open');
      const eyeClosed = btn.querySelector('.eye-closed');
      if (eyeOpen && eyeClosed) {
        eyeOpen.hidden = !showing;
        eyeClosed.hidden = showing;
      }
    });
  });

  /* ---------- Instant Table Search & Filter Pills ---------- */
  document.querySelectorAll('[data-table-filter-target]').forEach((panel) => {
    const table = panel.querySelector('tbody');
    if (!table) return;

    const searchInput = panel.querySelector('[data-table-search]');
    const pills = panel.querySelectorAll('[data-filter-status]');
    const countEl = panel.querySelector('[data-table-count]');
    const rows = Array.from(table.querySelectorAll('tr[data-row]'));
    let activeStatus = 'all';

    let emptyRow = table.querySelector('tr[data-empty-filter]');
    if (!emptyRow && rows.length > 0) {
      emptyRow = document.createElement('tr');
      emptyRow.setAttribute('data-empty-filter', 'true');
      emptyRow.hidden = true;
      const colSpan = panel.querySelectorAll('thead th').length || 1;
      const td = document.createElement('td');
      td.colSpan = colSpan;
      td.className = 'empty-cell';
      td.innerHTML = '<div class="empty-state"><strong>No matching records</strong>Try adjusting your search or filter.</div>';
      emptyRow.appendChild(td);
      table.appendChild(emptyRow);
    }

    const applyFilter = () => {
      const q = (searchInput?.value || '').trim().toLowerCase();
      let visible = 0;

      rows.forEach((row) => {
        const text = row.textContent.toLowerCase();
        const rowStatus = (row.dataset.status || '').toLowerCase();
        const matchesQuery = !q || text.includes(q);
        const matchesStatus = activeStatus === 'all' || rowStatus === activeStatus;
        const show = matchesQuery && matchesStatus;
        row.hidden = !show;
        if (show) visible += 1;
      });

      if (emptyRow) emptyRow.hidden = visible > 0 || rows.length === 0;
      if (countEl) {
        countEl.textContent = rows.length === visible
          ? `${rows.length} ${rows.length === 1 ? 'record' : 'records'}`
          : `Showing ${visible} of ${rows.length}`;
      }
    };

    searchInput?.addEventListener('input', applyFilter);

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        activeStatus = (pill.dataset.filterStatus || 'all').toLowerCase();
        pills.forEach((p) => p.setAttribute('aria-pressed', p === pill ? 'true' : 'false'));
        applyFilter();
      });
    });

    applyFilter();
  });

  /* ---------- Accessible Validation Fallback & ARIA Sync ---------- */
  const announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.className = 'visually-hidden';
  document.body.append(announcer);

  const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
  const dirtyState = new WeakMap();

  const linkError = (el, shown) => {
    const errorId = el.dataset?.error;
    if (!errorId) return;
    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errorId);
    if (shown) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const syncControl = (el, announce = false) => {
    if (!el.matches?.('input, select, textarea') || el.type === 'hidden') return;
    const isInvalid = supportsUserInvalid
      ? el.matches(':user-invalid')
      : !el.validity.valid && Boolean(dirtyState.get(el)?.interacted);

    if (!supportsUserInvalid && dirtyState.get(el)?.interacted) {
      el.classList.toggle('user-invalid-fallback', !el.validity.valid);
      el.classList.toggle('user-valid-fallback', el.validity.valid);
    }

    el.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');
    linkError(el, isInvalid);

    if (isInvalid && announce && el.dataset?.error) {
      const msg = document.getElementById(el.dataset.error)?.textContent?.trim();
      if (msg) {
        announcer.textContent = '';
        setTimeout(() => {
          announcer.textContent = msg;
        }, 250);
      }
    }
  };

  document.querySelectorAll('input, select, textarea').forEach((el) => {
    if (el.type !== 'hidden' && !el.hasAttribute('aria-invalid')) {
      el.setAttribute('aria-invalid', 'false');
    }
  });

  document.addEventListener('blur', (e) => {
    if (!e.target.matches?.('input, select, textarea')) return;
    if (!supportsUserInvalid) {
      const s = dirtyState.get(e.target) || { interacted: false };
      if (e.target.value !== '') s.interacted = true;
      dirtyState.set(e.target, s);
    }
    syncControl(e.target, true);
  }, true);

  document.addEventListener('input', (e) => {
    if (!e.target.matches?.('input, select, textarea')) return;
    if (!supportsUserInvalid) {
      const s = dirtyState.get(e.target) || { interacted: false };
      s.interacted = true;
      dirtyState.set(e.target, s);
    }
    syncControl(e.target, false);
  });

  document.addEventListener('invalid', (e) => {
    if (!supportsUserInvalid) {
      dirtyState.set(e.target, { interacted: true });
    }
    syncControl(e.target, false);
  }, true);
})();
