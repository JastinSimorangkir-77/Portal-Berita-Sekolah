<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdating = $this->route('galeri') !== null;

        return [
            'image' => [$isUpdating ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'max:500'],
            'published_at' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Foto wajib diunggah.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format foto hanya mendukung JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'description.required' => 'Deskripsi foto wajib diisi.',
            'description.max' => 'Deskripsi foto maksimal 500 karakter.',
            'published_at.required' => 'Tanggal terbit wajib diisi.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
