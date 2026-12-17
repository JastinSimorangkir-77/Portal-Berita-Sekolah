<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    protected static function booted(): void
    {
        static::created(function (Category $category): void {
            ActivityLog::recordIfAuthenticated('created', "Menambahkan kategori: {$category->name}", $category);
        });

        static::updated(function (Category $category): void {
            ActivityLog::recordIfAuthenticated('updated', "Memperbarui kategori: {$category->name}", $category);
        });

        static::deleted(function (Category $category): void {
            ActivityLog::recordIfAuthenticated('deleted', "Menghapus kategori: {$category->name}", $category);
        });
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
