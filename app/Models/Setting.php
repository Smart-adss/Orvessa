<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('orvessa.settings', 60, function () {
            return static::query()->pluck('value', 'key')->all();
        });

        return $settings[$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['group' => $group, 'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value],
        );

        Cache::forget('orvessa.settings');
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('orvessa.settings'));
        static::deleted(fn () => Cache::forget('orvessa.settings'));
    }
}
