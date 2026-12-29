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
})();
