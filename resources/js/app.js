import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Lightweight top navigation progress bar for instant visual feedback on route changes
(function () {
    const bar = document.createElement('div');
    bar.id = 'nav-progress';
    bar.setAttribute('aria-hidden', 'true');
    Object.assign(bar.style, {
        position: 'fixed',
        top: '0',
        left: '0',
        height: '3px',
        width: '0%',
        background: 'linear-gradient(90deg, #10b981, #059669)',
        boxShadow: '0 0 8px rgba(16, 185, 129, 0.55)',
        zIndex: '9999',
        opacity: '0',
        pointerEvents: 'none',
        transition: 'width 280ms ease-out, opacity 200ms ease',
    });

    let active = false;
    let trickleTimer = null;

    function startProgress() {
        if (active) return;
        active = true;
        if (!bar.isConnected) document.body.appendChild(bar);
        bar.style.opacity = '1';
        bar.style.width = '22%';
        clearInterval(trickleTimer);
        let pct = 22;
        trickleTimer = setInterval(() => {
            if (pct < 85) {
                pct += Math.max(1.5, (90 - pct) * 0.12);
                bar.style.width = `${pct.toFixed(1)}%`;
            }
        }, 180);
    }

    function resetProgress() {
        active = false;
        clearInterval(trickleTimer);
        bar.style.opacity = '0';
        bar.style.width = '0%';
    }

    window.addEventListener('pageshow', resetProgress);

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
        if (link.origin !== window.location.origin) return;
        if (link.href === window.location.href) return;
        startProgress();
    });

    document.addEventListener('submit', (e) => {
        if (!e.defaultPrevented) startProgress();
    });

    // Safe opt-in hover/pointerdown prefetch for read-only navigation links ([data-prefetch])
    const prefetched = new Set();
    let hoverTimer = null;

    function prefetchUrl(url) {
        if (!url || prefetched.has(url) || url === window.location.href) return;
        prefetched.add(url);
        const hint = document.createElement('link');
        hint.rel = 'prefetch';
        hint.href = url;
        hint.as = 'document';
        document.head.appendChild(hint);
    }

    function schedulePrefetch(e) {
        const link = e.target.closest('a[data-prefetch][href]');
        if (!link || link.origin !== window.location.origin) return;
        if (e.type === 'pointerdown') {
            prefetchUrl(link.href);
            return;
        }
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(() => prefetchUrl(link.href), 65);
    }

    document.addEventListener('pointerenter', schedulePrefetch, true);
    document.addEventListener('pointerdown', schedulePrefetch, true);
    document.addEventListener('pointerleave', () => clearTimeout(hoverTimer), true);

    // Light floating toast notification helper
    let toastContainer = null;

    function getToastContainer() {
        if (!toastContainer || !toastContainer.isConnected) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'pos-toast-container';
            toastContainer.className = 'fixed right-4 bottom-4 z-[9998] flex max-w-sm flex-col gap-2 pointer-events-none';
            document.body.appendChild(toastContainer);
        }
        return toastContainer;
    }

    window.posToast = function (message, type = 'success') {
        const container = getToastContainer();
        const palettes = {
            success: {
                ring: 'ring-emerald-200',
                iconBg: 'bg-emerald-50 text-emerald-600',
                svg: '<path d="M20 6 9 17l-5-5" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
            },
            error: {
                ring: 'ring-red-200',
                iconBg: 'bg-red-50 text-red-600',
                svg: '<path d="M18 6 6 18M6 6l12 12" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
            },
            info: {
                ring: 'ring-amber-200',
                iconBg: 'bg-amber-50 text-amber-600',
                svg: '<circle cx="12" cy="12" r="9" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="16" r="0.8" fill="currentColor" stroke="none"/>',
            },
        };
        const p = palettes[type] || palettes.success;

        const toast = document.createElement('div');
        toast.setAttribute('role', 'status');
        toast.className = `pos-animate-in pointer-events-auto flex cursor-pointer items-center gap-3 rounded-xl bg-white px-4 py-3 text-sm font-medium text-slate-800 shadow-lg ring-1 ${p.ring} transition-opacity duration-200`;

        const iconWrap = document.createElement('span');
        iconWrap.className = `flex h-7 w-7 shrink-0 items-center justify-center rounded-lg ${p.iconBg}`;
        iconWrap.innerHTML = `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">${p.svg}</svg>`;

        const text = document.createElement('span');
        text.className = 'leading-snug';
        text.textContent = message;

        toast.appendChild(iconWrap);
        toast.appendChild(text);
        container.appendChild(toast);

        const removeToast = () => {
            if (!toast.isConnected) return;
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 220);
        };

        toast.addEventListener('click', removeToast);
        setTimeout(removeToast, 2800);
    };

    // Light confirmation modal helper (avoids collision with sweet-alert's [data-confirm])
    window.posConfirm = function ({
        title = 'Confirm action',
        message = 'Are you sure you want to continue?',
        confirmLabel = 'Confirm',
        cancelLabel = 'Cancel',
        tone = 'danger',
    } = {}) {
        return new Promise((resolve) => {
            const previouslyFocused = document.activeElement;

            const overlay = document.createElement('div');
            overlay.className = 'fixed inset-0 z-[9997] flex items-center justify-center bg-slate-500/35 p-4 backdrop-blur-xs';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');

            const isDanger = tone === 'danger';
            const iconBg = isDanger ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600';
            const confirmBtnClasses = isDanger
                ? 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500'
                : 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-600';
            const iconSvg = isDanger
                ? '<path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>'
                : '<circle cx="12" cy="12" r="9" stroke-width="1.9"/><path d="M9 12l2 2 4-4" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>';

            const dialog = document.createElement('div');
            dialog.className = 'pos-animate-in w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200';
            dialog.innerHTML = `
                <div class="flex items-start gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ${iconBg}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">${iconSvg}</svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-base font-bold text-slate-900" data-pos-title></h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600" data-pos-message></p>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <button type="button" data-pos-cancel class="cursor-pointer rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-300"></button>
                    <button type="button" data-pos-accept class="cursor-pointer rounded-xl px-4 py-2 text-sm font-semibold shadow-xs transition focus:outline-none focus:ring-2 focus:ring-offset-1 ${confirmBtnClasses}"></button>
                </div>
            `;

            dialog.querySelector('[data-pos-title]').textContent = title;
            dialog.querySelector('[data-pos-message]').textContent = message;
            const cancelBtn = dialog.querySelector('[data-pos-cancel]');
            const acceptBtn = dialog.querySelector('[data-pos-accept]');
            cancelBtn.textContent = cancelLabel;
            acceptBtn.textContent = confirmLabel;

            overlay.appendChild(dialog);
            document.body.appendChild(overlay);

            let settled = false;
            const cleanup = (result) => {
                if (settled) return;
                settled = true;
                document.removeEventListener('keydown', onKeydown);
                overlay.remove();
                if (previouslyFocused && typeof previouslyFocused.focus === 'function') {
                    previouslyFocused.focus();
                }
                resolve(result);
            };

            const onKeydown = (e) => {
                if (e.key === 'Escape') {
                    e.preventDefault();
                    cleanup(false);
                }
            };

            document.addEventListener('keydown', onKeydown);
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) cleanup(false);
            });
            cancelBtn.addEventListener('click', () => cleanup(false));
            acceptBtn.addEventListener('click', () => cleanup(true));

            acceptBtn.focus();
        });
    };

    // Delegated custom confirmation handler for links ([data-pos-confirm])
    document.addEventListener('click', async (e) => {
        const trigger = e.target.closest('a[data-pos-confirm]');
        if (!trigger) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        e.preventDefault();
        const confirmed = await window.posConfirm({
            title: trigger.dataset.posConfirmTitle || 'Confirm action',
            message: trigger.dataset.posConfirm || 'Are you sure?',
            confirmLabel: trigger.dataset.posConfirmLabel || 'Confirm',
            tone: trigger.dataset.posConfirmTone || 'danger',
        });

        if (confirmed) {
            startProgress();
            window.location.href = trigger.href;
        }
    });

    // Copy-to-clipboard handler ([data-copy])
    async function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        ta.remove();
    }

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-copy]');
        if (!btn) return;
        const value = btn.dataset.copy;
        if (!value) return;

        e.preventDefault();
        try {
            await copyText(value);
            const labelEl = btn.querySelector('[data-copy-label]');
            if (labelEl) {
                if (!labelEl.dataset.originalText) {
                    labelEl.dataset.originalText = labelEl.textContent;
                }
                labelEl.textContent = 'Copied!';
                clearTimeout(btn._copyTimer);
                btn._copyTimer = setTimeout(() => {
                    labelEl.textContent = labelEl.dataset.originalText;
                }, 1800);
            }
            window.posToast(btn.dataset.copyFeedback || 'Copied to clipboard', 'success');
        } catch {
            window.posToast('Could not copy to clipboard', 'error');
        }
    });

    // Automatic submit button loading state (prevents double submits)
    const spinnerSvg = '<svg class="h-4 w-4 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-30" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/></svg>';

    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET' || form.hasAttribute('data-no-loading')) return;

        const btn = e.submitter || form.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;

        if (!btn.dataset.originalHtml) {
            btn.dataset.originalHtml = btn.innerHTML;
        }

        // Defer disabling so the submitter's name/value still serializes with the form
        setTimeout(() => {
            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-wait');
            const label = btn.textContent.trim() || 'Working...';
            btn.innerHTML = `<span class="inline-flex items-center justify-center gap-2">${spinnerSvg}<span>${label}</span></span>`;
        }, 0);
    });

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('button[data-original-html]').forEach((btn) => {
            btn.innerHTML = btn.dataset.originalHtml;
            btn.disabled = false;
            btn.classList.remove('opacity-80', 'cursor-wait');
            delete btn.dataset.originalHtml;
        });
    });

    // Keyboard shortcut "/" to focus the primary search input
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && !e.metaKey && !e.ctrlKey && !e.altKey) {
            const active = document.activeElement;
            const tag = active ? active.tagName : '';
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || active?.isContentEditable) return;
            const searchInput = document.querySelector('[data-search-input]');
            if (!searchInput) return;
            e.preventDefault();
            searchInput.focus();
            searchInput.select?.();
        } else if (e.key === 'Escape' && document.activeElement?.hasAttribute('data-search-input')) {
            document.activeElement.blur();
        }
    });

    // Drag-and-drop image upload enhancement ([data-dropzone])
    function setDropzoneActive(el, active) {
        el.classList.toggle('pos-dropzone-active', active);
    }

    ['dragenter', 'dragover'].forEach((evtName) => {
        document.addEventListener(evtName, (e) => {
            const dz = e.target.closest('[data-dropzone]');
            if (!dz) return;
            e.preventDefault();
            setDropzoneActive(dz, true);
        });
    });

    ['dragleave', 'dragend'].forEach((evtName) => {
        document.addEventListener(evtName, (e) => {
            const dz = e.target.closest('[data-dropzone]');
            if (!dz) return;
            if (!dz.contains(e.relatedTarget)) {
                setDropzoneActive(dz, false);
            }
        });
    });

    document.addEventListener('drop', (e) => {
        const dz = e.target.closest('[data-dropzone]');
        if (!dz) return;
        e.preventDefault();
        setDropzoneActive(dz, false);

        const input = dz.querySelector('input[type="file"]');
        const files = e.dataTransfer?.files;
        if (!input || !files || !files.length) return;

        const file = files[0];
        if (!file.type.startsWith('image/')) {
            window.posToast('Please drop an image file (PNG, JPG, or WEBP).', 'info');
            return;
        }

        try {
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
        } catch {
            input.files = files;
        }
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
})();
