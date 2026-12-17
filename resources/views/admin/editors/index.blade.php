@extends('layouts.admin')

@section('title', 'Tim Redaksi')
@section('page_title', 'Tim Redaksi & Editor')

@section('content')
<div class="bg-white border border-rule">
    <div class="px-5 py-4 border-b border-rule flex items-center justify-between">
        <p class="text-sm text-muted">Kelola akun redaksi dan status Editor Terpilih.</p>
        <a href="{{ route('admin.editors.create') }}" class="text-xs font-semibold bg-accent text-white px-3.5 py-2 rounded hover:bg-accent-hover">
            + Tambah Akun
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-paper border-b border-rule text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Username</th>
                    <th class="px-4 py-3 font-semibold">Peran</th>
                    <th class="px-4 py-3 font-semibold">Berita</th>
                    <th class="px-4 py-3 font-semibold">Editor Terpilih</th>
                    <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-rule">
                @foreach ($editors as $editor)
                    <tr class="hover:bg-paper/60">
                        <td class="px-5 py-3.5 font-medium text-ink">{{ $editor->name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ $editor->username }}</td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 text-xs font-medium rounded border {{ $editor->isAdmin() ? 'bg-accent/10 text-accent border-accent/20' : 'bg-stone-100 text-muted border-rule' }}">
                                {{ $editor->isAdmin() ? 'Admin' : 'Editor' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-muted">{{ $editor->articles_count }}</td>
                        <td class="px-4 py-3.5">
                            <form action="{{ route('admin.editors.toggle-featured', $editor) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs px-2.5 py-1 rounded border cursor-pointer {{ $editor->is_featured_editor ? 'bg-accent text-white border-accent' : 'border-rule text-muted hover:text-ink' }}">
                                    {{ $editor->is_featured_editor ? 'Terpilih' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.editors.edit', $editor) }}" class="text-accent hover:underline font-medium">Sunting</a>
                            @if (auth()->id() !== $editor->id)
                                <form action="{{ route('admin.editors.destroy', $editor) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun redaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
