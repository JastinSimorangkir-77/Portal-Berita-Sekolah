@php
    $editing = isset($article);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block text-xs font-semibold text-ink mb-1">Judul Berita</label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $editing ? $article->title : '') }}"
            required
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >
        @error('title')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="category_id" class="block text-xs font-semibold text-ink mb-1">Kategori Rubrik</label>
            <select
                id="category_id"
                name="category_id"
                required
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
                <option value="">Pilih kategori...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $editing ? $article->category_id : '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="slug" class="block text-xs font-semibold text-ink mb-1">Slug URL (opsional)</label>
            <input
                id="slug"
                type="text"
                name="slug"
                value="{{ old('slug', $editing ? $article->slug : '') }}"
                placeholder="otomatis-dari-judul-jika-kosong"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('slug')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="excerpt" class="block text-xs font-semibold text-ink mb-1">Ringkasan (Excerpt)</label>
        <textarea
            id="excerpt"
            name="excerpt"
            rows="2"
            required
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >{{ old('excerpt', $editing ? $article->excerpt : '') }}</textarea>
        @error('excerpt')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="body" class="block text-xs font-semibold text-ink mb-1">Isi Berita</label>
        <textarea
            id="body"
            name="body"
            rows="10"
            required
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent leading-relaxed"
        >{{ old('body', $editing ? $article->body : '') }}</textarea>
        @error('body')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
        <div>
            <label for="cover_image" class="block text-xs font-semibold text-ink mb-1">Gambar Sampul (JPG/PNG/WEBP, maks 2MB)</label>
            <input
                id="cover_image"
                type="file"
                name="cover_image"
                accept="image/jpeg,image/png,image/webp"
                class="w-full text-xs text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-rule file:bg-paper file:text-ink"
            >
            @error('cover_image')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror

            @if ($editing && $article->coverUrl())
                <div class="mt-3">
                    <p class="text-xs text-muted mb-1">Sampul saat ini:</p>
                    <img src="{{ $article->coverUrl() }}" alt="{{ $article->title }}" class="h-28 w-auto border border-rule object-cover">
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div>
                <label for="status" class="block text-xs font-semibold text-ink mb-1">Status Publikasi</label>
                <select
                    id="status"
                    name="status"
                    class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
                >
                    <option value="draft" @selected(old('status', $editing ? $article->status : 'draft') === 'draft')>Draf</option>
                    <option value="published" @selected(old('status', $editing ? $article->status : '') === 'published')>Terbit</option>
                </select>
                @error('status')
                    <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if (auth()->user()->isAdmin())
                <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked(old('is_featured', $editing ? $article->is_featured : false))
                        class="rounded border-rule text-accent"
                    >
                    <span>Tandai sebagai Berita Pilihan Redaksi</span>
                </label>
            @endif
        </div>
    </div>

    <div class="pt-4 border-t border-rule flex items-center justify-end gap-3">
        <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 text-sm border border-rule rounded text-muted hover:text-ink">
            Batal
        </a>
        <button type="submit" class="px-5 py-2 text-sm font-semibold bg-accent text-white rounded hover:bg-accent-hover cursor-pointer">
            {{ $editing ? 'Simpan Perubahan' : 'Simpan Berita' }}
        </button>
    </div>
</div>
