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
@php
    $cleanBody = trim(preg_replace('/\s+/', ' ', strip_tags($article->body)));
    $speechText = "{$article->title}. {$article->excerpt}. {$cleanBody}";
@endphp

<article class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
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

    <header class="border-b border-neutral-200 pb-6 mb-6">
        <a href="{{ route('categories.show', $article->category) }}" class="inline-block text-[11px] font-bold uppercase tracking-widest text-accent hover:underline">
            {{ $article->category->name }}
        </a>
        <h1 class="font-serif text-3xl sm:text-[40px] font-bold leading-[1.15] text-ink mt-2.5">
            {{ $article->title }}
        </h1>
        <p class="text-base sm:text-lg text-muted mt-3.5 leading-relaxed">
            {{ $article->excerpt }}
        </p>

        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted mt-5">
            <span>Oleh <strong class="text-ink font-semibold">{{ $article->author->name }}</strong></span>
            <span aria-hidden="true">&middot;</span>
            <time datetime="{{ $article->published_at->toIso8601String() }}">
                {{ $article->published_at->translatedFormat('l, d F Y, H:i') }} WIB
            </time>
            <span aria-hidden="true">&middot;</span>
            <span class="tabular-nums">{{ number_format($article->views_count) }} pembaca</span>
        </div>

        {{-- Bar Pemutar Audio Berita (Web Speech API id-ID) --}}
        <div
            x-data="bm3AudioPlayer(@js($speechText))"
            x-show="supported"
            x-cloak
            class="mt-5 p-3.5 bg-paper border border-neutral-200 flex flex-wrap items-center justify-between gap-3"
            role="region"
            aria-label="Dengarkan berita"
        >
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    x-show="status === 'idle' || status === 'paused'"
                    @click="play()"
                    :aria-label="status === 'paused' ? 'Lanjutkan membacakan berita' : 'Dengarkan berita ini'"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <span x-text="status === 'paused' ? 'Lanjutkan' : 'Dengarkan'">Dengarkan</span>
                </button>

                <button
                    type="button"
                    x-show="status === 'playing'"
                    x-cloak
                    @click="pause()"
                    aria-label="Jeda pembacaan berita"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-ink text-white rounded-sm hover:bg-neutral-800 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                    </svg>
                    <span>Jeda</span>
                </button>

                <button
                    type="button"
                    x-show="status !== 'idle'"
                    x-cloak
                    @click="stop()"
                    aria-label="Hentikan pembacaan berita"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium border border-neutral-300 bg-white text-ink rounded-sm hover:border-ink cursor-pointer"
                >
                    <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 6h12v12H6z"/>
                    </svg>
                    <span>Hentikan</span>
                </button>

                <span class="text-xs font-medium text-muted ml-1" x-text="statusText">Siap</span>
            </div>

            <div class="flex items-center gap-1 text-xs" role="group" aria-label="Kecepatan baca">
                <span class="text-muted mr-0.5">Kecepatan:</span>
                @foreach ([0.8, 1, 1.25, 1.5] as $speed)
                    <button
                        type="button"
                        @click="changeRate({{ $speed }})"
                        :class="rate === {{ $speed }} ? 'bg-ink text-white border-ink' : 'bg-white text-muted border-neutral-300 hover:text-ink'"
                        class="px-2 py-1 border rounded-sm font-medium tabular-nums cursor-pointer"
                        aria-label="Kecepatan {{ $speed }} kali"
                    >
                        {{ $speed }}x
                    </button>
                @endforeach
            </div>
        </div>
    </header>

    <figure class="mb-8">
        @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/9]'])
        <figcaption class="text-xs text-muted mt-2 leading-relaxed">
            Ilustrasi: {{ $article->title }} ({{ $article->category->name }} &mdash; {{ $siteSettings['site_name'] ?? 'BM3 Press' }}).
        </figcaption>
    </figure>

    <div class="space-y-6 text-[17px] sm:text-[18px] leading-relaxed text-ink">
        @foreach (preg_split("/\r\n|\n|\r/", trim($article->body)) as $paragraph)
            @if (trim($paragraph) !== '')
                <p>{{ $paragraph }}</p>
            @endif
        @endforeach
    </div>

    @if ($article->author->bio)
        <aside class="mt-10 p-5 bg-paper border border-neutral-200 flex items-start gap-4">
            <div class="w-11 h-11 rounded-sm bg-ink text-white flex items-center justify-center text-sm font-bold shrink-0">
                {{ strtoupper(mb_substr($article->author->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-muted">Penulis</p>
                <p class="font-semibold text-ink mt-0.5">{{ $article->author->name }}</p>
                <p class="text-sm text-muted mt-1 leading-relaxed">{{ $article->author->bio }}</p>
            </div>
        </aside>
    @endif

    {{-- Berita Terkait --}}
    @if ($relatedArticles->isNotEmpty())
        <section aria-labelledby="heading-related" class="mt-14 pt-8 border-t-2 border-neutral-900">
            <h2 id="heading-related" class="font-serif text-xl font-bold text-ink mb-6">
                Berita Terkait di {{ $article->category->name }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ($relatedArticles as $related)
                    <article class="group bg-white border border-rule p-3.5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                        <a href="{{ route('articles.show', $related) }}" class="block overflow-hidden">
                            @include('public.partials.article-cover', ['article' => $related, 'ratio' => 'aspect-[16/9]'])
                        </a>
                        <h3 class="font-serif text-base font-bold leading-snug text-ink mt-2.5">
                            <a href="{{ route('articles.show', $related) }}" class="group-hover:text-accent transition-colors">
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
