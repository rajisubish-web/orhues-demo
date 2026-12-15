<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * FeatureCardSeeder used to call asset() while seeding the gallery documentary
 * cards, so whatever APP_URL the seeding machine had was written into
 * feature_cards.image_url as an absolute URL — and the views emit that column
 * verbatim as a src. The rows were seeded locally, so production served three
 * gallery episode images from http://localhost/..., which resolves to nothing
 * on a visitor's machine.
 *
 * The seeder now stores root-relative paths. This repoints the rows that are
 * already out there: any image_url pointing at our own /assets/ directory
 * loses its scheme and host and keeps the path, which is correct on every
 * domain. Rows pointing at genuinely external images are left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $rows = DB::table('feature_cards')
            ->whereNotNull('image_url')
            ->where('image_url', 'like', 'http%')
            ->get(['id', 'image_url']);

        foreach ($rows as $row) {
            $path = parse_url($row->image_url, PHP_URL_PATH);

            // Only ours — an absolute URL to someone else's CDN must survive.
            if (! is_string($path) || ! str_starts_with($path, '/assets/')) {
                continue;
            }

            DB::table('feature_cards')->where('id', $row->id)->update(['image_url' => $path]);
        }

        PageCache::flush();
    }

    public function down(): void
    {
        // Re-absolutising would only re-bake this machine's APP_URL, which is
        // the bug. Root-relative is correct in every environment, so there is
        // nothing worth restoring.
    }
};
