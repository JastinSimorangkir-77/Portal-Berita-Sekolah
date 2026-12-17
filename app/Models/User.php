<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'username',
    'name',
    'email',
    'password',
    'role',
    'bio',
    'is_featured_editor',
    'avatar',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            ActivityLog::recordIfAuthenticated('created', "Menambahkan akun redaksi: {$user->name}", $user);
        });

        static::updated(function (User $user): void {
            if ($user->wasChanged(['username', 'name', 'email', 'role', 'bio', 'is_featured_editor', 'avatar', 'password'])) {
                ActivityLog::recordIfAuthenticated('updated', "Memperbarui profil redaksi: {$user->name}", $user);
            }
        });

        static::deleted(function (User $user): void {
            ActivityLog::recordIfAuthenticated('deleted', "Menghapus akun redaksi: {$user->name}", $user);
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_featured_editor' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEditor(): bool
    {
        return $this->role === 'editor';
    }

    public function scopeFeaturedEditors(Builder $query): Builder
    {
        return $query->where('is_featured_editor', true);
    }
}
