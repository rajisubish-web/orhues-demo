<?php

namespace App\Filament\Pages\Concerns;

use App\Models\SiteSetting;
use Illuminate\Support\Str;

/**
 * Reading and writing site_settings rows from a Filament form.
 *
 * Setting keys contain dots ("brand.name"), and Filament builds a form field's
 * state path by joining with dots — so a field named after the raw key would be
 * read and written at data.brand.name, a *nested* path that the flat key it was
 * filled from can never reach. Every key is therefore escaped on the way into
 * the form and unescaped on the way out.
 */
trait WritesSiteSettings
{
    /**
     * Current values for the given keys, ready to fill a form with.
     *
     * @param  array<string, string>  $keys  setting key => field type
     * @return array<string, mixed> keyed by the escaped setting key
     */
    protected function loadSettings(array $keys): array
    {
        $stored = SiteSetting::query()
            ->whereIn('key', array_keys($keys))
            ->pluck('value', 'key');

        $values = [];

        foreach (array_keys($keys) as $key) {
            $values[SiteSetting::escapeKey($key)] = $stored[$key] ?? null;
        }

        return $values;
    }

    /**
     * Write the given settings, creating any key that has no row yet (several are
     * read by the templates but were never seeded, which is why they used to be
     * impossible to change).
     *
     * Only the value is updated on an existing row: group/label/type belong to the
     * global Site Settings screen and must survive an edit made from a page editor.
     *
     * @param  array<string, string>  $keys  setting key => field type
     * @param  array<string, mixed>  $values  keyed by the escaped setting key
     */
    protected function saveSettings(array $keys, array $values): void
    {
        foreach ($keys as $key => $type) {
            $value = $values[SiteSetting::escapeKey($key)] ?? null;

            if (is_bool($value)) {
                $value = $value ? '1' : '0';
            } elseif (is_array($value)) {
                // A non-multiple FileUpload can hand back a single-entry array.
                $value = $value[array_key_first($value)] ?? null;
            }

            $setting = SiteSetting::firstOrNew(['key' => $key]);

            if (! $setting->exists) {
                $setting->group = Str::before($key, '.');
                $setting->label = Str::headline(Str::afterLast($key, '.'));
                $setting->type = $type;
                $setting->sort_order = 0;
            }

            $setting->value = $value;
            $setting->save();
        }

        SiteSetting::flushCache();
    }
}
