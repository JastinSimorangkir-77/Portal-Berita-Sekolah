<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $siteName = $siteSettings['site_name'] ?? 'BM3 Press';
        $siteTagline = $siteSettings['site_tagline'] ?? 'Portal Berita & Agenda Resmi SMK Bina Mandiri Multimedia';
        $siteDescription = $siteSettings['site_description'] ?? $siteTagline;
        $metaTitle = trim($__env->yieldContent('title', $siteName . ' — ' . $siteTagline));
        $metaDescription = trim($__env->yieldContent('meta_description', $siteDescription));
        $ogType = trim($__env->yieldContent('og_type', 'website'));
        $ogImage = trim($__env->yieldContent('og_image', ''));
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">

    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($ogImage !== '')
        <meta property="og:image" content="{{ $ogImage }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-white text-ink">
    <div id="spa-progress-bar" aria-hidden="true"></div>

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-accent focus:text-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium">
        Lewati ke konten utama
    </a>

    <!-- Baris atas tipis -->
    <div class="hidden sm:block border-b border-[#1b254b] bg-[#1b254b] text-white/85">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-8 flex items-center justify-between text-xs">
            <span class="font-medium text-white">{{ now()->translatedFormat('l, d F Y') }}</span>
            <span>SMK Bina Mandiri Multimedia</span>
        </div>
    </div>

    <!-- Navbar utama sticky BM3 Navy bertekstur -->
    <header
        x-data="{ mobileOpen: false }"
        class="sticky top-0 z-40 relative overflow-hidden bg-[#253264] text-white border-b border-[#1b254b] shadow-sm"
    >
        <!-- Lapisan foto latar + overlay BM3 Navy pekat -->
        <div
            aria-hidden="true"
            class="absolute inset-0 bg-cover bg-center opacity-25 mix-blend-luminosity pointer-events-none"
            style="background-image: url('/storage/galleries/galeri-4.jpg');"
        ></div>
        <div
            aria-hidden="true"
            class="absolute inset-0 bg-gradient-to-r from-[#253264]/95 via-[#253264]/88 to-[#1b254b]/95 pointer-events-none"
        ></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Kiri: Hamburger Mobile + Logo -->
                <div class="flex items-center gap-3 shrink-0">
                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden p-2 -ml-2 text-white hover:bg-white/10 border border-white/20 rounded-sm transition-all duration-200 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <a href="{{ route('home') }}" class="font-serif text-2xl sm:text-[26px] font-bold tracking-tight text-white hover:text-white/90 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-sm">
                        {{ $siteName }}
                    </a>
                </div>

                <!-- Tengah: Navigasi Desktop (5 Menu Utama) -->
                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-7 text-sm">
                    <a
                        href="{{ route('home') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('home') ? 'border-white text-white font-semibold' : 'border-transparent text-white/80 hover:text-white hover:border-white/50' }}"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ route('articles.index') }}"
                        data-nav-link
                        data-nav-section="/berita,/kategori"
                        class="py-5 border-b-2 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('articles.*') || request()->routeIs('categories.*') ? 'border-white text-white font-semibold' : 'border-transparent text-white/80 hover:text-white hover:border-white/50' }}"
                    >
                        Berita
                    </a>
                    <a
                        href="{{ route('agendas.index') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('agendas.*') ? 'border-white text-white font-semibold' : 'border-transparent text-white/80 hover:text-white hover:border-white/50' }}"
                    >
                        Agenda
                    </a>
                    <a
                        href="{{ route('gallery.index') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('gallery.*') ? 'border-white text-white font-semibold' : 'border-transparent text-white/80 hover:text-white hover:border-white/50' }}"
                    >
                        Galeri
                    </a>
                    <a
                        href="{{ route('about') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('about') ? 'border-white text-white font-semibold' : 'border-transparent text-white/80 hover:text-white hover:border-white/50' }}"
                    >
                        Tentang Kami
                    </a>
                </nav>

                <!-- Kanan: Tombol Akses Redaksi -->
                <div class="flex items-center shrink-0">
                    @auth
                        @if (in_array(auth()->user()->role, ['admin', 'editor'], true))
                            <a
                                href="{{ route('admin.dashboard') }}"
                                data-no-spa
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-white text-[#253264] rounded-sm hover:bg-[#eef1f8] transition-all duration-200 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            >
                                <span>Kembali ke Dashboard</span>
                            </a>
                        @endif
                    @else
                        <a
                            href="{{ route('admin.login') }}"
                            data-no-spa
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold bg-white text-[#253264] rounded-sm hover:bg-[#eef1f8] transition-all duration-200 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            <span>Masuk</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Drawer Menu Mobile -->
            <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" class="lg:hidden border-t border-white/15 py-3 space-y-1 text-sm">
                <a href="{{ route('home') }}" @click="mobileOpen = false" class="block px-3 py-2 rounded-sm font-medium {{ request()->routeIs('home') ? 'bg-white/15 text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">Beranda</a>
                <a href="{{ route('articles.index') }}" @click="mobileOpen = false" class="block px-3 py-2 rounded-sm font-medium {{ request()->routeIs('articles.*') || request()->routeIs('categories.*') ? 'bg-white/15 text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">Berita</a>
                <a href="{{ route('agendas.index') }}" @click="mobileOpen = false" class="block px-3 py-2 rounded-sm font-medium {{ request()->routeIs('agendas.*') ? 'bg-white/15 text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">Agenda</a>
                <a href="{{ route('gallery.index') }}" @click="mobileOpen = false" class="block px-3 py-2 rounded-sm font-medium {{ request()->routeIs('gallery.*') ? 'bg-white/15 text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">Galeri</a>
                <a href="{{ route('about') }}" @click="mobileOpen = false" class="block px-3 py-2 rounded-sm font-medium {{ request()->routeIs('about') ? 'bg-white/15 text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">Tentang Kami</a>
            </div>
        </div>
    </header>

    <main id="main-content" data-spa-container class="flex-1 spa-transition">
        @yield('content')
    </main>

    <footer class="mt-16 bg-[#253264] text-white border-t-2 border-[#1b254b]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-white tracking-tight hover:text-white/80 transition-colors">
                    {{ $siteName }}
                </a>
                <p class="text-white/75 mt-3 leading-relaxed">
                    {{ $siteDescription }}
                </p>
                <div class="flex items-center gap-3 mt-5">
                    @if (! empty($siteSettings['social_twitter']))
                        <a
                            href="{{ $siteSettings['social_twitter'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Twitter {{ $siteName }}"
                            class="w-9 h-9 rounded-sm border border-white/20 flex items-center justify-center text-white/80 hover:text-white hover:border-white/50 hover:bg-white/10 transition-all duration-200"
                        >
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                    @endif
                    @if (! empty($siteSettings['social_facebook']))
                        <a
                            href="{{ $siteSettings['social_facebook'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook {{ $siteName }}"
                            class="w-9 h-9 rounded-sm border border-white/20 flex items-center justify-center text-white/80 hover:text-white hover:border-white/50 hover:bg-white/10 transition-all duration-200"
                        >
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.6v3h2.7v8h3.2z"/>
                            </svg>
                        </a>
                    @endif
                    @if (! empty($siteSettings['social_instagram']))
                        <a
                            href="{{ $siteSettings['social_instagram'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram {{ $siteName }}"
                            class="w-9 h-9 rounded-sm border border-white/20 flex items-center justify-center text-white/80 hover:text-white hover:border-white/50 hover:bg-white/10 transition-all duration-200"
                        >
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5zm8.95 1.35a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4z"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-white uppercase tracking-wider text-xs mb-3.5">Rubrik Berita</h3>
                <ul class="space-y-2.5 text-white/75">
                    @foreach ($navCategories as $navCategory)
                        <li>
                            <a href="{{ route('categories.show', $navCategory) }}" class="hover:text-white transition-colors">
                                {{ $navCategory->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-white uppercase tracking-wider text-xs mb-3.5">Tautan Cepat</h3>
                <ul class="space-y-2.5 text-white/75">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-white transition-colors">Berita</a></li>
                    <li><a href="{{ route('agendas.index') }}" class="hover:text-white transition-colors">Agenda</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="hover:text-white transition-colors">Galeri</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-white uppercase tracking-wider text-xs mb-3.5">Kontak Redaksi</h3>
                <p class="text-white/75 leading-relaxed">{{ $siteSettings['contact_address'] ?? 'SMK Bina Mandiri Multimedia' }}</p>
                @if (! empty($siteSettings['contact_email']))
                    <p class="text-white/75 mt-2">
                        Email: <a href="mailto:{{ $siteSettings['contact_email'] }}" class="text-white hover:underline">{{ $siteSettings['contact_email'] }}</a>
                    </p>
                @endif
            </div>
        </div>

        <div class="border-t border-white/15 bg-[#1b254b]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/75">
                <span>&copy; {{ date('Y') }} {{ $siteName }} — SMK Bina Mandiri Multimedia.</span>
                <a href="{{ route('sitemap') }}" data-no-spa class="hover:text-white transition-colors">Peta Situs (XML)</a>
            </div>
        </div>
    </footer>
</body>
</html>
