@php
    $editing = isset($editor);
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="username" class="block text-xs font-semibold text-ink mb-1">Username</label>
            <input
                id="username"
                type="text"
                name="username"
                value="{{ old('username', $editing ? $editor->username : '') }}"
                required
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('username')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="name" class="block text-xs font-semibold text-ink mb-1">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $editing ? $editor->name : '') }}"
                required
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('name')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="email" class="block text-xs font-semibold text-ink mb-1">Email (opsional)</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $editing ? $editor->email : '') }}"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('email')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role" class="block text-xs font-semibold text-ink mb-1">Peran</label>
            <select
                id="role"
                name="role"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
                <option value="editor" @selected(old('role', $editing ? $editor->role : 'editor') === 'editor')>Editor</option>
                <option value="admin" @selected(old('role', $editing ? $editor->role : '') === 'admin')>Administrator</option>
            </select>
            @error('role')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="password" class="block text-xs font-semibold text-ink mb-1">
            Kata Sandi {{ $editing ? '(kosongkan jika tidak diubah)' : '' }}
        </label>
        <input
            id="password"
            type="password"
            name="password"
            {{ $editing ? '' : 'required' }}
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >
        @error('password')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="bio" class="block text-xs font-semibold text-ink mb-1">Bio Singkat</label>
        <textarea
            id="bio"
            name="bio"
            rows="3"
            class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
        >{{ old('bio', $editing ? $editor->bio : '') }}</textarea>
        @error('bio')
            <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
        <input
            type="checkbox"
            name="is_featured_editor"
            value="1"
            @checked(old('is_featured_editor', $editing ? $editor->is_featured_editor : false))
            class="rounded border-rule text-accent"
        >
        <span>Tampilkan di daftar Editor Terpilih pada halaman utama</span>
    </label>

    <div class="pt-4 border-t border-rule flex items-center justify-end gap-3">
        <a href="{{ route('admin.editors.index') }}" class="px-4 py-2 text-sm border border-rule rounded text-muted hover:text-ink">
            Batal
        </a>
        <button type="submit" class="px-5 py-2 text-sm font-semibold bg-accent text-white rounded hover:bg-accent-hover cursor-pointer">
            {{ $editing ? 'Simpan Perubahan' : 'Tambah Akun' }}
        </button>
    </div>
</div>
