@extends('layouts.public')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-12">

    {{-- Berita Pilihan Redaksi --}}
    @if ($featuredArticles->isNotEmpty())
        <section aria-labelledby="heading-featured" class="bg-white border border-rule p-5 sm:p-7">
            <div class="flex items-baseline justify-between border-b-2 border-ink pb-2.5 mb-6">
                <h1 id="heading-featured" class="font-serif text-xl sm:text-2xl font-bold tracking-tight">
                    Berita Pilihan Redaksi
                </h1>
                <a href="{{ route('articles.index') }}" class="text-xs font-semibold uppercase tracking-wider text-accent hover:underline">
                    Semua Berita
                </a>
            </div>

            @php
                $lead = $featuredArticles->first();
                $others = $featuredArticles->slice(1);
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <article class="lg:col-span-7 group">
                    <a href="{{ route('articles.show', $lead) }}" class="block">
                        @include('public.partials.article-cover', ['article' => $lead, 'ratio' => 'aspect-[16/10]'])
                    </a>
                    <div class="mt-4">
                        <div class="flex items-center gap-2 text-xs text-muted">
                            <a href="{{ route('categories.show', $lead->category) }}" class="font-semibold uppercase tracking-wider text-accent hover:underline">
                                {{ $lead->category->name }}
                            </a>
                            <span>&middot;</span>
                            <time datetime="{{ $lead->published_at->toIso8601String() }}">
                                {{ $lead->published_at->translatedFormat('d F Y') }}
                            </time>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold leading-snug mt-2">
                            <a href="{{ route('articles.show', $lead) }}" class="hover:text-accent transition-colors">
                                {{ $lead->title }}
                            </a>
                        </h2>
                        <p class="text-muted mt-2.5 leading-relaxed">
                            {{ $lead->excerpt }}
                        </p>
                        <p class="text-xs text-muted mt-3">
                            Oleh <span class="font-medium text-ink">{{ $lead->author->name }}</span>
                        </p>
                    </div>
                </article>

                @if ($others->isNotEmpty())
                    <div class="lg:col-span-5 divide-y divide-rule border-t lg:border-t-0 lg:border-l border-rule lg:pl-8">
                        @foreach ($others as $item)
                            <article class="py-5 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-2 text-xs text-muted">
                                    <a href="{{ route('categories.show', $item->category) }}" class="font-semibold uppercase tracking-wider text-accent hover:underline">
                                        {{ $item->category->name }}
                                    </a>
                                    <span>&middot;</span>
                                    <time datetime="{{ $item->published_at->toIso8601String() }}">
                                        {{ $item->published_at->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <h3 class="font-serif text-xl font-bold leading-snug mt-1.5">
                                    <a href="{{ route('articles.show', $item) }}" class="hover:text-accent transition-colors">
                                        {{ $item->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-muted mt-2 line-clamp-3">
                                    {{ $item->excerpt }}
                                </p>
                                <p class="text-xs text-muted mt-2">
                                    Oleh <span class="font-medium text-ink">{{ $item->author->name }}</span>
                                </p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Berita Terbaru & Agenda Mendatang --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <section aria-labelledby="heading-latest" class="lg:col-span-8 bg-white border border-rule p-5 sm:p-7">
            <div class="flex items-baseline justify-between border-b border-ink pb-2.5 mb-6">
                <h2 id="heading-latest" class="font-serif text-xl font-bold">Berita Terbaru</h2>
                <a href="{{ route('articles.index') }}" class="text-xs font-semibold uppercase tracking-wider text-accent hover:underline">
                    Indeks Berita
                </a>
            </div>

            @if ($latestArticles->isEmpty())
                <p class="text-muted text-sm py-8">Belum ada berita yang diterbitkan.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-8">
                    @foreach ($latestArticles as $article)
                        <article class="flex flex-col">
                            <a href="{{ route('articles.show', $article) }}" class="block">
                                @include('public.partials.article-cover', ['article' => $article, 'ratio' => 'aspect-[16/10]'])
                            </a>
                            <div class="mt-3 flex-1 flex flex-col">
                                <div class="flex items-center gap-2 text-xs text-muted">
                                    <a href="{{ route('categories.show', $article->category) }}" class="font-semibold uppercase tracking-wider text-accent hover:underline">
                                        {{ $article->category->name }}
                                    </a>
                                    <span>&middot;</span>
                                    <time datetime="{{ $article->published_at->toIso8601String() }}">
                                        {{ $article->published_at->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <h3 class="font-serif text-lg font-bold leading-snug mt-1.5">
                                    <a href="{{ route('articles.show', $article) }}" class="hover:text-accent transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-muted mt-1.5 line-clamp-2 flex-1">
                                    {{ $article->excerpt }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Sidebar: Agenda Sekolah Mendatang & Editor Terpilih --}}
        <aside class="lg:col-span-4 space-y-10">
            <section aria-labelledby="heading-agenda" class="bg-white border border-rule p-5">
                <div class="flex items-baseline justify-between border-b border-rule pb-2 mb-4">
                    <h2 id="heading-agenda" class="font-serif text-lg font-bold">Agenda Mendatang</h2>
                    <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-accent hover:underline">
                        Lihat Semua
                    </a>
                </div>

                @if ($upcomingAgendas->isEmpty())
                    <p class="text-sm text-muted">Belum ada agenda mendatang dalam waktu dekat.</p>
                @else
                    <ul class="divide-y divide-rule">
                        @foreach ($upcomingAgendas as $agenda)
                            <li class="py-3.5 first:pt-0 last:pb-0 flex gap-3.5">
                                <div class="w-12 shrink-0 text-center border border-rule bg-paper py-1.5">
                                    <span class="block text-[10px] font-semibold uppercase text-accent">
                                        {{ $agenda->event_date->translatedFormat('M') }}
                                    </span>
                                    <span class="block font-serif text-lg font-bold leading-tight">
                                        {{ $agenda->event_date->format('d') }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-semibold text-ink leading-snug">
                                        {{ $agenda->title }}
                                    </h3>
                                    <p class="text-xs text-muted mt-1">
                                        {{ $agenda->location }}
                                        @if ($agenda->event_time)
                                            &middot; {{ $agenda->event_time }}
                                        @endif
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section aria-labelledby="heading-editors" class="bg-white border border-rule p-5">
                <div class="border-b border-rule pb-2 mb-4">
                    <h2 id="heading-editors" class="font-serif text-lg font-bold">Editor Terpilih</h2>
                    <p class="text-xs text-muted mt-0.5">Tim redaksi aktif SMK Bina Mandiri Multimedia</p>
                </div>

                @if ($featuredEditors->isEmpty())
                    <p class="text-sm text-muted">Belum ada daftar editor terpilih.</p>
                @else
                    <ul class="divide-y divide-rule">
                        @foreach ($featuredEditors as $editor)
                            <li class="py-3 first:pt-0 last:pb-0 flex items-start gap-3">
                                <div class="w-9 h-9 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(mb_substr($editor->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-ink">{{ $editor->name }}</p>
                                    @if ($editor->bio)
                                        <p class="text-xs text-muted mt-0.5 leading-relaxed">{{ $editor->bio }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection
