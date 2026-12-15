<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Products are sold in rupees. The seeded rows were priced in USD, so switch
 * the currency; the amounts themselves are set by the client in admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->where('currency', 'USD')->update(['currency' => 'INR', 'updated_at' => now()]);

        PageCache::flush();
    }

    public function down(): void
    {
        // Which rows were USD before is not recorded, and every product is
        // meant to be priced in rupees, so there is nothing to restore.
    }
};
