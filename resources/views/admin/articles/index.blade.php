@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Daftar Berita')

@section('content')
<div class="bg-white border border-rule">
    <div class="px-5 py-4 border-b border-rule flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('admin.articles.index') }}" class="px-3 py-1.5 rounded border {{ !$status ? 'bg-accent text-white border-accent' : 'border-rule text-muted hover:text-ink' }}">
                Semua
            </a>
            <a href="{{ route('admin.articles.index', ['status' => 'published']) }}" class="px-3 py-1.5 rounded border {{ $status === 'published' ? 'bg-accent text-white border-accent' : 'border-rule text-muted hover:text-ink' }}">
                Terbit
            </a>
            <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="px-3 py-1.5 rounded border {{ $status === 'draft' ? 'bg-accent text-white border-accent' : 'border-rule text-muted hover:text-ink' }}">
                Draf
            </a>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="text-xs font-semibold bg-accent text-white px-3.5 py-2 rounded hover:bg-accent-hover">
            + Tulis Berita Baru
        </a>
    </div>

    @if ($articles->isEmpty())
        <p class="p-8 text-center text-sm text-muted">Belum ada berita yang tersedia.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper border-b border-rule text-xs uppercase text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul</th>
                        <th class="px-4 py-3 font-semibold">Rubrik</th>
                        <th class="px-4 py-3 font-semibold">Penulis</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        @if (auth()->user()->isAdmin())
                            <th class="px-4 py-3 font-semibold">Pilihan</th>
                        @endif
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($articles as $article)
                        <tr class="hover:bg-paper/60">
                            <td class="px-5 py-3.5 max-w-xs">
                                <p class="font-medium text-ink truncate">{{ $article->title }}</p>
                                <p class="text-xs text-muted mt-0.5">
                                    {{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'Belum terbit' }}
                                </p>
                            </td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $article->category->name }}</td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $article->author->name }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($article->status === 'published')
                                    <span class="px-2 py-0.5 text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200 rounded">Terbit</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200 rounded">Draf</span>
                                @endif
                            </td>
                            @if (auth()->user()->isAdmin())
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <form action="{{ route('admin.articles.toggle-featured', $article) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs px-2.5 py-1 rounded border cursor-pointer {{ $article->is_featured ? 'bg-accent text-white border-accent' : 'border-rule text-muted hover:text-ink' }}">
                                            {{ $article->is_featured ? 'Pilihan' : 'Jadikan Pilihan' }}
                                        </button>
                                    </form>
                                </td>
                            @endif
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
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

        <div class="px-5 py-4 border-t border-rule">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
