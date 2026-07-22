<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'array'];

    /**
     * Fetch a setting value by key, cached for performance.
     * For translatable keys (e.g. seo_title), pass $locale.
     */
    public static function get(string $key, mixed $default = null, ?string $locale = null): mixed
    {
        $settings = Cache::rememberForever('settings', fn () => static::pluck('value', 'key'));

        $value = $settings[$key] ?? null;

        if ($value === null) {
            return $default;
        }

        if ($locale && is_array($value)) {
            return $value[$locale] ?? $value[app()->getLocale()] ?? $default;
        }

        return $value;
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings'));
        static::deleted(fn () => Cache::forget('settings'));
    }
}
