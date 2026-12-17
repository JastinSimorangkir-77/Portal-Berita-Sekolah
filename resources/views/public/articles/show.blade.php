@extends('layouts.public')

@section('title', $article->title . ' — ' . ($siteSettings['site_name'] ?? 'BM3 Press'))
@section('meta_description', $article->excerpt)
@section('og_type', 'article')
@if ($article->coverUrl())
    @section('og_image', $article->coverUrl())
@endif

@push('head')
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $article->title,
        'description' => $article->excerpt,
        'datePublished' => $article->published_at->toIso8601String(),
        'dateModified' => $article->updated_at->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => $article->author->name,
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => $siteSettings['site_name'] ?? 'BM3 Press',
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('articles.show', $article),
        ],
    ];

    if ($article->coverUrl()) {
        $jsonLd['image'] = [$article->coverUrl()];
    }
@endphp
<script type="application/ld+json" data-spa-jsonld>{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li><a href="{{ route('home') }}" class="hover:text-accent">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li>
                <a href="{{ route('categories.show', $article->category) }}" class="hover:text-accent">
                    {{ $article->category->name }}
                </a>
            </li>
            <li aria-hidden="true">/</li>
            <li class="text-ink font-medium truncate max-w-xs sm:max-w-md" aria-current="page">{{ $article->title }}</li>
        </ol>
    </nav>

    <header class="border-b border-rule pb-6 mb-8">
        <a href="{{ route('categories.show', $article->category) }}" class="inline-block text-xs font-semibold uppercase tracking-wider text-accent hover:underline">
            {{ $article->category->name }}
        </a>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-ink mt-2">
            {{ $article->title }}
        </h1>
        <p class="text-base sm:text-lg text-muted mt-3 leading-relaxed">
            {{ $article->excerpt }}
        </p>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted mt-5">
            <span>Ditulis oleh <strong class="text-ink font-semibold">{{ $article->author->name }}</strong></span>
            <span>&middot;</span>
            <time datetime="{{ $article->published_at->toIso8601String() }}">
                {{ $article->published_at->translatedFormat('l, d F Y, H:i') }} WIB
            </time>
            <span>&middot;</span>
            <span>{{ number_format($article->views_count) }} pembaca</span>
        </div>
    </header>

    <div class="mb-8">
        @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/9]'])
    </div>

    <div class="space-y-5 text-base sm:text-[17px] leading-[1.8] text-ink">
        @foreach (preg_split("/\r\n|\n|\r/", trim($article->body)) as $paragraph)
            @if (trim($paragraph) !== '')
                <p>{{ $paragraph }}</p>
            @endif
        @endforeach
    </div>

    @if ($article->author->bio)
        <aside class="mt-10 p-5 bg-white border border-rule flex items-start gap-4">
            <div class="w-11 h-11 rounded-full bg-accent text-white flex items-center justify-center text-sm font-bold shrink-0">
                {{ strtoupper(mb_substr($article->author->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Penulis</p>
                <p class="font-semibold text-ink mt-0.5">{{ $article->author->name }}</p>
                <p class="text-sm text-muted mt-1 leading-relaxed">{{ $article->author->bio }}</p>
            </div>
        </aside>
    @endif

    {{-- Berita Terkait --}}
    @if ($relatedArticles->isNotEmpty())
        <section aria-labelledby="heading-related" class="mt-14 pt-8 border-t border-ink">
            <h2 id="heading-related" class="font-serif text-xl font-bold mb-6">
                Berita Terkait di {{ $article->category->name }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($relatedArticles as $related)
                    <article>
                        <a href="{{ route('articles.show', $related) }}" class="block">
                            @include('public.partials.article-cover', ['article' => $related])
                        </a>
                        <h3 class="font-serif text-base font-bold leading-snug mt-2.5">
                            <a href="{{ route('articles.show', $related) }}" class="hover:text-accent transition-colors">
                                {{ $related->title }}
                            </a>
                        </h3>
                        <p class="text-xs text-muted mt-1.5">
                            {{ $related->published_at->translatedFormat('d M Y') }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
