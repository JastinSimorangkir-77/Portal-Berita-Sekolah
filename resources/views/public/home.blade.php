@extends('layouts.public')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-12">

    {{-- 1. Berita Pilihan Redaksi (Hanya berita is_featured = true) --}}
    <section aria-labelledby="heading-featured" class="border-t-2 border-accent pt-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Pilihan Redaksi</p>
                <h1 id="heading-featured" class="font-serif text-2xl sm:text-3xl font-bold text-ink mt-0.5">
                    Berita Pilihan Utama
                </h1>
            </div>
            <a
                href="{{ route('articles.index') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover transition-all duration-200 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
            >
                <span>Lihat Semua Berita &rarr;</span>
            </a>
        </div>

        @if ($featuredArticles->isEmpty())
            <div class="bg-paper border border-rule p-10 text-center">
                <p class="font-serif text-lg text-ink">Belum ada berita pilihan redaksi untuk ditampilkan.</p>
                <p class="text-sm text-muted mt-1">Silakan jelajahi seluruh berita sekolah melalui tombol indeks di bawah ini.</p>
                <a
                    href="{{ route('articles.index') }}"
                    class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 text-xs font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover transition-all duration-200 active:scale-[0.98]"
                >
                    Lihat Semua Berita &rarr;
                </a>
            </div>
        @else
            @php
                $lead = $featuredArticles->first();
                $others = $featuredArticles->slice(1);
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Kiri 8 kolom: 1 Berita Pilihan Utama --}}
                <article class="{{ $others->isNotEmpty() ? 'lg:col-span-8' : 'lg:col-span-12' }} group bg-white border border-rule p-4 sm:p-5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                    <a href="{{ route('articles.show', $lead) }}" class="block overflow-hidden">
                        @include('public.partials.article-cover', ['article' => $lead, 'ratio' => 'aspect-[16/9]'])
                    </a>
                    <div class="mt-4">
                        <a href="{{ route('categories.show', $lead->category) }}" class="text-[11px] font-bold uppercase tracking-widest text-accent hover:underline">
                            {{ $lead->category->name }}
                        </a>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold leading-snug text-ink mt-2">
                            <a href="{{ route('articles.show', $lead) }}" class="group-hover:text-accent transition-colors">
                                {{ $lead->title }}
                            </a>
                        </h2>
                        <p class="text-muted text-sm sm:text-base mt-2.5 leading-relaxed line-clamp-2">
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

                {{-- Kanan 4 kolom: Berita Pilihan Lainnya --}}
                @if ($others->isNotEmpty())
                    <div class="lg:col-span-4 space-y-4">
                        @foreach ($others as $item)
                            <article class="group bg-white border border-rule p-4 flex items-start justify-between gap-4 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('categories.show', $item->category) }}" class="text-[10px] font-bold uppercase tracking-widest text-accent hover:underline">
                                        {{ $item->category->name }}
                                    </a>
                                    <h3 class="font-serif text-base font-bold leading-snug text-ink mt-1">
                                        <a href="{{ route('articles.show', $item) }}" class="group-hover:text-accent transition-colors">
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
                                        <div class="aspect-[3/2] w-full overflow-hidden bg-paper border border-rule">
                                            <img src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" loading="lazy">
                                        </div>
                                    </a>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- 2. Agenda Sekolah Mendatang --}}
    <section aria-labelledby="heading-agenda" class="border-t-2 border-accent pt-7">
        <div class="flex flex-wrap items-baseline justify-between gap-3 mb-6">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Kalender Sekolah</p>
                <h2 id="heading-agenda" class="font-serif text-2xl font-bold text-ink mt-0.5">Agenda Sekolah Mendatang</h2>
            </div>
            <a
                href="{{ route('agendas.index') }}"
                class="text-xs font-semibold text-accent hover:underline transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                Lihat Semua Agenda &rarr;
            </a>
        </div>

        @if ($upcomingAgendas->isEmpty())
            <div class="bg-paper border border-rule p-8 text-center text-sm text-muted">
                Belum ada agenda mendatang dalam waktu dekat.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($upcomingAgendas as $agenda)
                    <article class="group bg-white border border-rule p-5 flex gap-4 items-start transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                        <div class="w-14 shrink-0 text-center border border-rule bg-tint py-2">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-accent">
                                {{ $agenda->event_date->translatedFormat('M') }}
                            </span>
                            <span class="block font-serif text-2xl font-bold leading-none mt-1 tabular-nums text-ink">
                                {{ $agenda->event_date->format('d') }}
                            </span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-serif text-lg font-bold text-ink leading-snug group-hover:text-accent transition-colors">
                                {{ $agenda->title }}
                            </h3>
                            <p class="text-xs text-muted mt-1.5">
                                @if ($agenda->event_time)
                                    <span>{{ $agenda->event_time }}</span>
                                    <span aria-hidden="true">&middot;</span>
                                @endif
                                <span>{{ $agenda->location }}</span>
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

</div>

{{-- 3. Strip Editor Terpilih --}}
@if ($featuredEditors->isNotEmpty())
    <section aria-labelledby="heading-editors" class="bg-paper border-t-2 border-accent border-b border-rule">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex flex-wrap items-baseline justify-between gap-2 mb-6">
                <h2 id="heading-editors" class="font-serif text-xl font-bold text-ink">Editor Terpilih</h2>
                <span class="text-xs text-muted">Tim Redaksi SMK Bina Mandiri Multimedia</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($featuredEditors as $editor)
                    <div class="group bg-white border border-rule p-4 flex items-start gap-3.5 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                        <div class="w-10 h-10 rounded-sm bg-accent text-white flex items-center justify-center text-xs font-bold shrink-0">
                            {{ strtoupper(mb_substr($editor->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink group-hover:text-accent transition-colors">{{ $editor->name }}</p>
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
