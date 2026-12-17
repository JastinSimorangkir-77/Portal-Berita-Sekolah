@extends('layouts.public')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-12">

    {{-- Blok Utama (Above the Fold): 8 kolom Berita Utama + 4 kolom Daftar Berita Pilihan/Terkini --}}
    @if ($featuredArticles->isNotEmpty())
        @php
            $lead = $featuredArticles->first();
            $sideArticles = $featuredArticles->slice(1);
            if ($sideArticles->count() < 3) {
                $extra = $latestArticles->whereNotIn('id', $featuredArticles->pluck('id'))->take(3 - $sideArticles->count());
                $sideArticles = $sideArticles->concat($extra);
            }
        @endphp

        <section aria-labelledby="heading-featured" class="border-t-2 border-neutral-900 pt-5">
            <div class="flex items-baseline justify-between mb-6">
                <h1 id="heading-featured" class="text-xs font-bold uppercase tracking-widest text-accent">
                    Sorotan Utama Redaksi
                </h1>
                <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-muted hover:text-accent">
                    Semua Berita &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- Kiri 8 kolom: Berita Pilihan Utama --}}
                <article class="lg:col-span-8">
                    <a href="{{ route('articles.show', $lead) }}" class="block overflow-hidden">
                        @include('public.partials.article-cover', ['article' => $lead, 'ratio' => 'aspect-[16/9]'])
                    </a>
                    <div class="mt-4">
                        <a href="{{ route('categories.show', $lead->category) }}" class="text-[11px] font-bold uppercase tracking-widest text-accent hover:underline">
                            {{ $lead->category->name }}
                        </a>
                        <h2 class="font-serif text-2xl sm:text-4xl font-bold leading-[1.15] text-ink mt-2">
                            <a href="{{ route('articles.show', $lead) }}" class="hover:text-accent transition-colors">
                                {{ $lead->title }}
                            </a>
                        </h2>
                        <p class="text-muted text-base mt-3 leading-relaxed line-clamp-2">
                            {{ $lead->excerpt }}
                        </p>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted mt-3">
                            <span>Oleh <strong class="font-semibold text-ink">{{ $lead->author->name }}</strong></span>
                            <span aria-hidden="true">&middot;</span>
                            <time datetime="{{ $lead->published_at->toIso8601String() }}">
                                {{ $lead->published_at->translatedFormat('d F Y') }}
                            </time>
                        </div>
                    </div>
                </article>

                {{-- Kanan 4 kolom: Daftar 3-4 berita lainnya dipisahkan garis tipis --}}
                @if ($sideArticles->isNotEmpty())
                    <div class="lg:col-span-4 lg:border-l lg:border-neutral-200 lg:pl-7 divide-y divide-neutral-200">
                        @foreach ($sideArticles as $item)
                            <article class="py-4 first:pt-0 last:pb-0 flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('categories.show', $item->category) }}" class="text-[10px] font-bold uppercase tracking-widest text-accent hover:underline">
                                        {{ $item->category->name }}
                                    </a>
                                    <h3 class="font-serif text-base font-bold leading-snug text-ink mt-1">
                                        <a href="{{ route('articles.show', $item) }}" class="hover:text-accent transition-colors">
                                            {{ $item->title }}
                                        </a>
                                    </h3>
                                    <p class="text-xs text-muted mt-1.5">
                                        <time datetime="{{ $item->published_at->toIso8601String() }}">
                                            {{ $item->published_at->translatedFormat('d M Y') }}
                                        </time>
                                    </p>
                                </div>
                                @if ($item->coverUrl())
                                    <a href="{{ route('articles.show', $item) }}" class="w-24 shrink-0 block">
                                        <div class="aspect-[3/2] w-full overflow-hidden bg-paper border border-neutral-200">
                                            <img src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" class="w-full h-full object-cover" loading="lazy">
                                        </div>
                                    </a>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Berita Terbaru + Sidebar Agenda (Grid 8/4) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 border-t-2 border-neutral-900 pt-8">
        <section aria-labelledby="heading-latest" class="lg:col-span-8">
            <div class="flex items-baseline justify-between border-b border-neutral-200 pb-3 mb-6">
                <h2 id="heading-latest" class="font-serif text-2xl font-bold text-ink">Berita Terbaru</h2>
                <a href="{{ route('articles.index') }}" class="text-xs font-semibold uppercase tracking-wider text-accent hover:underline">
                    Indeks Berita
                </a>
            </div>

            @if ($latestArticles->isEmpty())
                <p class="text-muted text-sm py-8">Belum ada berita yang diterbitkan.</p>
            @else
                <div class="divide-y divide-neutral-200">
                    @foreach ($latestArticles as $article)
                        <article class="py-6 first:pt-0 last:pb-0 grid grid-cols-1 sm:grid-cols-12 gap-5 items-start">
                            <a href="{{ route('articles.show', $article) }}" class="sm:col-span-5 block">
                                @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/9]'])
                            </a>
                            <div class="sm:col-span-7">
                                <a href="{{ route('categories.show', $article->category) }}" class="text-[11px] font-bold uppercase tracking-widest text-accent hover:underline">
                                    {{ $article->category->name }}
                                </a>
                                <h3 class="font-serif text-xl font-bold leading-snug text-ink mt-1.5">
                                    <a href="{{ route('articles.show', $article) }}" class="hover:text-accent transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-muted mt-2 line-clamp-2 leading-relaxed">
                                    {{ $article->excerpt }}
                                </p>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted mt-3">
                                    <time datetime="{{ $article->published_at->toIso8601String() }}">
                                        {{ $article->published_at->translatedFormat('d M Y') }}
                                    </time>
                                    <span aria-hidden="true">&middot;</span>
                                    <span class="tabular-nums">{{ number_format($article->views_count) }} pembaca</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Sidebar: Agenda Sekolah Mendatang --}}
        <aside class="lg:col-span-4">
            <section aria-labelledby="heading-agenda" class="bg-paper border border-neutral-200 p-6">
                <div class="flex items-baseline justify-between border-b border-neutral-900 pb-2.5 mb-5">
                    <h2 id="heading-agenda" class="font-serif text-xl font-bold text-ink">Agenda Sekolah</h2>
                    <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-accent hover:underline">
                        Selengkapnya
                    </a>
                </div>

                @if ($upcomingAgendas->isEmpty())
                    <p class="text-sm text-muted">Belum ada agenda mendatang dalam waktu dekat.</p>
                @else
                    <ul class="divide-y divide-neutral-200">
                        @foreach ($upcomingAgendas as $agenda)
                            <li class="py-4 first:pt-0 last:pb-0 flex gap-4 items-start">
                                <div class="w-14 shrink-0 text-center border border-neutral-300 bg-white py-1.5">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-accent">
                                        {{ $agenda->event_date->translatedFormat('M') }}
                                    </span>
                                    <span class="block font-serif text-2xl font-bold leading-none mt-1 tabular-nums text-ink">
                                        {{ $agenda->event_date->format('d') }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-ink leading-snug">
                                        {{ $agenda->title }}
                                    </h3>
                                    <p class="text-xs text-muted mt-1">
                                        @if ($agenda->event_time)
                                            <span>{{ $agenda->event_time }}</span>
                                            <span aria-hidden="true">&middot;</span>
                                        @endif
                                        <span>{{ $agenda->location }}</span>
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </div>

</div>

{{-- Strip Editor Terpilih --}}
@if ($featuredEditors->isNotEmpty())
    <section aria-labelledby="heading-editors" class="bg-paper border-t-2 border-neutral-900 border-b border-neutral-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex items-baseline justify-between mb-6">
                <h2 id="heading-editors" class="font-serif text-xl font-bold text-ink">Editor Terpilih</h2>
                <span class="text-xs text-muted">Tim Redaksi SMK Bina Mandiri Multimedia</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featuredEditors as $editor)
                    <div class="bg-white border border-neutral-200 p-4 flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-sm bg-ink text-white flex items-center justify-center text-xs font-bold shrink-0">
                            {{ strtoupper(mb_substr($editor->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink">{{ $editor->name }}</p>
                            @if ($editor->bio)
                                <p class="text-xs text-muted mt-1 line-clamp-2 leading-relaxed">{{ $editor->bio }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
