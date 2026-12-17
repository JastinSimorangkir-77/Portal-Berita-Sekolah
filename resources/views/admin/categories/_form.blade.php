@php
    $editing = isset($category);
@endphp

<div class="space-y-4">
    <div>
        <label for="name" class="block text-xs font-semibold text-ink mb-1">Nama Kategori</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $editing ? $category->name : '') }}"
            required
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >
        @error('name')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="block text-xs font-semibold text-ink mb-1">Slug URL (opsional)</label>
        <input
            id="slug"
            type="text"
            name="slug"
            value="{{ old('slug', $editing ? $category->slug : '') }}"
            placeholder="otomatis-dari-nama"
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >
        @error('slug')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold text-ink mb-1">Deskripsi Rubrik</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >{{ old('description', $editing ? $category->description : '') }}</textarea>
        @error('description')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-4 border-t border-rule flex items-center justify-end gap-3">
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm border border-rule rounded text-muted hover:text-ink">
            Batal
        </a>
        <button type="submit" class="px-5 py-2 text-sm font-semibold bg-accent text-white rounded hover:bg-accent-hover cursor-pointer">
            {{ $editing ? 'Simpan Perubahan' : 'Tambah Kategori' }}
        </button>
    </div>
</div>
