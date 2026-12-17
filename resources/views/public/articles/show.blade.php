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
    $paragraphs = array_values(array_filter(
        preg_split("/\r\n|\n|\r/", trim($article->body)),
        fn (string $p): bool => trim($p) !== ''
    ));

    $readerConfig = [
        'articleId' => $article->id,
        'translateUrl' => route('articles.translate'),
        'csrfToken' => csrf_token(),
        'title' => $article->title,
        'excerpt' => $article->excerpt,
        'paragraphs' => $paragraphs,
    ];
@endphp

<article
    class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-10"
    x-data="bm3ArticleReader(@js($readerConfig))"
>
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
        <h1 class="font-serif text-3xl sm:text-[40px] font-bold leading-[1.15] text-ink mt-2.5" x-text="currentTitle">
            {{ $article->title }}
        </h1>
        <p class="text-base sm:text-lg text-muted mt-3.5 leading-relaxed" x-text="currentExcerpt">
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

        {{-- Bar Kontrol Dengarkan & Terjemahkan Berita --}}
        <div
            class="mt-5 p-3.5 bg-paper border border-neutral-200 space-y-2.5"
            role="region"
            aria-label="Dengarkan dan terjemahkan berita"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                {{-- Kontrol Audio --}}
                <div class="flex flex-wrap items-center gap-2" x-show="supported">
                    <button
                        type="button"
                        x-show="status === 'idle' || status === 'paused' || status === 'translating'"
                        :disabled="status === 'translating'"
                        @click="play()"
                        :aria-label="status === 'paused' ? 'Lanjutkan membacakan berita' : 'Dengarkan berita ini'"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover disabled:opacity-50 cursor-pointer"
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
                        x-show="status === 'playing' || status === 'paused'"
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

                {{-- Kontrol Kecepatan & Bahasa --}}
                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-1" x-show="supported" role="group" aria-label="Kecepatan baca">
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

                    <div class="flex items-center gap-1.5">
                        <label for="article-lang" class="text-muted">Bahasa:</label>
                        <select
                            id="article-lang"
                            :value="lang"
                            @change="changeLanguage($event.target.value)"
                            :disabled="status === 'translating'"
                            class="px-2.5 py-1 bg-white border border-neutral-300 rounded-sm text-ink font-medium focus:outline-none focus:border-accent disabled:opacity-50"
                        >
                            <option value="id">Indonesia</option>
                            <option value="en">Inggris</option>
                            <option value="ja">Jepang</option>
                            <option value="ko">Korea</option>
                            <option value="ar">Arab</option>
                            <option value="zh-CN">Mandarin</option>
                        </select>
                    </div>
                </div>
            </div>

            <p x-show="errorMessage" x-text="errorMessage" x-cloak class="text-xs text-red-700"></p>
        </div>
    </header>

    <figure class="mb-8">
        @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/9]'])
        <figcaption class="text-xs text-muted mt-2 leading-relaxed">
            Ilustrasi: {{ $article->title }} ({{ $article->category->name }} &mdash; {{ $siteSettings['site_name'] ?? 'BM3 Press' }}).
        </figcaption>
    </figure>

    <div class="space-y-6 text-[17px] sm:text-[18px] leading-relaxed text-ink">
        <template x-for="(paragraph, index) in currentParagraphs" :key="index">
            <p x-text="paragraph"></p>
        </template>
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
                    <article>
                        <a href="{{ route('articles.show', $related) }}" class="block">
                            @include('public.partials.article-cover', ['article' => $related, 'ratio' => 'aspect-[16/9]'])
                        </a>
                        <h3 class="font-serif text-base font-bold leading-snug text-ink mt-2.5">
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
