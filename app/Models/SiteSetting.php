<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
    protected function casts(): array { return ['value' => 'array']; }

    /** Todas as definições do site, em cache. */
    public static function settings(): array
    {
        return Cache::rememberForever('site_settings', fn () => static::query()->pluck('value', 'key')->map(fn ($v) => is_array($v) ? $v : json_decode($v, true))->all());
    }

    public static function pick(string $key, ?string $field = null, $default = null)
    {
        $v = static::settings()[$key] ?? [];
        return $field === null ? $v : ($v[$field] ?? $default);
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
    }
}
