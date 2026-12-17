<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'event_time',
        'location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Agenda $agenda): void {
            ActivityLog::recordIfAuthenticated('created', "Menambahkan agenda: {$agenda->title}", $agenda);
        });

        static::updated(function (Agenda $agenda): void {
            ActivityLog::recordIfAuthenticated('updated', "Memperbarui agenda: {$agenda->title}", $agenda);
        });

        static::deleted(function (Agenda $agenda): void {
            ActivityLog::recordIfAuthenticated('deleted', "Menghapus agenda: {$agenda->title}", $agenda);
        });
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'upcoming')->orderBy('event_date');
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed')->orderByDesc('event_date');
    }
}
