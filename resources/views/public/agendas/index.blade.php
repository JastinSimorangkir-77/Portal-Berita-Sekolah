@extends('layouts.public')

@section('title', 'Agenda Sekolah — ' . ($siteSettings['site_name'] ?? 'BM3 Press'))
@section('meta_description', 'Jadwal kegiatan sekolah mendatang dan arsip kegiatan terlaksana di SMK Bina Mandiri Multimedia.')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10" x-data="{ tab: 'upcoming' }">
    <div class="border-t-2 border-neutral-900 pt-5 pb-5 mb-6">
        <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Kalender Kegiatan</p>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-ink mt-1">Agenda SMK Bina Mandiri Multimedia</h1>
        <p class="text-sm text-muted mt-1.5">Informasi jadwal kegiatan akademik, kejuruan, dan kesiswaan.</p>
    </div>

    <div class="flex border-b border-neutral-200 mb-8" role="tablist" aria-label="Filter status agenda">
        <button
            type="button"
            role="tab"
            :aria-selected="(tab === 'upcoming').toString()"
            @click="tab = 'upcoming'"
            :class="tab === 'upcoming' ? 'border-accent text-accent font-semibold' : 'border-transparent text-muted hover:text-ink'"
            class="px-5 py-3 text-sm border-b-2 -mb-px transition-colors cursor-pointer"
        >
            Mendatang ({{ $upcomingAgendas->count() }})
        </button>
        <button
            type="button"
            role="tab"
            :aria-selected="(tab === 'completed').toString()"
            @click="tab = 'completed'"
            :class="tab === 'completed' ? 'border-accent text-accent font-semibold' : 'border-transparent text-muted hover:text-ink'"
            class="px-5 py-3 text-sm border-b-2 -mb-px transition-colors cursor-pointer"
        >
            Terlaksana ({{ $completedAgendas->count() }})
        </button>
    </div>

    {{-- Tab Mendatang --}}
    <section x-show="tab === 'upcoming'" aria-label="Agenda mendatang">
        @if ($upcomingAgendas->isEmpty())
            <div class="bg-paper border border-neutral-200 p-8 text-center text-sm text-muted">
                Belum ada agenda sekolah yang dijadwalkan dalam waktu dekat.
            </div>
        @else
            <div class="divide-y divide-neutral-200 border-t border-b border-neutral-200">
                @foreach ($upcomingAgendas as $agenda)
                    <article class="py-5 flex flex-col sm:flex-row sm:items-start gap-5">
                        <div class="w-16 shrink-0 text-center border border-neutral-300 bg-paper py-2">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-accent">
                                {{ $agenda->event_date->translatedFormat('M Y') }}
                            </span>
                            <span class="block font-serif text-2xl font-bold leading-tight mt-0.5 tabular-nums text-ink">
                                {{ $agenda->event_date->format('d') }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold uppercase tracking-wider text-accent">Mendatang</span>
                                <span aria-hidden="true" class="text-muted">&middot;</span>
                                <span class="text-muted">{{ $agenda->event_date->translatedFormat('l, d F Y') }}</span>
                            </div>
                            <h2 class="font-serif text-xl font-bold text-ink mt-1">{{ $agenda->title }}</h2>
                            @if ($agenda->description)
                                <p class="text-sm text-muted mt-1.5 leading-relaxed">{{ $agenda->description }}</p>
                            @endif
                            <p class="text-xs text-muted mt-2.5">
                                Lokasi: <strong class="text-ink font-medium">{{ $agenda->location }}</strong>
                                @if ($agenda->event_time)
                                    &middot; Pukul {{ $agenda->event_time }}
                                @endif
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Tab Terlaksana --}}
    <section x-show="tab === 'completed'" x-cloak aria-label="Arsip agenda terlaksana">
        @if ($completedAgendas->isEmpty())
            <div class="bg-paper border border-neutral-200 p-8 text-center text-sm text-muted">
                Belum ada arsip agenda yang terlaksana.
            </div>
        @else
            <div class="divide-y divide-neutral-200 border-t border-b border-neutral-200">
                @foreach ($completedAgendas as $agenda)
                    <article class="py-5 flex flex-col sm:flex-row sm:items-start gap-5 opacity-85">
                        <div class="w-16 shrink-0 text-center border border-neutral-200 bg-paper py-2">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-muted">
                                {{ $agenda->event_date->translatedFormat('M Y') }}
                            </span>
                            <span class="block font-serif text-2xl font-bold leading-tight mt-0.5 tabular-nums text-muted">
                                {{ $agenda->event_date->format('d') }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold uppercase tracking-wider text-muted">Terlaksana</span>
                                <span aria-hidden="true" class="text-muted">&middot;</span>
                                <span class="text-muted">{{ $agenda->event_date->translatedFormat('l, d F Y') }}</span>
                            </div>
                            <h2 class="font-serif text-xl font-bold text-ink mt-1">{{ $agenda->title }}</h2>
                            @if ($agenda->description)
                                <p class="text-sm text-muted mt-1.5 leading-relaxed">{{ $agenda->description }}</p>
                            @endif
                            <p class="text-xs text-muted mt-2.5">
                                Lokasi: <strong class="text-ink font-medium">{{ $agenda->location }}</strong>
                                @if ($agenda->event_time)
                                    &middot; Pukul {{ $agenda->event_time }}
                                @endif
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
