@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Manajemen Berita')

@section('content')
<div class="bg-white border border-neutral-200">
    <div class="px-5 py-4 border-b border-neutral-200 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('admin.articles.index') }}" class="px-3 py-1.5 rounded-sm border {{ !$status ? 'bg-ink text-white border-ink font-medium' : 'border-neutral-200 text-muted hover:text-ink' }}">
                Semua
            </a>
            <a href="{{ route('admin.articles.index', ['status' => 'published']) }}" class="px-3 py-1.5 rounded-sm border {{ $status === 'published' ? 'bg-ink text-white border-ink font-medium' : 'border-neutral-200 text-muted hover:text-ink' }}">
                Terbit
            </a>
            <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="px-3 py-1.5 rounded-sm border {{ $status === 'draft' ? 'bg-ink text-white border-ink font-medium' : 'border-neutral-200 text-muted hover:text-ink' }}">
                Draf
            </a>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="text-xs font-semibold bg-accent text-white px-4 py-2 rounded-sm hover:bg-accent-hover transition-colors">
            + Tulis Berita
        </a>
    </div>

    @if ($articles->isEmpty())
        <p class="p-8 text-center text-sm text-muted">Belum ada berita yang tersedia.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper border-b border-neutral-200 text-[11px] uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Berita</th>
                        <th class="px-4 py-3 font-semibold">Rubrik</th>
                        <th class="px-4 py-3 font-semibold">Penulis</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        @if (auth()->user()->isAdmin())
                            <th class="px-4 py-3 font-semibold">Sorotan</th>
                        @endif
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @foreach ($articles as $article)
                        <tr class="hover:bg-paper/60">
                            <td class="px-5 py-3.5 max-w-sm">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-16 aspect-[16/9] shrink-0 bg-paper border border-neutral-200 overflow-hidden">
                                        @if ($article->coverUrl())
                                            <img src="{{ $article->coverUrl() }}" alt="" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-ink truncate">{{ $article->title }}</p>
                                        <p class="text-xs text-muted mt-0.5">
                                            {{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'Belum terbit' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $article->category->name }}</td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $article->author->name }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $article->status === 'published' ? 'text-emerald-800' : 'text-amber-800' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $article->status === 'published' ? 'bg-emerald-600' : 'bg-amber-500' }}"></span>
                                    {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            @if (auth()->user()->isAdmin())
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <form action="{{ route('admin.articles.toggle-featured', $article) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs px-2.5 py-1 rounded-sm border cursor-pointer {{ $article->is_featured ? 'bg-accent text-white border-accent' : 'border-neutral-200 text-muted hover:text-ink' }}">
                                            {{ $article->is_featured ? 'Pilihan' : 'Jadikan Pilihan' }}
                                        </button>
                                    </form>
                                </td>
                            @endif
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3 text-xs">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="text-accent hover:underline font-medium">Sunting</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-neutral-200">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
