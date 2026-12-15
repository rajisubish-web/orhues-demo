<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * The home hero drifted between environments: local showed the purple crocus
 * bloom, production a close-up of red saffron threads uploaded through the
 * admin. Neither the hero_sections row nor storage/app/public travels through
 * git, so no deploy could ever reconcile the two.
 *
 * The bloom now ships as a committed asset, and this copies it into the public
 * disk and repoints the home hero at it — the same trick as the seeders'
 * CopiesSeedImage trait, which is how every other seeded image reaches a
 * server whose storage directory is gitignored.
 *
 * This deliberately overwrites whatever production is showing. That is the
 * point: the bloom is the intended hero, and the thread close-up was never
 * meant to be there.
 */
return new class extends Migration
{
    private const SOURCE = 'public/assets/images/saffron-crocus-bloom.webp';

    private const DEST = 'heroes/saffron-crocus-bloom.webp';

    public function up(): void
    {
        $source = base_path(self::SOURCE);

        // A missing asset must not abort the migration and take the whole
        // deploy with it — the hero simply keeps whatever it has.
        if (! file_exists($source)) {
            return;
        }

        Storage::disk('public')->makeDirectory('heroes');
        Storage::disk('public')->put(self::DEST, file_get_contents($source));

        DB::table('hero_sections')
            ->where('page_slug', 'home')
            ->update([
                'background_image_path' => self::DEST,
                'background_image_alt' => 'Saffron crocus flowers in bloom under grow lights',
                'updated_at' => now(),
            ]);

        PageCache::flush();
    }

    public function down(): void
    {
        // The previous value was a per-environment upload with no shared
        // identity, so there is nothing meaningful to restore.
    }
};
