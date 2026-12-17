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
<body class="min-h-screen flex flex-col bg-paper text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-accent focus:text-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium">
        Lewati ke konten utama
    </a>

    <!-- Masthead atas -->
    <div class="border-t-4 border-accent border-b border-rule bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
            <span class="font-medium text-ink">{{ now()->translatedFormat('l, d F Y') }}</span>
            <span class="tracking-wide uppercase text-[11px] font-semibold text-accent">Edisi Resmi &middot; SMK Bina Mandiri Multimedia</span>
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 border-t border-rule/70 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <a href="{{ route('home') }}" class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-ink hover:text-accent transition-colors">
                    {{ $siteName }}
                </a>
                <p class="text-sm text-muted mt-1">{{ $siteTagline }}</p>
            </div>
            <div class="text-xs text-muted">
                <a href="{{ route('admin.login') }}" data-no-spa class="inline-flex items-center px-3 py-1.5 border border-rule bg-paper text-ink font-medium hover:border-accent hover:text-accent transition-colors">
                    Ruang Redaksi
                </a>
            </div>
        </div>
    </div>

    <!-- Navbar sticky -->
    <header x-data="{ open: false, searchOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-xs border-b border-rule">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-14">
                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-accent font-semibold' : 'text-ink hover:text-accent' }}">
                        Beranda
                    </a>
                    <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'text-accent font-semibold' : 'text-ink hover:text-accent' }}">
                        Berita
                    </a>
                    @foreach ($navCategories as $navCategory)
                        <a href="{{ route('categories.show', $navCategory) }}" class="{{ request()->is('kategori/' . $navCategory->slug) ? 'text-accent font-semibold' : 'text-muted hover:text-accent' }}">
                            {{ $navCategory->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('agendas.index') }}" class="{{ request()->routeIs('agendas.*') ? 'text-accent font-semibold' : 'text-ink hover:text-accent' }}">
                        Agenda
                    </a>
                </nav>

                <div class="flex md:hidden items-center gap-3">
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-label="Buka menu navigasi"
                        class="p-2 -ml-2 text-ink hover:text-accent border border-rule rounded-md"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <a href="{{ route('home') }}" class="font-serif font-bold text-lg text-ink">{{ $siteName }}</a>
                </div>

                <div class="flex items-center gap-2">
                    <form action="{{ route('articles.index') }}" method="GET" class="hidden sm:flex items-center">
                        <label for="nav-search" class="sr-only">Cari berita</label>
                        <input
                            id="nav-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari berita..."
                            class="w-44 lg:w-56 text-sm px-3 py-1.5 bg-paper border border-rule rounded-l-md focus:outline-none focus:border-accent"
                        >
                        <button type="submit" class="px-3 py-1.5 text-sm bg-accent text-white rounded-r-md hover:bg-accent-hover">
                            Cari
                        </button>
                    </form>
                    <button
                        type="button"
                        @click="searchOpen = !searchOpen"
                        class="sm:hidden p-2 text-ink hover:text-accent border border-rule rounded-md"
                        aria-label="Cari berita"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Form pencarian mobile -->
            <div x-show="searchOpen" x-cloak class="sm:hidden pb-3">
                <form action="{{ route('articles.index') }}" method="GET" class="flex">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Kata kunci berita..."
                        class="flex-1 text-sm px-3 py-2 bg-paper border border-rule rounded-l-md focus:outline-none focus:border-accent"
                    >
                    <button type="submit" class="px-4 py-2 text-sm bg-accent text-white rounded-r-md">Cari</button>
                </form>
            </div>

            <!-- Menu mobile -->
            <div x-show="open" x-cloak @click.away="open = false" class="md:hidden border-t border-rule py-3 space-y-1 text-sm">
                <a href="{{ route('home') }}" @click="open = false" class="block px-2 py-2 rounded hover:bg-paper font-medium">Beranda</a>
                <a href="{{ route('articles.index') }}" @click="open = false" class="block px-2 py-2 rounded hover:bg-paper font-medium">Semua Berita</a>
                <a href="{{ route('agendas.index') }}" @click="open = false" class="block px-2 py-2 rounded hover:bg-paper font-medium">Agenda Sekolah</a>
                <div class="pt-2 mt-2 border-t border-rule">
                    <p class="px-2 pb-1 text-xs font-semibold uppercase tracking-wider text-muted">Rubrik</p>
                    @foreach ($navCategories as $navCategory)
                        <a href="{{ route('categories.show', $navCategory) }}" @click="open = false" class="block px-2 py-1.5 rounded hover:bg-paper text-muted">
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

    <footer class="mt-16 bg-black text-white border-t border-neutral-800">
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
                            class="w-9 h-9 rounded-full border border-neutral-800 flex items-center justify-center text-[#a3a3a3] hover:text-white hover:border-neutral-600 transition-colors"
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
                            class="w-9 h-9 rounded-full border border-neutral-800 flex items-center justify-center text-[#a3a3a3] hover:text-white hover:border-neutral-600 transition-colors"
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
                            class="w-9 h-9 rounded-full border border-neutral-800 flex items-center justify-center text-[#a3a3a3] hover:text-white hover:border-neutral-600 transition-colors"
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
