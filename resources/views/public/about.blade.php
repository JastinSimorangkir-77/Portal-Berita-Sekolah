@extends('layouts.public')

@section('title', 'Tentang Kami — ' . ($siteSettings['site_name'] ?? 'BM3 Press'))
@section('meta_description', $siteSettings['site_description'] ?? 'Profil resmi BM3 Press, portal berita dan dokumentasi SMK Bina Mandiri Multimedia.')

@section('content')
@php
    $siteName = $siteSettings['site_name'] ?? 'BM3 Press';
    $siteTagline = $siteSettings['site_tagline'] ?? 'Portal Berita & Agenda Resmi SMK Bina Mandiri Multimedia';
    $siteDescription = $siteSettings['site_description'] ?? '';
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-12">

    {{-- 1. Header & Profil BM3 Press --}}
    <section aria-labelledby="heading-about" class="border-t-2 border-neutral-900 pt-6">
        <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Profil Redaksi</p>
        <h1 id="heading-about" class="font-serif text-3xl sm:text-4xl font-bold text-ink mt-1.5">
            Tentang {{ $siteName }}
        </h1>
        <p class="text-base sm:text-lg text-muted mt-3 leading-relaxed max-w-3xl">
            {{ $siteTagline }}
        </p>

        <div class="mt-6 p-6 bg-paper border border-neutral-200 space-y-3 text-sm sm:text-base text-ink leading-relaxed">
            <p>
                {{ $siteDescription !== '' ? $siteDescription : 'BM3 Press merupakan portal berita, dokumentasi kegiatan, dan informasi agenda resmi SMK Bina Mandiri Multimedia.' }}
            </p>
            <p class="text-muted">
                Dikelola oleh tim redaksi sekolah bersama siswa jurnalis lintas kompetensi keahlian, {{ $siteName }} menyajikan liputan terverifikasi seputar kegiatan akademik, prestasi kejuruan, karya Rekayasa Perangkat Lunak &amp; Multimedia, serta dinamika organisasi siswa.
            </p>
        </div>
    </section>

    {{-- 2. Rubrik Liputan --}}
    <section aria-labelledby="heading-rubrik" class="border-t border-neutral-200 pt-8">
        <h2 id="heading-rubrik" class="font-serif text-2xl font-bold text-ink mb-5">Rubrik Liputan</h2>
        @if ($categories->isEmpty())
            <p class="text-sm text-muted">Belum ada kategori rubrik yang terdaftar.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('categories.show', $category) }}"
                        class="block p-4 bg-white border border-neutral-200 hover:border-accent transition-colors group"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-serif text-lg font-bold text-ink group-hover:text-accent transition-colors">
                                {{ $category->name }}
                            </span>
                            <span class="text-xs text-muted tabular-nums">{{ $category->articles_count }} berita</span>
                        </div>
                        @if ($category->description)
                            <p class="text-xs text-muted mt-1.5 leading-relaxed line-clamp-2">
                                {{ $category->description }}
                            </p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 3. Tim Redaksi --}}
    <section aria-labelledby="heading-team" class="border-t border-neutral-200 pt-8">
        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-5">
            <h2 id="heading-team" class="font-serif text-2xl font-bold text-ink">Tim Redaksi</h2>
            <span class="text-xs text-muted">Pengelola &amp; Pewarta {{ $siteName }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @foreach ($team as $member)
                <div class="p-5 bg-white border border-neutral-200 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-sm bg-ink text-white flex items-center justify-center text-sm font-bold shrink-0">
                        {{ strtoupper(mb_substr($member->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-ink">{{ $member->name }}</h3>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 border border-neutral-200 bg-paper text-muted">
                                {{ $member->isAdmin() ? 'Admin' : 'Editor' }}
                            </span>
                            @if ($member->is_featured_editor)
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 bg-accent/10 text-accent">
                                    Editor Terpilih
                                </span>
                            @endif
                        </div>
                        @if ($member->bio)
                            <p class="text-xs text-muted mt-1.5 leading-relaxed">{{ $member->bio }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. Kontak & Media Sosial --}}
    <section aria-labelledby="heading-contact" class="border-t border-neutral-200 pt-8">
        <h2 id="heading-contact" class="font-serif text-2xl font-bold text-ink mb-5">Kontak &amp; Media Sosial</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-paper border border-neutral-200 p-6 text-sm">
            <div class="space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-widest text-muted">Alamat Sekolah</p>
                <p class="text-ink leading-relaxed">
                    {{ $siteSettings['contact_address'] ?? 'SMK Bina Mandiri Multimedia' }}
                </p>
                @if (! empty($siteSettings['contact_email']))
                    <p class="pt-2 text-muted">
                        Email Redaksi:
                        <a href="mailto:{{ $siteSettings['contact_email'] }}" class="font-medium text-accent hover:underline">
                            {{ $siteSettings['contact_email'] }}
                        </a>
                    </p>
                @endif
            </div>

            <div class="space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-widest text-muted">Kanal Resmi</p>
                <div class="flex flex-wrap gap-3 pt-1 text-xs font-semibold">
                    @if (! empty($siteSettings['social_instagram']))
                        <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 bg-white border border-neutral-200 text-ink hover:border-accent hover:text-accent transition-colors">
                            Instagram
                        </a>
                    @endif
                    @if (! empty($siteSettings['social_facebook']))
                        <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 bg-white border border-neutral-200 text-ink hover:border-accent hover:text-accent transition-colors">
                            Facebook
                        </a>
                    @endif
                    @if (! empty($siteSettings['social_twitter']))
                        <a href="{{ $siteSettings['social_twitter'] }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 bg-white border border-neutral-200 text-ink hover:border-accent hover:text-accent transition-colors">
                            Twitter / X
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
