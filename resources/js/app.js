import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Navigasi SPA ringan hanya untuk portal publik (mengecualikan area /admin)
(function initPublicSpaNavigation() {
    if (window.location.pathname.startsWith('/admin')) {
        return;
    }

    const containerSelector = '[data-spa-container]';
    let activeController = null;

    function isEligibleUrl(url) {
        if (url.origin !== window.location.origin) {
            return false;
        }
        if (url.pathname.startsWith('/admin')) {
            return false;
        }
        if (url.pathname === '/sitemap.xml' || url.pathname === '/robots.txt') {
            return false;
        }
        return true;
    }

    function syncHeadMeta(nextDoc) {
        document.title = nextDoc.title;

        const metaSelectors = [
            'meta[name="description"]',
            'meta[property="og:title"]',
            'meta[property="og:description"]',
            'meta[property="og:type"]',
            'meta[property="og:url"]',
        ];

        metaSelectors.forEach((selector) => {
            const current = document.head.querySelector(selector);
            const next = nextDoc.head.querySelector(selector);
            if (current && next) {
                current.setAttribute('content', next.getAttribute('content') || '');
            }
        });

        // Sinkronisasi og:image (bisa ada atau tidak tergantung halaman)
        const currentOgImage = document.head.querySelector('meta[property="og:image"]');
        const nextOgImage = nextDoc.head.querySelector('meta[property="og:image"]');
        if (nextOgImage) {
            if (currentOgImage) {
                currentOgImage.setAttribute('content', nextOgImage.getAttribute('content') || '');
            } else {
                document.head.appendChild(nextOgImage.cloneNode(true));
            }
        } else if (currentOgImage) {
            currentOgImage.remove();
        }

        // Sinkronisasi JSON-LD NewsArticle jika berpindah ke/dari detail berita
        document.head.querySelectorAll('script[data-spa-jsonld]').forEach((el) => el.remove());
        nextDoc.head.querySelectorAll('script[data-spa-jsonld]').forEach((el) => {
            document.head.appendChild(el.cloneNode(true));
        });
    }

    async function navigateTo(url, pushState = true) {
        const container = document.querySelector(containerSelector);
        if (!container) {
            window.location.href = url;
            return;
        }

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();
        container.classList.add('spa-loading');

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeController.signal,
            });

            if (!response.ok || response.redirected && new URL(response.url).pathname.startsWith('/admin')) {
                window.location.href = url;
                return;
            }

            const html = await response.text();
            const parsed = new DOMParser().parseFromString(html, 'text/html');
            const nextContainer = parsed.querySelector(containerSelector);

            if (!nextContainer) {
                window.location.href = url;
                return;
            }

            container.innerHTML = nextContainer.innerHTML;
            syncHeadMeta(parsed);

            if (pushState) {
                window.history.pushState({ spa: true }, '', url);
            }

            if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                window.Alpine.initTree(container);
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.href = url;
            }
        } finally {
            container.classList.remove('spa-loading');
        }
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0) {
            return;
        }
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest('a[href]');
        if (!link) {
            return;
        }
        if (link.hasAttribute('download') || link.hasAttribute('data-no-spa') || link.target === '_blank') {
            return;
        }

        const url = new URL(link.href, window.location.origin);
        if (!isEligibleUrl(url)) {
            return;
        }
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return;
        }

        event.preventDefault();
        navigateTo(url.href, true);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.method.toUpperCase() !== 'GET') {
            return;
        }
        if (form.hasAttribute('data-no-spa')) {
            return;
        }

        const url = new URL(form.action || window.location.href, window.location.origin);
        if (!isEligibleUrl(url)) {
            return;
        }

        const params = new URLSearchParams(new FormData(form));
        url.search = params.toString();

        event.preventDefault();
        navigateTo(url.href, true);
    });

    window.addEventListener('popstate', () => {
        if (window.location.pathname.startsWith('/admin')) {
            window.location.reload();
            return;
        }
        navigateTo(window.location.href, false);
    });
})();
