<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * The redesigned Shop hero sits its title on the photo, and the client chose
 * the indoor cultivation aisle for it instead of the product close-up. Same
 * approach as the home hero migration: copy the committed asset onto the
 * public disk (storage is gitignored) and repoint the row at it.
 */
return new class extends Migration
{
    private const SOURCE = 'public/assets/images/kerala-indoor-saffron.webp';

    private const DEST = 'heroes/kerala-indoor-saffron.webp';

    public function up(): void
    {
        $source = base_path(self::SOURCE);

        if (! file_exists($source)) {
            return;
        }

        Storage::disk('public')->makeDirectory('heroes');
        Storage::disk('public')->put(self::DEST, file_get_contents($source));

        DB::table('hero_sections')
            ->where('page_slug', 'shop')
            ->update([
                'background_image_path' => self::DEST,
                'background_image_alt' => 'Indoor saffron cultivation in Kerala',
                'updated_at' => now(),
            ]);

        PageCache::flush();
    }

    public function down(): void
    {
        // The previous image may have been an admin upload; nothing to restore.
    }
};
