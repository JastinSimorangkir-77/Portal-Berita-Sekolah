<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
        'description',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Gallery $gallery): void {
            ActivityLog::recordIfAuthenticated('created', 'Menambahkan foto galeri: '.Str::limit($gallery->description, 60), $gallery);
        });

        static::updated(function (Gallery $gallery): void {
            ActivityLog::recordIfAuthenticated('updated', 'Memperbarui foto galeri: '.Str::limit($gallery->description, 60), $gallery);
        });

        static::deleted(function (Gallery $gallery): void {
            ActivityLog::recordIfAuthenticated('deleted', 'Menghapus foto galeri: '.Str::limit($gallery->description, 60), $gallery);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
