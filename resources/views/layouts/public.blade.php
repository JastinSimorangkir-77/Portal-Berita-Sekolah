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
    <div class="hidden sm:block border-b border-neutral-200 bg-paper">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-9 flex items-center justify-between text-xs text-muted">
            <div class="flex items-center gap-2">
                <span class="font-medium text-ink">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span aria-hidden="true">&middot;</span>
                <span>SMK Bina Mandiri Multimedia</span>
            </div>
            <a href="{{ route('admin.login') }}" data-no-spa class="font-medium text-muted hover:text-accent transition-colors">
                Redaksi
            </a>
        </div>
    </div>

    <!-- Navbar utama sticky -->
    <header x-data="{ mobileOpen: false, catOpen: false }" class="sticky top-0 z-40 bg-white/95 border-b border-neutral-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Kiri: Hamburger Mobile + Logo -->
                <div class="flex items-center gap-3 shrink-0">
                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden p-2 -ml-2 text-ink hover:text-accent border border-neutral-200 rounded-sm"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <a href="{{ route('home') }}" class="font-serif text-2xl sm:text-[26px] font-bold tracking-tight text-ink hover:text-accent transition-colors">
                        {{ $siteName }}
                    </a>
                </div>

                <!-- Tengah: Navigasi Desktop -->
                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 text-sm">
                    <a
                        href="{{ route('home') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-colors {{ request()->routeIs('home') ? 'border-accent text-accent font-semibold' : 'border-transparent text-ink hover:text-accent' }}"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ route('articles.index') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-colors {{ request()->routeIs('articles.*') ? 'border-accent text-accent font-semibold' : 'border-transparent text-ink hover:text-accent' }}"
                    >
                        Berita
                    </a>

                    <div class="relative" @click.away="catOpen = false">
                        <button
                            type="button"
                            @click="catOpen = !catOpen"
                            :aria-expanded="catOpen.toString()"
                            class="py-5 border-b-2 inline-flex items-center gap-1 transition-colors cursor-pointer {{ request()->routeIs('categories.*') ? 'border-accent text-accent font-semibold' : 'border-transparent text-ink hover:text-accent' }}"
                        >
                            <span>Kategori</span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="catOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            x-show="catOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            class="absolute left-0 top-full w-56 bg-white border border-neutral-200 py-1.5 z-50"
                        >
                            @foreach ($navCategories as $navCategory)
                                <a
                                    href="{{ route('categories.show', $navCategory) }}"
                                    @click="catOpen = false"
                                    class="block px-4 py-2 text-sm {{ request()->is('kategori/' . $navCategory->slug) ? 'text-accent font-semibold bg-paper' : 'text-ink hover:bg-paper hover:text-accent' }}"
                                >
                                    {{ $navCategory->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a
                        href="{{ route('agendas.index') }}"
                        data-nav-link
                        class="py-5 border-b-2 transition-colors {{ request()->routeIs('agendas.*') ? 'border-accent text-accent font-semibold' : 'border-transparent text-ink hover:text-accent' }}"
                    >
                        Agenda
                    </a>
                </nav>

                <!-- Kanan: Search Bar Sejajar (Desktop) + Tombol Login Redaksi Menonjol -->
                <div class="flex items-center gap-3 shrink-0">
                    <form action="{{ route('articles.index') }}" method="GET" class="hidden lg:flex items-center">
                        <label for="nav-search" class="sr-only">Cari berita</label>
                        <input
                            id="nav-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari berita..."
                            class="w-44 xl:w-52 text-xs px-3 py-2 bg-paper border border-neutral-200 border-r-0 rounded-l-sm focus:outline-none focus:border-accent"
                        >
                        <button
                            type="submit"
                            aria-label="Cari berita"
                            class="px-2.5 py-2 bg-paper border border-neutral-200 rounded-r-sm text-muted hover:text-accent cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </button>
                    </form>

                    <a
                        href="{{ route('admin.login') }}"
                        data-no-spa
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-ink text-white rounded-sm hover:bg-accent transition-colors"
                    >
                        <span>Login Redaksi</span>
                    </a>
                </div>
            </div>

            <!-- Drawer Menu Mobile -->
            <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" class="lg:hidden border-t border-neutral-200 py-3 space-y-2 text-sm">
                <form action="{{ route('articles.index') }}" method="GET" @submit="mobileOpen = false" class="flex pb-2">
                    <label for="mobile-nav-search" class="sr-only">Cari berita</label>
                    <input
                        id="mobile-nav-search"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari judul atau topik..."
                        class="flex-1 text-sm px-3 py-2 bg-paper border border-neutral-200 border-r-0 rounded-l-sm focus:outline-none focus:border-accent"
                    >
                    <button type="submit" aria-label="Cari berita" class="px-3.5 py-2 bg-accent text-white rounded-r-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </button>
                </form>

                <a href="{{ route('home') }}" @click="mobileOpen = false" class="block px-2 py-2 font-medium {{ request()->routeIs('home') ? 'text-accent' : 'text-ink' }}">Beranda</a>
                <a href="{{ route('articles.index') }}" @click="mobileOpen = false" class="block px-2 py-2 font-medium {{ request()->routeIs('articles.*') ? 'text-accent' : 'text-ink' }}">Berita</a>
                <a href="{{ route('agendas.index') }}" @click="mobileOpen = false" class="block px-2 py-2 font-medium {{ request()->routeIs('agendas.*') ? 'text-accent' : 'text-ink' }}">Agenda</a>
                <div class="pt-2 mt-2 border-t border-neutral-200">
                    <p class="px-2 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted">Rubrik Berita</p>
                    @foreach ($navCategories as $navCategory)
                        <a href="{{ route('categories.show', $navCategory) }}" @click="mobileOpen = false" class="block px-2 py-1.5 text-muted hover:text-accent">
                            {{ $navCategory->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    <main id="main-content" data-spa-container class="flex-1 spa-transition">
        @yield('content')
    </main>

    <footer class="mt-16 bg-black text-white border-t-2 border-neutral-900">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-white tracking-tight hover:text-neutral-300 transition-colors">
                    {{ $siteName }}
                </a>
                <p class="text-[#a3a3a3] mt-3 leading-relaxed">
                    {{ $siteDescription }}
                </p>
                <div class="flex items-center gap-3 mt-5">
                    @if (! empty($siteSettings['social_twitter']))
                        <a
                            href="{{ $siteSettings['social_twitter'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Twitter {{ $siteName }}"
                            class="w-9 h-9 rounded-sm border border-neutral-800 flex items-center justify-center text-[#a3a3a3] hover:text-white hover:border-neutral-600 transition-colors"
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
                            class="w-9 h-9 rounded-sm border border-neutral-800 flex items-center justify-center text-[#a3a3a3] hover:text-white hover:border-neutral-600 transition-colors"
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
                            class="w-9 h-9 rounded-sm border border-neutral-800 flex items-center justify-center text-[#a3a3a3] hover:text-white hover:border-neutral-600 transition-colors"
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
                <ul class="space-y-2.5 text-[#a3a3a3]">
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
                <ul class="space-y-2.5 text-[#a3a3a3]">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-white transition-colors">Berita</a></li>
                    <li><a href="{{ route('agendas.index') }}" class="hover:text-white transition-colors">Agenda</a></li>
                    <li><a href="{{ route('admin.login') }}" data-no-spa class="hover:text-white transition-colors">Redaksi</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-white uppercase tracking-wider text-xs mb-3.5">Kontak Redaksi</h3>
                <p class="text-[#a3a3a3] leading-relaxed">{{ $siteSettings['contact_address'] ?? 'SMK Bina Mandiri Multimedia' }}</p>
                @if (! empty($siteSettings['contact_email']))
                    <p class="text-[#a3a3a3] mt-2">
                        Email: <a href="mailto:{{ $siteSettings['contact_email'] }}" class="text-white hover:underline">{{ $siteSettings['contact_email'] }}</a>
                    </p>
                @endif
            </div>
        </div>

        <div class="border-t border-neutral-800">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#a3a3a3]">
                <span>&copy; {{ date('Y') }} {{ $siteName }} — SMK Bina Mandiri Multimedia.</span>
                <a href="{{ route('sitemap') }}" data-no-spa class="hover:text-white transition-colors">Peta Situs (XML)</a>
            </div>
        </div>
    </footer>
</body>
</html>
