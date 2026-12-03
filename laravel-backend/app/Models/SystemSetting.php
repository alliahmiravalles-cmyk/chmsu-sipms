<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allAsMap();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value, 'group' => $group]
        );

        Cache::forget('sipms_system_settings');
    }

    public static function allAsMap(): array
    {
        return Cache::remember('sipms_system_settings', 300, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }
}
