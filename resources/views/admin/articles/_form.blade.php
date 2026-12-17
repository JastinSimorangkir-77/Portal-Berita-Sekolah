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
        <div
            x-data="{
                addingCategory: false,
                newCategoryName: '',
                saving: false,
                errorMsg: '',
                async saveCategory() {
                    if (!this.newCategoryName.trim()) {
                        this.errorMsg = 'Nama kategori wajib diisi.';
                        return;
                    }
                    this.saving = true;
                    this.errorMsg = '';
                    try {
                        const res = await fetch('{{ route('admin.categories.quick-store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ name: this.newCategoryName.trim() })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.errorMsg = data.message || 'Gagal menambahkan kategori.';
                            return;
                        }
                        const select = this.$refs.categorySelect;
                        const option = new Option(data.name, data.id, true, true);
                        select.add(option);
                        select.value = String(data.id);
                        this.newCategoryName = '';
                        this.addingCategory = false;
                    } catch (e) {
                        this.errorMsg = 'Terjadi kesalahan jaringan.';
                    } finally {
                        this.saving = false;
                    }
                }
            }"
        >
            <div class="flex items-center justify-between mb-1">
                <label for="category_id" class="block text-xs font-semibold text-ink">Kategori Rubrik</label>
                @if (auth()->user()->isAdmin())
                    <button
                        type="button"
                        @click="addingCategory = !addingCategory; errorMsg = ''"
                        class="text-[11px] font-semibold text-accent hover:underline cursor-pointer"
                    >
                        <span x-show="!addingCategory">+ Tambah Kategori Baru</span>
                        <span x-show="addingCategory" x-cloak>Tutup</span>
                    </button>
                @endif
            </div>
            <select
                id="category_id"
                name="category_id"
                x-ref="categorySelect"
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

            @if (auth()->user()->isAdmin())
                <div x-show="addingCategory" x-cloak class="mt-2 p-2.5 bg-paper border border-rule rounded space-y-2">
                    <div class="flex gap-2">
                        <input
                            type="text"
                            x-model="newCategoryName"
                            @keydown.enter.prevent="saveCategory()"
                            placeholder="Nama kategori baru..."
                            class="flex-1 px-2.5 py-1.5 text-xs bg-white border border-rule rounded focus:outline-none focus:border-accent"
                        >
                        <button
                            type="button"
                            @click="saveCategory()"
                            :disabled="saving"
                            class="px-3 py-1.5 text-xs font-semibold bg-accent text-white rounded hover:bg-accent-hover disabled:opacity-50 cursor-pointer"
                        >
                            <span x-show="!saving">Simpan</span>
                            <span x-show="saving" x-cloak>...</span>
                        </button>
                    </div>
                    <p x-show="errorMsg" x-text="errorMsg" class="text-xs text-red-700"></p>
                </div>
            @endif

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
