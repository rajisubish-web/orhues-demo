<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The footer's four column headings, as settings.
 *
 * "Shop", "Our Services", "Discover" and "Legal" were fixed in
 * components/footer.blade.php. The templates now read these keys and fall back to
 * the same words, so nothing changes on the site — but the rows have to exist for
 * the keys to appear on the Site Settings screen, which lists what is in the
 * table rather than a hard-coded set.
 *
 * Seeded with today's wording, so the footer reads exactly as it does now.
 */
return new class extends Migration
{
    /** key => [label, current value] */
    private const SETTINGS = [
        'footer.shop_heading' => ['Shop column heading', 'Shop'],
        'footer.services_heading' => ['Services column heading', 'Our Services'],
        'footer.discover_heading' => ['Discover column heading', 'Discover'],
        'footer.legal_heading' => ['Legal column heading', 'Legal'],
    ];

    public function up(): void
    {
        $now = now();

        // Sorted after footer.contact_heading, which the seeder puts at the top
        // of the footer group.
        $sortOrder = 40;

        foreach (self::SETTINGS as $key => [$label, $value]) {
            $sortOrder++;

            // Insert-if-absent: never overwrite wording the client has changed.
            if (DB::table('site_settings')->where('key', $key)->exists()) {
                continue;
            }

            DB::table('site_settings')->insert([
                'group' => 'footer',
                'key' => $key,
                'label' => $label,
                'value' => $value,
                'type' => 'string',
                'sort_order' => $sortOrder,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        SiteSetting::flushCache();
    }

    public function down(): void
    {
        DB::table('site_settings')->whereIn('key', array_keys(self::SETTINGS))->delete();

        SiteSetting::flushCache();
    }
};
