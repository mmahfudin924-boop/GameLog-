/**
 * GameLog — Lightweight Progressive Enhancement JS
 * Vanilla ES6 + Bootstrap 5.3 APIs (no extra frameworks).
 */
(function () {
    'use strict';

    // ------------------------------------------------------------------
    // 1. Light / Dark Theme Toggle (persisted via localStorage)
    // ------------------------------------------------------------------
    const THEME_KEY = 'gamelog-theme';
    const root = document.documentElement;

    function applyTheme(theme) {
        root.setAttribute('data-bs-theme', theme);
        document.querySelectorAll('[data-theme-icon]').forEach((icon) => {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        });
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-label', theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            btn.setAttribute('title', theme === 'dark' ? 'Mode Terang' : 'Mode Gelap');
        });
        window.dispatchEvent(new CustomEvent('gamelog:themechange', { detail: { theme } }));
    }

    applyTheme(root.getAttribute('data-bs-theme') || localStorage.getItem(THEME_KEY) || 'light');

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            localStorage.setItem(THEME_KEY, next);
            applyTheme(next);
        });
    });

    // ------------------------------------------------------------------
    // 2. Reusable Bootstrap Confirm Delete Modal
    //    Attach data-confirm="Pesan..." on any <form>
    // ------------------------------------------------------------------
    const confirmModalEl = document.getElementById('glConfirmModal');
    let pendingForm = null;

    if (confirmModalEl && typeof bootstrap !== 'undefined') {
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        const msgEl = document.getElementById('glConfirmMessage');
        const okBtn = document.getElementById('glConfirmSubmit');

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const message = form.getAttribute('data-confirm');
            if (!message || form.dataset.confirmed === 'true') return;

            e.preventDefault();
            pendingForm = form;
            if (msgEl) msgEl.textContent = message;
            confirmModal.show();
        });

        if (okBtn) {
            okBtn.addEventListener('click', () => {
                if (pendingForm) {
                    pendingForm.dataset.confirmed = 'true';
                    confirmModal.hide();
                    pendingForm.submit();
                    pendingForm = null;
                }
            });
        }
    }

    // ------------------------------------------------------------------
    // 3. Gallery Lightbox Modal
    //    Attach data-lightbox-src, data-lightbox-caption, data-lightbox-meta
    // ------------------------------------------------------------------
    const lightboxEl = document.getElementById('glLightboxModal');
    if (lightboxEl && typeof bootstrap !== 'undefined') {
        const lightbox = new bootstrap.Modal(lightboxEl);
        const imgEl = document.getElementById('glLightboxImg');
        const captionEl = document.getElementById('glLightboxCaption');
        const metaEl = document.getElementById('glLightboxMeta');

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-lightbox-src]');
            if (!trigger) return;
            e.preventDefault();
            const src = trigger.getAttribute('data-lightbox-src');
            if (!src) return;
            if (imgEl) {
                imgEl.src = src;
                imgEl.alt = trigger.getAttribute('data-lightbox-caption') || 'Preview gambar';
            }
            if (captionEl) captionEl.textContent = trigger.getAttribute('data-lightbox-caption') || '';
            if (metaEl) metaEl.textContent = trigger.getAttribute('data-lightbox-meta') || '';
            lightbox.show();
        });
    }

    // ------------------------------------------------------------------
    // 4. Password Visibility Toggle
    //    Use button[data-toggle-password="#inputId"]
    // ------------------------------------------------------------------
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.querySelector(btn.getAttribute('data-toggle-password'));
            if (!target) return;
            const show = target.type === 'password';
            target.type = show ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
        });
    });

    // ------------------------------------------------------------------
    // 5. Password Strength Meter
    //    Use input[data-password-strength="#meterId"]
    // ------------------------------------------------------------------
    document.querySelectorAll('[data-password-strength]').forEach((input) => {
        const bar = document.querySelector(input.getAttribute('data-password-strength'));
        const label = document.querySelector(input.getAttribute('data-strength-label') || '');
        if (!bar) return;

        input.addEventListener('input', () => {
            const v = input.value;
            let score = 0;
            if (v.length >= 6) score++;
            if (v.length >= 10) score++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (/\d/.test(v) || /[^A-Za-z0-9]/.test(v)) score++;

            const configs = [
                { w: '0%', c: 'transparent', t: '' },
                { w: '25%', c: '#dc2626', t: 'Lemah' },
                { w: '50%', c: '#d97706', t: 'Cukup' },
                { w: '75%', c: '#0ea5e9', t: 'Kuat' },
                { w: '100%', c: '#059669', t: 'Sangat kuat' },
            ];
            const cfg = v.length === 0 ? configs[0] : configs[Math.max(1, score)];
            bar.style.width = cfg.w;
            bar.style.backgroundColor = cfg.c;
            if (label) {
                label.textContent = cfg.t ? 'Kekuatan: ' + cfg.t : '';
                label.style.color = cfg.c;
            }
        });
    });

    // Password Confirmation Match Hint
    const pwConfirm = document.querySelector('[data-match-password]');
    if (pwConfirm) {
        const source = document.querySelector(pwConfirm.getAttribute('data-match-password'));
        const hint = document.getElementById('glMatchHint');
        const checkMatch = () => {
            if (!hint || !source) return;
            if (!pwConfirm.value) {
                hint.textContent = '';
                pwConfirm.setCustomValidity('');
                return;
            }
            if (pwConfirm.value === source.value) {
                hint.textContent = 'Password cocok';
                hint.className = 'form-text text-success fw-semibold';
                pwConfirm.setCustomValidity('');
            } else {
                hint.textContent = 'Password belum cocok';
                hint.className = 'form-text text-danger fw-semibold';
                pwConfirm.setCustomValidity('Konfirmasi password tidak cocok.');
            }
        };
        pwConfirm.addEventListener('input', checkMatch);
        if (source) source.addEventListener('input', checkMatch);
    }

    // ------------------------------------------------------------------
    // 6. Live Image Upload Preview + 2 MB Validation Hint
    //    Use input[type="file"][data-preview-target="#previewId"]
    // ------------------------------------------------------------------
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        const target = document.querySelector(input.getAttribute('data-preview-target'));
        const feedback = input.getAttribute('data-file-feedback')
            ? document.querySelector(input.getAttribute('data-file-feedback'))
            : null;
        if (!target) return;

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) return;

            const maxBytes = 2 * 1024 * 1024;
            if (feedback) {
                if (file.size > maxBytes) {
                    feedback.textContent = 'Ukuran file melebihi 2 MB (' + (file.size / 1024 / 1024).toFixed(2) + ' MB). Pilih file lebih kecil.';
                    feedback.className = 'form-text text-danger fw-semibold';
                } else {
                    feedback.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
                    feedback.className = 'form-text text-success';
                }
            }

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    target.src = ev.target.result;
                    target.classList.remove('d-none');
                    const wrap = target.closest('[data-preview-wrap]');
                    if (wrap) wrap.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // ------------------------------------------------------------------
    // 7. Live Character Counters on textarea/input[maxlength]
    //    Use data-char-count="#counterId"
    // ------------------------------------------------------------------
    document.querySelectorAll('[data-char-count]').forEach((el) => {
        const counter = document.querySelector(el.getAttribute('data-char-count'));
        const max = parseInt(el.getAttribute('maxlength') || '0', 10);
        if (!counter || !max) return;

        const update = () => {
            counter.textContent = el.value.length + ' / ' + max;
            counter.classList.toggle('text-danger', el.value.length >= max);
        };
        el.addEventListener('input', update);
        update();
    });

    // ------------------------------------------------------------------
    // 8. Auto-dismiss Success Alerts after 5 seconds (pause on hover)
    // ------------------------------------------------------------------
    document.querySelectorAll('.alert-success[data-auto-dismiss]').forEach((alertEl) => {
        if (typeof bootstrap === 'undefined') return;
        let timer = setTimeout(() => bootstrap.Alert.getOrCreateInstance(alertEl).close(), 5000);
        alertEl.addEventListener('mouseenter', () => clearTimeout(timer));
        alertEl.addEventListener('mouseleave', () => {
            timer = setTimeout(() => bootstrap.Alert.getOrCreateInstance(alertEl).close(), 2500);
        });
    });
})();
