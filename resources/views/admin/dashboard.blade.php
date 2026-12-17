@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Redaksi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    {{-- Panel 1: Sekilas --}}
    <section class="lg:col-span-5 bg-white border border-neutral-200 p-6">
        <h2 class="font-serif text-lg font-bold text-ink border-b border-neutral-200 pb-3 mb-4">Sekilas</h2>
        <dl class="divide-y divide-neutral-200 text-sm">
            <div class="py-3 flex items-center justify-between">
                <dt class="text-muted">Total Berita</dt>
                <dd class="font-semibold text-ink tabular-nums">{{ $summary['total_articles'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-muted">Berita Terbit</dt>
                <dd class="font-semibold text-emerald-700 tabular-nums">{{ $summary['published_articles'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-muted">Draf Tersimpan</dt>
                <dd class="font-semibold text-amber-700 tabular-nums">{{ $summary['draft_articles'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-muted">Agenda Mendatang</dt>
                <dd class="font-semibold text-ink tabular-nums">{{ $summary['upcoming_agendas'] }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between">
                <dt class="text-muted">Kategori Rubrik</dt>
                <dd class="font-semibold text-ink tabular-nums">{{ $summary['total_categories'] }}</dd>
            </div>
        </dl>
    </section>

    {{-- Panel 2: Aktivitas --}}
    <section class="lg:col-span-7 bg-white border border-neutral-200 p-6">
        <h2 class="font-serif text-lg font-bold text-ink border-b border-neutral-200 pb-3 mb-4">Aktivitas</h2>
        @if ($recentActivities->isEmpty())
            <p class="text-sm text-muted">Belum ada catatan aktivitas redaksi.</p>
        @else
            <ul class="divide-y divide-neutral-200 text-sm">
                @foreach ($recentActivities as $log)
                    <li class="py-3 first:pt-0 last:pb-0">
                        <p class="text-ink leading-snug">{{ $log->description }}</p>
                        <p class="text-xs text-muted mt-1">
                            {{ $log->user->name ?? 'Sistem' }} &middot; {{ $log->created_at->diffForHumans() }}
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- Panel 3: Draf Cepat --}}
    <section class="lg:col-span-12 bg-white border border-neutral-200 p-6">
        <h2 class="font-serif text-lg font-bold text-ink border-b border-neutral-200 pb-3 mb-4">Draf Cepat</h2>
        <form action="{{ route('admin.quick-draft') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label for="quick-title" class="block text-xs font-semibold text-ink mb-1.5">Judul Draf</label>
                    <input
                        id="quick-title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Tuliskan judul berita atau catatan liputan..."
                        required
                        class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent"
                    >
                    @error('title')
                        <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="quick-category" class="block text-xs font-semibold text-ink mb-1.5">Kategori Rubrik</label>
                    <select
                        id="quick-category"
                        name="category_id"
                        required
                        class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent"
                    >
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="quick-body" class="block text-xs font-semibold text-ink mb-1.5">Isi Singkat / Catatan</label>
                <textarea
                    id="quick-body"
                    name="body"
                    rows="3"
                    placeholder="Mulai tulis pokok berita di sini..."
                    required
                    class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent"
                >{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 text-sm font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover cursor-pointer transition-colors">
                    Simpan sebagai Draf
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
