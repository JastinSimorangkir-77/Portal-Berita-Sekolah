@props(['article', 'ratio' => 'aspect-[16/9]'])

@php
    $coverUrl = $article->coverUrl();
@endphp

@if ($coverUrl)
    <div class="{{ $ratio }} w-full overflow-hidden bg-paper border border-rule">
        <img
            src="{{ $coverUrl }}"
            alt="{{ $article->title }}"
            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300"
            loading="lazy"
        >
    </div>
@else
    <div class="{{ $ratio }} w-full bg-paper border border-neutral-200 flex flex-col items-center justify-center p-6 text-center">
        <span class="text-[11px] font-bold uppercase tracking-widest text-accent">
            {{ $article->category->name ?? 'BM3 Press' }}
        </span>
        <span class="font-serif text-lg text-muted mt-1">SMK Bina Mandiri Multimedia</span>
    </div>
@endif
