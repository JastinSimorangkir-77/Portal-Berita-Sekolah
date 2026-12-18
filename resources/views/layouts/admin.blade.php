<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ruang Redaksi') — {{ $siteSettings['site_name'] ?? 'BM3 Press' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar BM3 Navy (#253264) -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-60 bg-[#253264] text-white/80 border-r border-[#1b254b] flex flex-col transition-transform duration-150 md:static shrink-0"
        >
            <div class="px-5 py-4 border-b border-white/15 flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="font-serif text-xl font-bold text-white tracking-tight">
                        {{ $siteSettings['site_name'] ?? 'BM3 Press' }}
                    </a>
                    <p class="text-[10px] text-white/65 uppercase tracking-widest mt-0.5">Ruang Redaksi</p>
                </div>
                <button type="button" @click="sidebarOpen = false" class="md:hidden text-white/70 hover:text-white p-1 text-lg leading-none" aria-label="Tutup menu">
                    &times;
                </button>
            </div>

            <nav aria-label="Menu CMS" class="flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.articles.index') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.articles.*') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Berita
                </a>
                <a href="{{ route('admin.galeri.index') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.galeri.*') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    Galeri
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-4 mt-4 border-t border-white/15">
                        <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-white/50">Administrasi</p>
                        <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.agendas.index') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.agendas.*') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            Agenda
                        </a>
                        <a href="{{ route('admin.editors.index') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.editors.*') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            Editor
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="block px-3 py-2 rounded-sm transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-white/15 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            Pengaturan
                        </a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-white/15 text-xs text-white/70">
                <p class="font-medium text-white truncate">{{ auth()->user()->name }}</p>
                <p class="mt-0.5">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor' }} &middot; @<span>{{ auth()->user()->username }}</span></p>
            </div>
        </aside>

        <!-- Backdrop mobile -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-30 md:hidden"></div>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-neutral-200 px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="md:hidden p-1.5 border border-neutral-200 rounded-sm text-ink" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="font-semibold text-sm sm:text-base text-ink truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4 text-xs shrink-0">
                    <span class="hidden sm:inline text-muted">
                        {{ auth()->user()->name }} ({{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }})
                    </span>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="font-medium text-accent hover:underline">
                        Lihat Situs
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="font-medium text-muted hover:text-red-700 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-6xl w-full mx-auto">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-5 px-4 py-2.5 bg-white border border-neutral-200 border-l-4 border-l-emerald-700 text-sm text-ink flex items-center justify-between gap-4">
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" class="text-muted hover:text-ink text-base leading-none cursor-pointer" aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" class="mb-5 px-4 py-2.5 bg-white border border-neutral-200 border-l-4 border-l-red-700 text-sm text-ink flex items-center justify-between gap-4">
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" class="text-muted hover:text-ink text-base leading-none cursor-pointer" aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
