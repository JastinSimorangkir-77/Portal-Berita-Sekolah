<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $articleId = $this->route('article')?->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('articles', 'slug')->ignore($articleId)],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 200 karakter.',
            'slug.unique' => 'Slug URL sudah digunakan oleh berita lain.',
            'category_id.required' => 'Kategori rubrik wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'body.required' => 'Isi berita tidak boleh kosong.',
            'cover_image.image' => 'Berkas sampul harus berupa gambar.',
            'cover_image.mimes' => 'Format gambar yang didukung hanya JPG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'status.in' => 'Status berita harus berupa draf atau terbit.',
        ];
    }
}
