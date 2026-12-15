<?php

use App\Models\FooterLink;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The standalone FAQ page is gone (/faq now redirects to the home page's FAQ
 * band; the questions stay, shown on the home and Class pages). Drop its
 * footer link and the page-only header/intro rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Through the model so its saved/deleted hook clears the cached footer.
        FooterLink::query()->where('route_name', 'faq')->get()->each->delete();

        DB::table('hero_sections')->where('page_slug', 'faq')->delete();
        DB::table('page_sections')->where('page_slug', 'faq')->delete();

        PageCache::flush();
    }

    public function down(): void
    {
        // The page itself was removed from the code; nothing to restore here.
    }
};
