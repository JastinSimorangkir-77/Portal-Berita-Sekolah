<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:200'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_address' => ['nullable', 'string', 'max:250'],
            'social_twitter' => ['nullable', 'url', 'max:250'],
            'social_facebook' => ['nullable', 'url', 'max:250'],
            'social_instagram' => ['nullable', 'url', 'max:250'],
        ];
    }

    public function messages(): array
    {
        return [
            'site_name.required' => 'Nama situs wajib diisi.',
            'site_tagline.required' => 'Tagline situs wajib diisi.',
            'contact_email.email' => 'Format email kontak tidak valid.',
            'social_twitter.url' => 'Tautan Twitter harus berupa URL yang valid.',
            'social_facebook.url' => 'Tautan Facebook harus berupa URL yang valid.',
            'social_instagram.url' => 'Tautan Instagram harus berupa URL yang valid.',
        ];
    }
}
