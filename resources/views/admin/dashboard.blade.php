@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Redaksi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    {{-- Panel 1: Sekilas (Statistik + 2 Grafik Pembaca Chart.js) --}}
    <section class="lg:col-span-12 bg-white border border-neutral-200 p-6 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 pb-3">
            <h2 class="font-serif text-lg font-bold text-ink">Sekilas</h2>
            <div class="flex items-center gap-1.5 text-xs" aria-label="Rentang waktu grafik">
                <span class="text-muted mr-1">Grafik Harian:</span>
                @foreach ([7, 14, 30] as $option)
                    <a
                        href="{{ route('admin.dashboard', ['days' => $option]) }}"
                        class="px-2.5 py-1 rounded-sm border {{ $days === $option ? 'bg-ink text-white border-ink font-semibold' : 'bg-paper text-muted border-neutral-200 hover:text-ink' }}"
                    >
                        {{ $option }} Hari
                    </a>
                @endforeach
            </div>
        </div>

        <dl class="grid grid-cols-2 sm:grid-cols-5 gap-4 border-b border-neutral-200 pb-6 text-sm">
            <div class="p-3 bg-paper border border-neutral-200">
                <dt class="text-xs text-muted">Total Berita</dt>
                <dd class="text-xl font-bold text-ink tabular-nums mt-1">{{ $summary['total_articles'] }}</dd>
            </div>
            <div class="p-3 bg-paper border border-neutral-200">
                <dt class="text-xs text-muted">Berita Terbit</dt>
                <dd class="text-xl font-bold text-emerald-700 tabular-nums mt-1">{{ $summary['published_articles'] }}</dd>
            </div>
            <div class="p-3 bg-paper border border-neutral-200">
                <dt class="text-xs text-muted">Draf Tersimpan</dt>
                <dd class="text-xl font-bold text-amber-700 tabular-nums mt-1">{{ $summary['draft_articles'] }}</dd>
            </div>
            <div class="p-3 bg-paper border border-neutral-200">
                <dt class="text-xs text-muted">Agenda Mendatang</dt>
                <dd class="text-xl font-bold text-ink tabular-nums mt-1">{{ $summary['upcoming_agendas'] }}</dd>
            </div>
            <div class="p-3 bg-paper border border-neutral-200 col-span-2 sm:col-span-1">
                <dt class="text-xs text-muted">Kategori Rubrik</dt>
                <dd class="text-xl font-bold text-ink tabular-nums mt-1">{{ $summary['total_categories'] }}</dd>
            </div>
        </dl>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">
                    Pembaca per Berita Terbit ({{ count($articleChart['values']) }} Berita)
                </h3>
                <div class="h-64 relative">
                    <canvas id="chart-article-views"></canvas>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">
                    Total Pembaca per Hari ({{ $days }} Hari Terakhir)
                </h3>
                <div class="h-64 relative">
                    <canvas id="chart-daily-views"></canvas>
                </div>
            </div>
        </div>
    </section>

    {{-- Panel 2: Aktivitas --}}
    <section class="lg:col-span-5 bg-white border border-neutral-200 p-6">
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
    <section class="lg:col-span-7 bg-white border border-neutral-200 p-6">
        <h2 class="font-serif text-lg font-bold text-ink border-b border-neutral-200 pb-3 mb-4">Draf Cepat</h2>
        <form action="{{ route('admin.quick-draft') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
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
                    rows="4"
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.Chart !== 'function') {
        return;
    }

    const articleData = @json($articleChart);
    const dailyData = @json($dailyChart);

    const barCanvas = document.getElementById('chart-article-views');
    if (barCanvas) {
        new window.Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: articleData.labels,
                datasets: [{
                    label: 'Jumlah Pembaca',
                    data: articleData.values,
                    backgroundColor: '#253264',
                    borderRadius: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: (items) => {
                                const idx = items[0]?.dataIndex ?? 0;
                                return articleData.fullTitles[idx] || '';
                            },
                            label: (ctx) => ` ${ctx.parsed.y} pembaca`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#52525b' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 11 }, color: '#52525b' },
                        grid: { color: '#e5e7eb' }
                    }
                }
            }
        });
    }

    const lineCanvas = document.getElementById('chart-daily-views');
    if (lineCanvas) {
        new window.Chart(lineCanvas, {
            type: 'line',
            data: {
                labels: dailyData.labels,
                datasets: [{
                    label: 'Total Pembaca',
                    data: dailyData.values,
                    borderColor: '#253264',
                    backgroundColor: 'rgba(37, 50, 100, 0.1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#253264',
                    fill: true,
                    tension: 0.25,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.y} pembaca`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#52525b' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 11 }, color: '#52525b' },
                        grid: { color: '#e5e7eb' }
                    }
                }
            }
        });
    }
});
</script>
@endsection
