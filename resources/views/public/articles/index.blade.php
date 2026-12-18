@extends('layouts.public')

@section('title', ($selectedCategory ? $selectedCategory->name . ' — ' : ($search !== '' ? "Hasil Pencarian: {$search} — " : 'Semua Berita — ')) . ($siteSettings['site_name'] ?? 'BM3 Press'))

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    <div class="border-t-2 border-neutral-900 border-b border-neutral-200 pt-5 pb-6 mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-accent">
                {{ $selectedCategory ? 'Rubrik Berita' : 'Indeks Redaksi' }}
            </p>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-ink mt-1">
                @if ($selectedCategory && $search !== '')
                    {{ $selectedCategory->name }}: "{{ $search }}"
                @elseif ($selectedCategory)
                    {{ $selectedCategory->name }}
                @elseif ($search !== '')
                    Hasil pencarian: "{{ $search }}"
                @else
                    Semua Berita Sekolah
                @endif
            </h1>
        </div>

        <form action="{{ route('articles.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
            <div class="flex items-center">
                <label for="articles-search" class="sr-only">Cari berita</label>
                <input
                    id="articles-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau topik..."
                    class="flex-1 sm:w-56 text-sm px-3.5 py-2 bg-paper border border-neutral-200 border-r-0 rounded-l-sm focus:outline-none focus:border-accent"
                >
                <button type="submit" aria-label="Cari berita" class="px-3.5 py-2 bg-accent text-white rounded-r-sm hover:bg-accent-hover cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </button>
            </div>

            <div class="flex items-center gap-2">
                <label for="filter-kategori" class="text-xs font-semibold text-muted shrink-0">Kategori:</label>
                <select
                    id="filter-kategori"
                    name="kategori"
                    onchange="this.form.requestSubmit()"
                    class="flex-1 sm:w-48 text-sm px-3 py-2 bg-paper border border-neutral-200 rounded-sm text-ink font-medium focus:outline-none focus:border-accent cursor-pointer"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory && $selectedCategory->id === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    @if ($articles->isEmpty())
        <div class="bg-paper border border-neutral-200 p-10 text-center">
            <p class="font-serif text-lg text-ink">Tidak ditemukan berita yang sesuai.</p>
            <p class="text-sm text-muted mt-1">Coba pilih kategori lain atau ubah kata kunci pencarian.</p>
            @if ($search !== '' || $selectedCategory)
                <a href="{{ route('articles.index') }}" class="inline-block mt-4 text-sm font-semibold text-accent hover:underline">
                    Tampilkan semua berita
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-7 gap-y-10">
            @foreach ($articles as $article)
                <article class="group bg-white border border-rule p-4 flex flex-col transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                    <a href="{{ route('articles.show', $article) }}" class="block overflow-hidden">
                        @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/9]'])
                    </a>
                    <div class="mt-3.5 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-xs text-muted">
                            <a href="{{ route('categories.show', $article->category) }}" class="text-[11px] font-bold uppercase tracking-widest text-accent hover:underline">
                                {{ $article->category->name }}
                            </a>
                            <span aria-hidden="true">&middot;</span>
                            <time datetime="{{ $article->published_at->toIso8601String() }}">
                                {{ $article->published_at->translatedFormat('d M Y') }}
                            </time>
                        </div>
                        <h2 class="font-serif text-xl font-bold leading-snug text-ink mt-1.5">
                            <a href="{{ route('articles.show', $article) }}" class="group-hover:text-accent transition-colors">
                                {{ $article->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-muted mt-2 line-clamp-3 flex-1 leading-relaxed">
                            {{ $article->excerpt }}
                        </p>
                        <p class="text-xs text-muted mt-3">
                            Oleh <span class="font-medium text-ink">{{ $article->author->name }}</span>
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-12 pt-6 border-t border-neutral-200">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
