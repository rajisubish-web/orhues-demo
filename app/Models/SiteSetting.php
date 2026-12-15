<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings';

    protected $fillable = [
        'group',
        'key',
        'label',
        'value',
        'type',
        'sort_order',
    ];

    public static function all_cached()
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')
        );
    }

    public static function get(string $key, $default = null)
    {
        $value = static::all_cached()->get($key);

        // A cleared field means "use the built-in wording", which is the same
        // `?:` convention every template follows and what the admin's
        // "leave blank to use…" placeholders promise. Without this, emptying a
        // setting rendered a blank label rather than restoring the default,
        // because the row still exists and holds an empty string.
        //
        // '0' is deliberately not blank: toggles store '1' and '0'.
        return ($value === null || $value === '') ? $default : $value;
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Setting keys contain dots, which Filament reads as nesting when it builds a
     * form field's state path. Escape them before naming a field after a key.
     */
    public static function escapeKey(string $key): string
    {
        return str_replace('.', '__', $key);
    }
}
