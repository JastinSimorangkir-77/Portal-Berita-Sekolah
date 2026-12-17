<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget('site_settings');
        });
    }

    public static function allMap(): array
    {
        return Cache::rememberForever('site_settings', function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::allMap()[$key] ?? $default;
    }
}
