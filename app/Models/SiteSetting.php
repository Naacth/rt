<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::getAllCached();

        return $all[$key] ?? $default;
    }

    public static function getAllCached(): array
    {
        return Cache::remember('site_settings_all', 300, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        Cache::forget('site_settings_all');

        return $setting;
    }
}

