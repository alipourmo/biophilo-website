(() => {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const FAVORITES_KEY = 'biophilo_favorites';
  const ENROLLMENTS_KEY = 'biophilo_demo_enrollments';

  const readStore = (key, fallback) => {
    try {
      const value = JSON.parse(localStorage.getItem(key) || 'null');
      return value || fallback;
    } catch (_) {
      return fallback;
    }
  };

  const writeStore = (key, value) => {
    try {
      localStorage.setItem(key, JSON.stringify(value));
      return true;
    } catch (_) {
      toast('ذخیره‌سازی مرورگر در دسترس نیست. تنظیمات حریم خصوصی را بررسی کن.', true);
      return false;
    }
  };

  let toastTimer;
  function toast(message, isError = false) {
    let element = $('[data-toast]');
    if (!element) {
      element = document.createElement('div');
      element.className = 'toast';
      element.dataset.toast = '';
      element.setAttribute('role', 'status');
      element.setAttribute('aria-live', 'polite');
      document.body.appendChild(element);
    }
    element.textContent = message;
    element.style.borderColor = isError ? 'var(--danger)' : 'var(--green)';
    element.style.color = isError ? 'var(--danger)' : 'var(--green)';
    element.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => element.classList.remove('show'), 3500);
  }

  function setupDrawer(toggleSelector, drawerSelector, openClass = '') {
    const toggle = $(toggleSelector);
    const drawer = $(drawerSelector);
    if (!toggle || !drawer) return;
    const panel = $('.drawer-panel', drawer) || drawer;
    const backdrop = openClass ? $('.admin-drawer-backdrop[data-admin-menu-close]', document.body) : null;
    let isOpen = openClass ? panel.classList.contains(openClass) : !drawer.hidden;
    const close = () => {
      isOpen = false;
      // The admin sidebar stays in the layout; only its mobile backdrop hides.
      if (!openClass) drawer.hidden = true;
      if (backdrop) backdrop.hidden = true;
      toggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
      if (openClass) panel.classList.remove(openClass);
      toggle.focus();
    };
    const open = () => {
      isOpen = true;
      drawer.hidden = false;
      if (backdrop) backdrop.hidden = false;
      toggle.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
      if (openClass) panel.classList.add(openClass);
      const first = $('button, a, input', panel);
      if (first) first.focus();
    };
    toggle.addEventListener('click', () => isOpen ? close() : open());
    $$('[data-menu-close], [data-admin-menu-close]', drawer).forEach(button => button.addEventListener('click', close));
    $$('[data-admin-menu-close]').forEach(button => {
      if (!drawer.contains(button)) button.addEventListener('click', close);
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && isOpen) close();
    });
  }

  setupDrawer('[data-menu-toggle]', '[data-mobile-drawer]');
  setupDrawer('[data-admin-menu-toggle]', '[data-admin-sidebar]', 'open');

  $$('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

  // Loading and native validation feedback for server-backed forms.
  $$('form').forEach(form => {
    form.addEventListener('submit', event => {
      if (event.defaultPrevented || form.matches('[data-demo-enrollment]')) return;
      if (!form.checkValidity()) return;
      const button = $('button[type="submit"]', form);
      if (button) {
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.dataset.originalText = button.textContent;
        button.textContent = 'در حال پردازش…';
      }
    });
  });

  function favorites() {
    const value = readStore(FAVORITES_KEY, []);
    return Array.isArray(value) ? value.filter(item => item && item.type && item.id && item.url) : [];
  }

  function favoriteKey(item) {
    return `${item.type}:${item.id}`;
  }

  function updateFavoriteButtons() {
    const items = favorites();
    const keys = new Set(items.map(favoriteKey));
    $$('[data-bookmark]').forEach(button => {
      const saved = keys.has(`${button.dataset.type}:${button.dataset.id}`);
      button.classList.toggle('saved', saved);
      button.setAttribute('aria-pressed', saved ? 'true' : 'false');
      button.setAttribute('aria-label', saved ? 'حذف از نشان‌شده‌ها' : 'ذخیره در نشان‌شده‌ها');
    });
    $$('[data-favorites-count]').forEach(badge => {
      badge.textContent = String(items.length);
      badge.hidden = items.length === 0;
    });
  }

  function toggleFavorite(button) {
    const items = favorites();
    const key = `${button.dataset.type}:${button.dataset.id}`;
    const index = items.findIndex(item => favoriteKey(item) === key);
    if (index >= 0) {
      items.splice(index, 1);
      toast('از نشان‌شده‌ها حذف شد.');
    } else {
      items.push({
        type: button.dataset.type,
        id: button.dataset.id,
        title: button.dataset.title || 'بدون عنوان',
        url: button.dataset.url || '#',
        image: button.dataset.image || '',
        savedAt: new Date().toISOString()
      });
      toast('در نشان‌شده‌های این مرورگر ذخیره شد.');
    }
    if (writeStore(FAVORITES_KEY, items)) updateFavoriteButtons();
    if ($('[data-favorites-list]')) renderFavorites();
  }

  $$('[data-bookmark]').forEach(button => button.addEventListener('click', () => toggleFavorite(button)));
  updateFavoriteButtons();

  function safeImage(value) {
    if (!value) return '';
    if (/^https?:\/\//i.test(value) || /^\/(?!\/)/.test(value) || /^(assets|uploads)\//.test(value)) return value;
    return '';
  }

  function safeUrl(value) {
    if (!value) return '#';
    if (/^https?:\/\//i.test(value) || /^\/(?!\/)/.test(value) || /^[A-Za-z0-9_.-]+\//.test(value)) return value;
    return '#';
  }

  function enrollmentStore() {
    const value = readStore(ENROLLMENTS_KEY, []);
    return Array.isArray(value) ? value.filter(item => item && item.courseId) : [];
  }

  function renderFavorites() {
    const list = $('[data-favorites-list]');
    if (!list) return;
    const items = favorites();
    const empty = $('[data-favorites-empty]');
    list.replaceChildren();
    if (empty) empty.hidden = items.length > 0;
    items.forEach(item => {
      const card = document.createElement('article');
      card.className = 'favorite-item';
      const image = safeImage(item.image);
      if (image) {
        const img = document.createElement('img');
        img.src = image;
        img.alt = '';
        img.loading = 'lazy';
        card.appendChild(img);
      }
      const body = document.createElement('div');
      const type = document.createElement('small');
      type.textContent = ({ article: 'مقاله', course: 'دوره', resource: 'منبع' })[item.type] || item.type;
      const title = document.createElement('h2');
      const link = document.createElement('a');
      link.href = safeUrl(item.url);
      link.textContent = item.title;
      title.appendChild(link);
      const remove = document.createElement('button');
      remove.className = 'button button-ghost';
      remove.type = 'button';
      remove.textContent = 'حذف از نشان‌شده‌ها';
      remove.addEventListener('click', () => {
        const next = favorites().filter(entry => favoriteKey(entry) !== favoriteKey(item));
        writeStore(FAVORITES_KEY, next);
        updateFavoriteButtons();
        renderFavorites();
        toast('آیتم حذف شد.');
      });
      body.append(type, title, remove);
      card.appendChild(body);
      list.appendChild(card);
    });
  }

  renderFavorites();
  const clearFavorites = $('[data-clear-favorites]');
  if (clearFavorites) clearFavorites.addEventListener('click', () => {
    if (!favorites().length) return toast('فهرست نشان‌شده‌ها خالی است.');
    if (!window.confirm('فهرست نشان‌شده‌های این مرورگر پاک شود؟')) return;
    writeStore(FAVORITES_KEY, []);
    updateFavoriteButtons();
    renderFavorites();
    toast('فهرست نشان‌شده‌ها پاک شد.');
  });
  window.addEventListener('storage', event => {
    if (event.key === FAVORITES_KEY) {
      updateFavoriteButtons();
      renderFavorites();
    }
  });

  // Demo enrollment is deliberately browser-only; no request is sent to a server.
  $$('[data-demo-enrollment]').forEach(form => {
    const courseId = form.dataset.courseId;
    const previous = enrollmentStore().filter(item => String(item.courseId) === String(courseId));
    const feedback = $('[data-enrollment-feedback]', form);
    if (previous.length && feedback) {
      feedback.className = 'form-feedback success';
      feedback.textContent = 'یک ثبت نمایشی قبلی در این مرورگر وجود دارد. می‌توانی دوباره آن را ثبت کنی.';
    }
    form.addEventListener('submit', event => {
      event.preventDefault();
      event.stopImmediatePropagation();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      const data = new FormData(form);
      const enrollments = enrollmentStore();
      const entry = {
        courseId: String(courseId),
        courseTitle: form.dataset.courseTitle || '',
        displayName: String(data.get('display_name') || '').trim(),
        email: String(data.get('email') || '').trim(),
        demo: true,
        createdAt: new Date().toISOString()
      };
      enrollments.push(entry);
      if (!writeStore(ENROLLMENTS_KEY, enrollments)) return;
      if (feedback) {
        feedback.className = 'form-feedback success';
        feedback.textContent = 'ثبت نمایشی در این مرورگر انجام شد. جایگاهی رزرو نشده و گواهی صادر نشده است.';
      }
      form.reset();
      toast('ثبت نمایشی فقط در همین مرورگر ذخیره شد.');
    });
  });

  async function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(text);
      return;
    }
    const input = document.createElement('textarea');
    input.value = text;
    input.style.position = 'fixed';
    input.style.opacity = '0';
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    input.remove();
  }

  $$('[data-share]').forEach(button => button.addEventListener('click', async () => {
    const url = button.dataset.url || window.location.href;
    const title = button.dataset.title || document.title;
    try {
      if (navigator.share) {
        await navigator.share({ title, url });
      } else {
        await copyText(url);
        toast('نشانی مقاله کپی شد.');
      }
    } catch (error) {
      if (error.name !== 'AbortError') toast('اشتراک‌گذاری انجام نشد؛ نشانی را کپی کن.', true);
    }
  }));

  // Admin media picker.
  $$('[data-media-open]').forEach(button => button.addEventListener('click', () => {
    const field = button.closest('.form-field');
    const picker = field ? $('[data-media-picker]', field) : null;
    if (picker) picker.hidden = !picker.hidden;
  }));
  $$('[data-media-select]').forEach(button => button.addEventListener('click', () => {
    const picker = button.closest('[data-media-picker]');
    const field = picker ? picker.closest('.form-field') : null;
    const input = field ? $('[data-image-input]', field) : null;
    if (input) {
      input.value = button.dataset.mediaSelect || '';
      input.dispatchEvent(new Event('change', { bubbles: true }));
    }
    if (picker) picker.hidden = true;
    toast('تصویر برای این فیلد انتخاب شد.');
  }));

  // Learning path stage editor.
  const resetStageFields = root => {
    $$('input, select, textarea', root).forEach(field => {
      if (field.type === 'checkbox' || field.type === 'radio') field.checked = false;
      else field.value = '';
    });
  };
  $$('[data-add-stage]').forEach(button => button.addEventListener('click', () => {
    const list = $('[data-stage-list]');
    if (!list) return;
    let row = $('.stage-row', list);
    if (!row) return;
    const clone = row.cloneNode(true);
    resetStageFields(clone);
    list.appendChild(clone);
    const input = $('input', clone);
    if (input) input.focus();
  }));
  document.addEventListener('click', event => {
    const button = event.target.closest('[data-remove-stage]');
    if (!button) return;
    const row = button.closest('.stage-row');
    const list = row ? row.parentElement : null;
    if (!row || !list) return;
    if ($$('.stage-row', list).length === 1) {
      resetStageFields(row);
    } else {
      row.remove();
    }
  });
})();
