@extends('layouts.public')

@section('title', 'Galeri Dokumentasi — ' . ($siteSettings['site_name'] ?? 'BM3 Press'))
@section('meta_description', 'Arsip foto kegiatan, prestasi, dan dokumentasi visual SMK Bina Mandiri Multimedia.')

@section('content')
<div
    class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10"
    x-data="{
        lightboxOpen: false,
        activePhoto: null,
        openLightbox(photo) {
            this.activePhoto = photo;
            this.lightboxOpen = true;
        },
        closeLightbox() {
            this.lightboxOpen = false;
            this.activePhoto = null;
        }
    }"
    @keydown.escape.window="closeLightbox()"
>
    <div class="border-t-2 border-neutral-900 border-b border-neutral-200 pt-5 pb-6 mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Dokumentasi Visual</p>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-ink mt-1">
                Galeri {{ $selectedCategory ? '— ' . $selectedCategory->name : 'Foto Sekolah' }}
            </h1>
            <p class="text-sm text-muted mt-1.5">Kumpulan foto liputan resmi SMK Bina Mandiri Multimedia.</p>
        </div>

        <form action="{{ route('gallery.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <label for="gallery-kategori" class="text-xs font-semibold text-muted shrink-0">Rubrik:</label>
            <select
                id="gallery-kategori"
                name="kategori"
                onchange="this.form.requestSubmit()"
                class="flex-1 sm:w-52 text-sm px-3.5 py-2 bg-paper border border-neutral-200 rounded-sm text-ink font-medium focus:outline-none focus:border-accent cursor-pointer"
            >
                <option value="">Semua Rubrik</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($selectedCategory && $selectedCategory->id === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($photos->isEmpty())
        <div class="bg-paper border border-neutral-200 p-12 text-center">
            <p class="font-serif text-lg text-ink">Belum ada foto dokumentasi pada rubrik ini.</p>
            <p class="text-sm text-muted mt-1">Foto akan tampil otomatis dari berita yang diterbitkan dengan gambar sampul.</p>
            @if ($selectedCategory)
                <a href="{{ route('gallery.index') }}" class="inline-block mt-4 text-sm font-semibold text-accent hover:underline">
                    Tampilkan semua foto
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($photos as $photo)
                @php
                    $photoPayload = [
                        'url' => $photo->coverUrl(),
                        'title' => $photo->title,
                        'category' => $photo->category->name,
                        'date' => $photo->published_at->translatedFormat('d F Y'),
                        'articleUrl' => route('articles.show', $photo),
                    ];
                @endphp
                <figure class="group border border-neutral-200 bg-white">
                    <button
                        type="button"
                        @click='openLightbox(@json($photoPayload))'
                        class="block w-full text-left cursor-pointer focus:outline-none"
                        aria-label="Perbesar foto: {{ $photo->title }}"
                    >
                        <div class="aspect-[4/3] w-full overflow-hidden bg-paper">
                            <img
                                src="{{ $photo->coverUrl() }}"
                                alt="{{ $photo->title }}"
                                class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-200"
                                loading="lazy"
                            >
                        </div>
                    </button>
                    <figcaption class="p-4 border-t border-neutral-200">
                        <div class="flex items-center gap-2 text-[11px] text-muted">
                            <span class="font-bold uppercase tracking-widest text-accent">{{ $photo->category->name }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <time datetime="{{ $photo->published_at->toIso8601String() }}">
                                {{ $photo->published_at->translatedFormat('d M Y') }}
                            </time>
                        </div>
                        <p class="font-serif text-base font-bold leading-snug text-ink mt-1.5 line-clamp-2">
                            <a href="{{ route('articles.show', $photo) }}" class="hover:text-accent transition-colors">
                                {{ $photo->title }}
                            </a>
                        </p>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div class="mt-12 pt-6 border-t border-neutral-200">
            {{ $photos->links() }}
        </div>
    @endif

    {{-- Lightbox Modal --}}
    <div
        x-show="lightboxOpen"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="closeLightbox()"
        class="fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau foto dokumentasi"
    >
        <div class="bg-white max-w-4xl w-full border border-neutral-800 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-4 py-3 border-b border-neutral-200 bg-paper">
                <div class="text-xs text-muted" x-show="activePhoto">
                    <span class="font-bold uppercase tracking-widest text-accent" x-text="activePhoto?.category"></span>
                    <span class="mx-1.5">&middot;</span>
                    <span x-text="activePhoto?.date"></span>
                </div>
                <button
                    type="button"
                    @click="closeLightbox()"
                    aria-label="Tutup pratinjau foto"
                    class="px-2.5 py-1 text-xs font-semibold border border-neutral-300 bg-white text-ink rounded-sm hover:border-ink cursor-pointer"
                >
                    Tutup (Esc)
                </button>
            </div>

            <div class="bg-black flex items-center justify-center max-h-[65vh] overflow-hidden">
                <img
                    x-show="activePhoto"
                    :src="activePhoto?.url"
                    :alt="activePhoto?.title"
                    class="max-h-[65vh] w-auto object-contain"
                >
            </div>

            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="font-serif text-lg font-bold text-ink leading-snug" x-text="activePhoto?.title"></p>
                <a
                    :href="activePhoto?.articleUrl"
                    @click="closeLightbox()"
                    class="shrink-0 inline-flex items-center justify-center px-4 py-2 text-xs font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover transition-colors"
                >
                    Baca Berita Terkait &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
