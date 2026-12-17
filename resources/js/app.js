import Alpine from 'alpinejs';

window.Alpine = Alpine;

function stopSpeech() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
}

window.addEventListener('pagehide', stopSpeech);

// Komponen pemutar audio berita (Web Speech API)
Alpine.data('bm3AudioPlayer', (rawText) => ({
    supported: 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window,
    status: 'idle', // idle | playing | paused
    rate: 1,
    utterance: null,

    init() {
        if (!this.supported) {
            return;
        }
        // Pastikan audio berhenti jika komponen dibongkar saat navigasi
        this.$watch('status', () => {});
    },

    getIndonesianVoice() {
        const voices = window.speechSynthesis.getVoices();
        return (
            voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('id')) ||
            voices.find((v) => v.default) ||
            null
        );
    },

    play() {
        if (!this.supported) {
            return;
        }
        if (this.status === 'paused') {
            window.speechSynthesis.resume();
            this.status = 'playing';
            return;
        }

        window.speechSynthesis.cancel();

        const utterance = new SpeechSynthesisUtterance(rawText);
        utterance.lang = 'id-ID';
        utterance.rate = Number(this.rate);

        const voice = this.getIndonesianVoice();
        if (voice) {
            utterance.voice = voice;
        }

        utterance.onend = () => {
            this.status = 'idle';
            this.utterance = null;
        };

        utterance.onerror = () => {
            this.status = 'idle';
            this.utterance = null;
        };

        this.utterance = utterance;
        this.status = 'playing';
        window.speechSynthesis.speak(utterance);
    },

    pause() {
        if (!this.supported || this.status !== 'playing') {
            return;
        }
        window.speechSynthesis.pause();
        this.status = 'paused';
    },

    stop() {
        if (!this.supported) {
            return;
        }
        window.speechSynthesis.cancel();
        this.status = 'idle';
        this.utterance = null;
    },

    setRate(newRate) {
        this.rate = newRate;
        if (this.status === 'playing' || this.status === 'paused') {
            this.play();
        }
    },
}));

Alpine.start();

// Navigasi SPA ringan hanya untuk portal publik (mengecualikan area /admin)
(function initPublicSpaNavigation() {
    if (window.location.pathname.startsWith('/admin')) {
        return;
    }

    const containerSelector = '[data-spa-container]';
    let activeController = null;

    function getProgressBar() {
        return document.getElementById('spa-progress-bar');
    }

    function startProgress() {
        const bar = getProgressBar();
        if (!bar) {
            return;
        }
        bar.style.opacity = '1';
        bar.style.width = '35%';
        requestAnimationFrame(() => {
            bar.style.width = '75%';
        });
    }

    function finishProgress() {
        const bar = getProgressBar();
        if (!bar) {
            return;
        }
        bar.style.width = '100%';
        setTimeout(() => {
            bar.style.opacity = '0';
            setTimeout(() => {
                bar.style.width = '0%';
            }, 180);
        }, 160);
    }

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

        document.head.querySelectorAll('script[data-spa-jsonld]').forEach((el) => el.remove());
        nextDoc.head.querySelectorAll('script[data-spa-jsonld]').forEach((el) => {
            document.head.appendChild(el.cloneNode(true));
        });
    }

    function syncActiveNavLinks(targetUrl) {
        const path = new URL(targetUrl, window.location.origin).pathname;
        document.querySelectorAll('header nav a[data-nav-link]').forEach((link) => {
            const linkPath = new URL(link.href, window.location.origin).pathname;
            const isExactHome = linkPath === '/' && path === '/';
            const isSection = linkPath !== '/' && path.startsWith(linkPath);
            const isActive = isExactHome || isSection;

            link.classList.toggle('border-accent', isActive);
            link.classList.toggle('text-accent', isActive);
            link.classList.toggle('font-semibold', isActive);
            link.classList.toggle('border-transparent', !isActive);
            link.classList.toggle('text-ink', !isActive);
        });
    }

    async function navigateTo(url, pushState = true) {
        const container = document.querySelector(containerSelector);
        if (!container) {
            window.location.href = url;
            return;
        }

        stopSpeech();

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();
        container.classList.add('spa-loading');
        startProgress();

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeController.signal,
            });

            if (!response.ok || (response.redirected && new URL(response.url).pathname.startsWith('/admin'))) {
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

            syncActiveNavLinks(url);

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
            finishProgress();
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
        stopSpeech();
        if (window.location.pathname.startsWith('/admin')) {
            window.location.reload();
            return;
        }
        navigateTo(window.location.href, false);
    });
})();
