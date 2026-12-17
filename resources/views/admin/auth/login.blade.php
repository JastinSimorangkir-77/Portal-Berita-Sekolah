<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Ruang Redaksi — {{ $siteSettings['site_name'] ?? 'BM3 Press' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white border border-neutral-200 p-7 sm:p-8">
        <div class="border-b border-neutral-200 pb-4 mb-6">
            <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-ink hover:text-accent transition-colors">
                {{ $siteSettings['site_name'] ?? 'BM3 Press' }}
            </a>
            <p class="text-xs text-muted mt-1">Masuk ke Ruang Redaksi SMK Bina Mandiri Multimedia</p>
        </div>

        @if (session('success'))
            <div class="mb-4 px-3 py-2.5 bg-paper border border-neutral-200 border-l-4 border-l-emerald-700 text-xs text-ink">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-xs font-semibold text-ink mb-1.5">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent"
                >
                @error('username')
                    <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-ink mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent"
                >
                @error('password')
                    <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" type="checkbox" name="remember" class="rounded-sm border-neutral-300 text-accent">
                <label for="remember" class="text-xs text-muted">Ingat sesi saya</label>
            </div>

            <button type="submit" class="w-full py-2.5 text-sm font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover cursor-pointer transition-colors">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-neutral-200 text-center">
            <a href="{{ route('home') }}" class="text-xs text-muted hover:text-accent">&larr; Kembali ke Portal Publik</a>
        </div>
    </div>
</body>
</html>
