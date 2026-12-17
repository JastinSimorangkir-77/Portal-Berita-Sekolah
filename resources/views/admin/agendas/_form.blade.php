@php
    $editing = isset($agenda);
@endphp

<div class="space-y-4">
    <div>
        <label for="title" class="block text-xs font-semibold text-ink mb-1">Nama Kegiatan</label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $editing ? $agenda->title : '') }}"
            required
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >
        @error('title')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="event_date" class="block text-xs font-semibold text-ink mb-1">Tanggal Kegiatan</label>
            <input
                id="event_date"
                type="date"
                name="event_date"
                value="{{ old('event_date', $editing ? $agenda->event_date->format('Y-m-d') : '') }}"
                required
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('event_date')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="event_time" class="block text-xs font-semibold text-ink mb-1">Waktu (opsional)</label>
            <input
                id="event_time"
                type="text"
                name="event_time"
                value="{{ old('event_time', $editing ? $agenda->event_time : '') }}"
                placeholder="Contoh: 08:00 - 12:00 WIB"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('event_time')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="location" class="block text-xs font-semibold text-ink mb-1">Lokasi</label>
            <input
                id="location"
                type="text"
                name="location"
                value="{{ old('location', $editing ? $agenda->location : '') }}"
                required
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('location')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold text-ink mb-1">Status</label>
            <select
                id="status"
                name="status"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
                <option value="upcoming" @selected(old('status', $editing ? $agenda->status : 'upcoming') === 'upcoming')>Mendatang</option>
                <option value="completed" @selected(old('status', $editing ? $agenda->status : '') === 'completed')>Terlaksana</option>
            </select>
            @error('status')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold text-ink mb-1">Keterangan (opsional)</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >{{ old('description', $editing ? $agenda->description : '') }}</textarea>
        @error('description')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-4 border-t border-rule flex items-center justify-end gap-3">
        <a href="{{ route('admin.agendas.index') }}" class="px-4 py-2 text-sm border border-rule rounded text-muted hover:text-ink">
            Batal
        </a>
        <button type="submit" class="px-5 py-2 text-sm font-semibold bg-accent text-white rounded hover:bg-accent-hover cursor-pointer">
            {{ $editing ? 'Simpan Perubahan' : 'Tambah Agenda' }}
        </button>
    </div>
</div>
