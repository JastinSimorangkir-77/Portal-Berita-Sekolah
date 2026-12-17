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
        <!-- Sidebar Desktop & Mobile -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-rule flex flex-col transition-transform duration-150 md:static"
        >
            <div class="px-5 py-4 border-b border-rule flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="font-serif text-xl font-bold text-ink">
                        {{ $siteSettings['site_name'] ?? 'BM3 Press' }}
                    </a>
                    <p class="text-[11px] text-muted uppercase tracking-wider mt-0.5">Ruang Redaksi</p>
                </div>
                <button type="button" @click="sidebarOpen = false" class="md:hidden text-muted hover:text-ink p-1" aria-label="Tutup menu">
                    &times;
                </button>
            </div>

            <nav aria-label="Menu CMS" class="flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-accent text-white font-medium' : 'text-ink hover:bg-paper' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.articles.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.articles.*') ? 'bg-accent text-white font-medium' : 'text-ink hover:bg-paper' }}">
                    Berita
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-rule">
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted">Administrasi</p>
                        <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.categories.*') ? 'bg-accent text-white font-medium' : 'text-ink hover:bg-paper' }}">
                            Kategori Rubrik
                        </a>
                        <a href="{{ route('admin.agendas.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.agendas.*') ? 'bg-accent text-white font-medium' : 'text-ink hover:bg-paper' }}">
                            Agenda Sekolah
                        </a>
                        <a href="{{ route('admin.editors.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.editors.*') ? 'bg-accent text-white font-medium' : 'text-ink hover:bg-paper' }}">
                            Tim Redaksi
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.settings.*') ? 'bg-accent text-white font-medium' : 'text-ink hover:bg-paper' }}">
                            Pengaturan Situs
                        </a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-rule text-xs space-y-2">
                <div>
                    <p class="font-semibold text-ink">{{ auth()->user()->name }}</p>
                    <p class="text-muted">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor' }} (@<span>{{ auth()->user()->username }}</span>)</p>
                </div>
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('home') }}" target="_blank" class="text-accent hover:underline">Lihat Portal</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-700 hover:underline cursor-pointer">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Backdrop mobile -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/25 z-30 md:hidden"></div>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-rule px-4 sm:px-6 h-14 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="md:hidden p-1.5 border border-rule rounded text-ink" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="font-semibold text-base text-ink">@yield('page_title', 'Dashboard')</h1>
                </div>
                <a href="{{ route('admin.articles.create') }}" class="text-xs sm:text-sm font-medium bg-accent text-white px-3.5 py-1.5 rounded hover:bg-accent-hover">
                    + Tulis Berita
                </a>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-6xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-900 text-sm rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
