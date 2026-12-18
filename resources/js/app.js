import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

function stopSpeech() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
}

window.addEventListener('beforeunload', stopSpeech);
window.addEventListener('pagehide', stopSpeech);

// Pecah teks panjang menjadi potongan <= 200 karakter agar tidak terputus di Chrome
function splitSpeechChunks(text, maxLength = 200) {
    const clean = String(text || '')
        .replace(/<[^>]*>/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();

    if (!clean) {
        return [];
    }

    const sentences = clean.match(/[^.!?]+[.!?]*/g) || [clean];
    const chunks = [];
    let buffer = '';

    for (const rawSentence of sentences) {
        const sentence = rawSentence.trim();
        if (!sentence) {
            continue;
        }

        if ((buffer + ' ' + sentence).trim().length <= maxLength) {
            buffer = (buffer + ' ' + sentence).trim();
        } else {
            if (buffer) {
                chunks.push(buffer);
            }
            if (sentence.length <= maxLength) {
                buffer = sentence;
            } else {
                const words = sentence.split(' ');
                let wordBuf = '';
                for (const word of words) {
                    if ((wordBuf + ' ' + word).trim().length <= maxLength) {
                        wordBuf = (wordBuf + ' ' + word).trim();
                    } else {
                        if (wordBuf) {
                            chunks.push(wordBuf);
                        }
                        wordBuf = word;
                    }
                }
                buffer = wordBuf;
            }
        }
    }

    if (buffer) {
        chunks.push(buffer);
    }

    return chunks;
}

// Komponen pemutar audio berita (Web Speech API id-ID)
Alpine.data('bm3AudioPlayer', (rawText) => ({
    supported: 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window,
    rate: 1,
    status: 'idle', // idle | playing | paused
    chunks: [],
    chunkIndex: 0,
    activeRunId: 0,

    get statusText() {
        if (this.status === 'playing') return 'Membacakan...';
        if (this.status === 'paused') return 'Dijeda';
        return 'Siap';
    },

    getIndonesianVoice() {
        const voices = window.speechSynthesis.getVoices();
        return (
            voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('id')) ||
            voices.find((v) => v.default) ||
            null
        );
    },

    destroy() {
        this.resetAudio();
    },

    resetAudio() {
        this.activeRunId++;
        if (this.supported) {
            window.speechSynthesis.cancel();
        }
        this.chunks = [];
        this.chunkIndex = 0;
        this.status = 'idle';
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

        this.resetAudio();
        this.chunks = splitSpeechChunks(rawText, 200);
        if (this.chunks.length === 0) {
            return;
        }

        this.chunkIndex = 0;
        this.status = 'playing';
        this.speakCurrentChunk(this.activeRunId);
    },

    speakCurrentChunk(runId) {
        if (runId !== this.activeRunId || this.status !== 'playing') {
            return;
        }

        if (this.chunkIndex >= this.chunks.length) {
            this.status = 'idle';
            this.chunkIndex = 0;
            return;
        }

        const utterance = new SpeechSynthesisUtterance(this.chunks[this.chunkIndex]);
        utterance.lang = 'id-ID';
        utterance.rate = Number(this.rate);

        const voice = this.getIndonesianVoice();
        if (voice) {
            utterance.voice = voice;
        }

        utterance.onend = () => {
            if (runId !== this.activeRunId || this.status !== 'playing') {
                return;
            }
            this.chunkIndex++;
            this.speakCurrentChunk(runId);
        };

        utterance.onerror = () => {
            if (runId !== this.activeRunId) {
                return;
            }
            this.status = 'idle';
            this.chunkIndex = 0;
        };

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
        this.resetAudio();
    },

    // Wajib berhenti total & reset ke awal saat kecepatan diubah
    changeRate(newRate) {
        this.rate = Number(newRate);
        this.resetAudio();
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
            const sections = (link.dataset.navSection || '')
                .split(',')
                .map((s) => s.trim())
                .filter(Boolean);

            const isExactHome = linkPath === '/' && path === '/';
            const isSection = linkPath !== '/' && (
                path.startsWith(linkPath) || sections.some((prefix) => path.startsWith(prefix))
            );
            const isActive = isExactHome || isSection;

            link.classList.toggle('border-white', isActive);
            link.classList.toggle('text-white', isActive);
            link.classList.toggle('font-semibold', isActive);
            link.classList.toggle('border-transparent', !isActive);
            link.classList.toggle('text-white/80', !isActive);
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
        container.classList.add('spa-leaving');
        startProgress();

        const minDelay = new Promise((resolve) => setTimeout(resolve, 220));

        try {
            const [response] = await Promise.all([
                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: activeController.signal,
                }),
                minDelay,
            ]);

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
            requestAnimationFrame(() => {
                container.classList.remove('spa-leaving');
            });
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
