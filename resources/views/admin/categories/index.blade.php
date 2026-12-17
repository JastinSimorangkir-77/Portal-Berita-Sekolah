@extends('layouts.admin')

@section('title', 'Kategori Rubrik')
@section('page_title', 'Kategori Rubrik')

@section('content')
<div class="bg-white border border-rule">
    <div class="px-5 py-4 border-b border-rule flex items-center justify-between">
        <p class="text-sm text-muted">Daftar rubrik berita di portal sekolah.</p>
        <a href="{{ route('admin.categories.create') }}" class="text-xs font-semibold bg-accent text-white px-3.5 py-2 rounded hover:bg-accent-hover">
            + Tambah Kategori
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-paper border-b border-rule text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3 font-semibold">Nama Rubrik</th>
                    <th class="px-4 py-3 font-semibold">Slug</th>
                    <th class="px-4 py-3 font-semibold">Jumlah Berita</th>
                    <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-rule">
                @foreach ($categories as $category)
                    <tr class="hover:bg-paper/60">
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-ink">{{ $category->name }}</p>
                            @if ($category->description)
                                <p class="text-xs text-muted mt-0.5 line-clamp-1">{{ $category->description }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-muted">{{ $category->slug }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ $category->articles_count }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-accent hover:underline font-medium">Sunting</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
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
</div>
@endsection
