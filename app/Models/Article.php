<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_image',
        'status',
        'is_featured',
        'views_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'views_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Article $article): void {
            $statusLabel = $article->status === 'published' ? 'menerbitkan' : 'menyimpan draf';
            ActivityLog::recordIfAuthenticated('created', "Menambahkan berita ({$statusLabel}): {$article->title}", $article);
        });

        static::updated(function (Article $article): void {
            // Abaikan pembaruan yang hanya menaikkan views_count dari pengunjung publik
            $dirty = array_keys($article->getChanges());
            $meaningfulChanges = array_diff($dirty, ['views_count', 'updated_at']);

            if ($meaningfulChanges !== []) {
                ActivityLog::recordIfAuthenticated('updated', "Memperbarui berita: {$article->title}", $article);
            }
        });

        static::deleted(function (Article $article): void {
            ActivityLog::recordIfAuthenticated('deleted', "Menghapus berita: {$article->title}", $article);
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function dailyViews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ArticleDailyView::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'http')) {
            return $this->cover_image;
        }

        return Storage::disk('public')->url($this->cover_image);
    }
}
