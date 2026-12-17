@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('page_title', 'Pengaturan Identitas & Media Sosial')

@section('content')
<div class="bg-white border border-rule p-6 max-w-3xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="site_name" class="block text-xs font-semibold text-ink mb-1">Nama Situs</label>
                <input
                    id="site_name"
                    type="text"
                    name="site_name"
                    value="{{ old('site_name', $settings['site_name'] ?? 'BM3 Press') }}"
                    required
                    class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
                >
                @error('site_name')
                    <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact_email" class="block text-xs font-semibold text-ink mb-1">Email Redaksi</label>
                <input
                    id="contact_email"
                    type="email"
                    name="contact_email"
                    value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                    class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
                >
                @error('contact_email')
                    <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="site_tagline" class="block text-xs font-semibold text-ink mb-1">Tagline Portal</label>
            <input
                id="site_tagline"
                type="text"
                name="site_tagline"
                value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                required
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('site_tagline')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="site_description" class="block text-xs font-semibold text-ink mb-1">Deskripsi Portal (SEO)</label>
            <textarea
                id="site_description"
                name="site_description"
                rows="3"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
            @error('site_description')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="contact_address" class="block text-xs font-semibold text-ink mb-1">Alamat Sekolah</label>
            <input
                id="contact_address"
                type="text"
                name="contact_address"
                value="{{ old('contact_address', $settings['contact_address'] ?? '') }}"
                class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
            >
            @error('contact_address')
                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 border-t border-rule">
            <h2 class="font-serif text-base font-bold mb-3">Tautan Media Sosial</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="social_twitter" class="block text-xs font-semibold text-ink mb-1">Twitter / X</label>
                    <input
                        id="social_twitter"
                        type="url"
                        name="social_twitter"
                        value="{{ old('social_twitter', $settings['social_twitter'] ?? '') }}"
                        placeholder="https://twitter.com/..."
                        class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
                    >
                    @error('social_twitter')
                        <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="social_facebook" class="block text-xs font-semibold text-ink mb-1">Facebook</label>
                    <input
                        id="social_facebook"
                        type="url"
                        name="social_facebook"
                        value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}"
                        placeholder="https://facebook.com/..."
                        class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
                    >
                    @error('social_facebook')
                        <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="social_instagram" class="block text-xs font-semibold text-ink mb-1">Instagram</label>
                    <input
                        id="social_instagram"
                        type="url"
                        name="social_instagram"
                        value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                        placeholder="https://instagram.com/..."
                        class="w-full px-3 py-2 text-sm bg-paper border border-rule rounded focus:outline-none focus:border-accent"
                    >
                    @error('social_instagram')
                        <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-rule flex justify-end">
            <button type="submit" class="px-5 py-2 text-sm font-semibold bg-accent text-white rounded hover:bg-accent-hover cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
