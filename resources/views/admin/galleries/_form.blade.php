@php
    $editing = isset($galeri);
@endphp

<div class="space-y-5">
    <div>
        <label for="image" class="block text-xs font-semibold text-ink mb-1.5">
            Unggah Foto {{ $editing ? '(opsional jika tidak diganti)' : '' }}
        </label>
        <input
            id="image"
            type="file"
            name="image"
            accept="image/jpeg,image/png,image/webp"
            {{ $editing ? '' : 'required' }}
            class="w-full text-xs text-muted file:mr-3 file:py-2 file:px-3.5 file:rounded-sm file:border file:border-neutral-200 file:bg-paper file:text-ink file:font-medium"
        >
        <p class="text-[11px] text-muted mt-1">Format JPG, JPEG, PNG, atau WEBP maksimal 2 MB.</p>
        @error('image')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror

        @if ($editing)
            <div class="mt-3">
                <p class="text-[11px] text-muted mb-1.5">Foto saat ini:</p>
                <div class="w-56 aspect-[4/3] overflow-hidden border border-neutral-200 bg-paper">
                    <img src="{{ $galeri->imageUrl() }}" alt="{{ $galeri->description }}" class="w-full h-full object-cover">
                </div>
            </div>
        @endif
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold text-ink mb-1.5">Deskripsi Foto</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            required
            placeholder="Tuliskan keterangan singkat mengenai foto ini..."
            class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent leading-relaxed"
        >{{ old('description', $editing ? $galeri->description : '') }}</textarea>
        @error('description')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="max-w-xs">
        <label for="published_at" class="block text-xs font-semibold text-ink mb-1.5">Tanggal Terbit</label>
        <input
            id="published_at"
            type="date"
            name="published_at"
            value="{{ old('published_at', $editing ? $galeri->published_at->format('Y-m-d') : now()->format('Y-m-d')) }}"
            required
            class="w-full px-3 py-2 text-sm bg-paper border border-neutral-200 rounded-sm focus:outline-none focus:border-accent"
        >
        @error('published_at')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-4 border-t border-neutral-200 flex items-center justify-end gap-3">
        <a href="{{ route('admin.galeri.index') }}" class="px-4 py-2 text-sm border border-neutral-300 bg-white rounded-sm text-muted hover:text-ink">
            Batal
        </a>
        <button type="submit" class="px-5 py-2 text-sm font-semibold bg-accent text-white rounded-sm hover:bg-accent-hover cursor-pointer transition-colors">
            {{ $editing ? 'Simpan Perubahan' : 'Simpan Foto' }}
        </button>
    </div>
</div>
