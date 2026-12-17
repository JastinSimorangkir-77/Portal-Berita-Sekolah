@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page_title', 'Manajemen Galeri Foto')

@section('content')
<div class="bg-white border border-neutral-200">
    <div class="px-5 py-4 border-b border-neutral-200 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">Kumpulan foto dokumentasi yang tampil di halaman Galeri publik.</p>
        <a href="{{ route('admin.galeri.create') }}" class="text-xs font-semibold bg-accent text-white px-4 py-2 rounded-sm hover:bg-accent-hover transition-colors">
            + Tambah Foto
        </a>
    </div>

    @if ($galleries->isEmpty())
        <p class="p-8 text-center text-sm text-muted">Belum ada foto galeri yang diunggah.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper border-b border-neutral-200 text-[11px] uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Foto &amp; Deskripsi</th>
                        <th class="px-4 py-3 font-semibold">Pengunggah</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Terbit</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @foreach ($galleries as $item)
                        <tr class="hover:bg-paper/60">
                            <td class="px-5 py-3.5 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-20 aspect-[4/3] shrink-0 bg-paper border border-neutral-200 overflow-hidden">
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->description }}" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-ink leading-snug line-clamp-2">{{ $item->description }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $item->user->name }}</td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">{{ $item->published_at->translatedFormat('d F Y') }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3 text-xs">
                                <a href="{{ route('admin.galeri.edit', $item) }}" class="text-accent hover:underline font-medium">Sunting</a>
                                <form action="{{ route('admin.galeri.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus foto ini dari galeri?')">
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
            {{ $galleries->links() }}
        </div>
    @endif
</div>
@endsection
