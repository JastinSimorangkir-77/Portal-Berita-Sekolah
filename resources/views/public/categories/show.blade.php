@extends('layouts.public')

@section('title', $category->name . ' — ' . ($siteSettings['site_name'] ?? 'BM3 Press'))
@section('meta_description', $category->description ?? 'Kumpulan berita rubrik ' . $category->name)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    <div class="border-t-2 border-neutral-900 border-b border-neutral-200 pt-5 pb-6 mb-8 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Rubrik Berita</p>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-ink mt-1">{{ $category->name }}</h1>
            @if ($category->description)
                <p class="text-sm text-muted mt-2 max-w-2xl leading-relaxed">{{ $category->description }}</p>
            @endif
        </div>

        <form action="{{ route('articles.index') }}" method="GET" class="flex items-center w-full lg:w-auto">
            <input type="hidden" name="kategori" value="{{ $category->slug }}">
            <label for="category-search" class="sr-only">Cari berita di {{ $category->name }}</label>
            <input
                id="category-search"
                type="search"
                name="q"
                placeholder="Cari di {{ $category->name }}..."
                class="flex-1 sm:w-56 text-sm px-3.5 py-2 bg-paper border border-neutral-200 border-r-0 rounded-l-sm focus:outline-none focus:border-accent"
            >
            <button type="submit" aria-label="Cari berita" class="px-3.5 py-2 bg-accent text-white rounded-r-sm hover:bg-accent-hover cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </button>
        </form>
    </div>

    @if ($articles->isEmpty())
        <div class="bg-paper border border-neutral-200 p-10 text-center">
            <p class="font-serif text-lg text-ink">Belum ada berita pada rubrik ini.</p>
            <a href="{{ route('articles.index') }}" class="inline-block mt-3 text-sm font-semibold text-accent hover:underline">
                Jelajahi semua berita
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-7 gap-y-10">
            @foreach ($articles as $article)
                <article class="flex flex-col">
                    <a href="{{ route('articles.show', $article) }}" class="block">
                        @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/9]'])
                    </a>
                    <div class="mt-3.5 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-xs text-muted">
                            <time datetime="{{ $article->published_at->toIso8601String() }}">
                                {{ $article->published_at->translatedFormat('d M Y') }}
                            </time>
                            <span aria-hidden="true">&middot;</span>
                            <span class="tabular-nums">{{ number_format($article->views_count) }} pembaca</span>
                        </div>
                        <h2 class="font-serif text-xl font-bold leading-snug text-ink mt-1.5">
                            <a href="{{ route('articles.show', $article) }}" class="hover:text-accent transition-colors">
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
