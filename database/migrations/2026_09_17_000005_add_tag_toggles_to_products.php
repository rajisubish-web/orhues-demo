<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The corner tag on product cards was a free-text "badge" field. The client
 * only ever needs two tags, so they become on/off switches instead: Best
 * Seller and Latest. Existing "best seller" badges carry over to the switch.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_best_seller')->default(false)->after('badge');
            $table->boolean('is_latest')->default(false)->after('is_best_seller');
        });

        DB::table('products')
            ->whereRaw("LOWER(TRIM(badge)) IN ('best seller', 'bestseller', 'best-seller')")
            ->update(['is_best_seller' => true]);

        DB::table('products')
            ->whereRaw("LOWER(TRIM(badge)) IN ('latest', 'new', 'new arrival')")
            ->update(['is_latest' => true]);

        PageCache::flush();
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_best_seller', 'is_latest']);
        });

        PageCache::flush();
    }
};
