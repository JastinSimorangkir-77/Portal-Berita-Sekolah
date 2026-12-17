<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['required', 'date'],
            'event_time' => ['nullable', 'string', 'max:60'],
            'location' => ['required', 'string', 'max:150'],
            'status' => ['required', Rule::in(['upcoming', 'completed'])],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date' => 'Format tanggal kegiatan tidak valid.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'status.in' => 'Status agenda tidak valid.',
        ];
    }
}
