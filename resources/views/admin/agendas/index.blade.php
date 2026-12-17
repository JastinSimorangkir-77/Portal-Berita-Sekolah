@extends('layouts.admin')

@section('title', 'Agenda Sekolah')
@section('page_title', 'Agenda Sekolah')

@section('content')
<div class="bg-white border border-rule">
    <div class="px-5 py-4 border-b border-rule flex items-center justify-between">
        <p class="text-sm text-muted">Jadwal kegiatan mendatang dan arsip kegiatan terlaksana.</p>
        <a href="{{ route('admin.agendas.create') }}" class="text-xs font-semibold bg-accent text-white px-3.5 py-2 rounded hover:bg-accent-hover">
            + Tambah Agenda
        </a>
    </div>

    @if ($agendas->isEmpty())
        <p class="p-8 text-center text-sm text-muted">Belum ada agenda yang tercatat.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper border-b border-rule text-xs uppercase text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kegiatan</th>
                        <th class="px-4 py-3 font-semibold">Tanggal &amp; Waktu</th>
                        <th class="px-4 py-3 font-semibold">Lokasi</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($agendas as $agenda)
                        <tr class="hover:bg-paper/60">
                            <td class="px-5 py-3.5 font-medium text-ink">{{ $agenda->title }}</td>
                            <td class="px-4 py-3.5 text-muted whitespace-nowrap">
                                {{ $agenda->event_date->translatedFormat('d M Y') }}
                                @if ($agenda->event_time)
                                    <span class="block text-xs">{{ $agenda->event_time }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-muted">{{ $agenda->location }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($agenda->status === 'upcoming')
                                    <span class="px-2 py-0.5 text-xs font-medium bg-blue-50 text-accent border border-blue-200 rounded">Mendatang</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium bg-stone-100 text-muted border border-rule rounded">Terlaksana</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                                <a href="{{ route('admin.agendas.edit', $agenda) }}" class="text-accent hover:underline font-medium">Sunting</a>
                                <form action="{{ route('admin.agendas.destroy', $agenda) }}" method="POST" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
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
            {{ $agendas->links() }}
        </div>
    @endif
</div>
@endsection
