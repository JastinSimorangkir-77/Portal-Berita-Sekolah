@extends('layouts.public')

@section('title', 'Galeri Foto — ' . ($siteSettings['site_name'] ?? 'BM3 Press'))
@section('meta_description', 'Kumpulan foto dokumentasi kegiatan dan suasana SMK Bina Mandiri Multimedia.')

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
    <div class="border-t-2 border-neutral-900 border-b border-neutral-200 pt-5 pb-6 mb-8">
        <p class="text-[11px] font-bold uppercase tracking-widest text-accent">Dokumentasi Visual</p>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-ink mt-1">Galeri Foto Sekolah</h1>
        <p class="text-sm text-muted mt-1.5">Arsip foto kegiatan dan momen penting SMK Bina Mandiri Multimedia.</p>
    </div>

    @if ($photos->isEmpty())
        <div class="bg-paper border border-neutral-200 p-12 text-center">
            <p class="font-serif text-lg text-ink">Belum ada foto di galeri.</p>
            <p class="text-sm text-muted mt-1">Foto dokumentasi yang diunggah tim redaksi akan tampil di halaman ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($photos as $photo)
                @php
                    $photoPayload = [
                        'url' => $photo->imageUrl(),
                        'description' => $photo->description,
                        'date' => $photo->published_at->translatedFormat('d F Y'),
                    ];
                @endphp
                <figure class="group border border-rule bg-white transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-accent active:scale-[0.99]">
                    <button
                        type="button"
                        @click='openLightbox(@json($photoPayload))'
                        class="block w-full text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        aria-label="Perbesar foto: {{ $photo->description }}"
                    >
                        <div class="aspect-[4/3] w-full overflow-hidden bg-paper">
                            <img
                                src="{{ $photo->imageUrl() }}"
                                alt="{{ $photo->description }}"
                                class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300"
                                loading="lazy"
                            >
                        </div>
                    </button>
                    <figcaption class="p-4 border-t border-neutral-200 space-y-2">
                        <p class="text-sm text-ink leading-relaxed">
                            {{ $photo->description }}
                        </p>
                        <time datetime="{{ $photo->published_at->toDateString() }}" class="block text-xs text-muted">
                            {{ $photo->published_at->translatedFormat('d F Y') }}
                        </time>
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
        aria-label="Pratinjau foto galeri"
    >
        <div class="bg-white max-w-4xl w-full border border-neutral-800 overflow-hidden" @click.stop>
            <div class="flex items-center justify-between px-4 py-3 border-b border-neutral-200 bg-paper">
                <span class="text-xs text-muted" x-text="activePhoto?.date"></span>
                <button
                    type="button"
                    @click="closeLightbox()"
                    aria-label="Tutup pratinjau foto"
                    class="px-2.5 py-1 text-xs font-semibold border border-neutral-300 bg-white text-ink rounded-sm hover:border-ink cursor-pointer"
                >
                    Tutup (Esc)
                </button>
            </div>

            <div class="bg-black flex items-center justify-center max-h-[70vh] overflow-hidden">
                <img
                    x-show="activePhoto"
                    :src="activePhoto?.url"
                    :alt="activePhoto?.description"
                    class="max-h-[70vh] w-auto object-contain"
                >
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-sm sm:text-base text-ink leading-relaxed" x-text="activePhoto?.description"></p>
            </div>
        </div>
    </div>
</div>
@endsection
