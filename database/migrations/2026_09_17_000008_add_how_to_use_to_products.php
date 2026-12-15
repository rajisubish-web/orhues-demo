<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Product pages get a "How to use" block: one step per line, edited in admin.
 * The seeded products get starter steps so the block isn't empty on launch;
 * anything the client has already typed is left alone.
 */
return new class extends Migration
{
    public const STEPS = [
        'premium-harvest' => "Gently crush 4–5 threads between your fingers.\n"
            ."Steep them in 2 tablespoons of warm milk or water for 15–20 minutes.\n"
            ."Stir the golden liquid and threads into biryani, desserts, tea or milk towards the end of cooking.\n"
            .'Store the rest in an airtight container, away from light and moisture.',
        'saffron-infused-honey' => "Stir a spoonful into warm milk, tea or water.\n"
            ."Drizzle over yoghurt, toast, pancakes or desserts.\n"
            ."Enjoy a spoonful on its own as a daily treat.\n"
            .'Keep the lid closed and store at room temperature; no need to refrigerate.',
        'luxury-saffron-tea' => "Add one teaspoon of the blend to your cup.\n"
            ."Pour over water just off the boil (about 80–85°C).\n"
            ."Steep for 3–4 minutes, then strain.\n"
            .'Sweeten with honey if you like, and enjoy warm.',
    ];

    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('how_to_use')->nullable()->after('description');
        });

        foreach (self::STEPS as $slug => $steps) {
            DB::table('products')
                ->where('slug', $slug)
                ->whereNull('how_to_use')
                ->update(['how_to_use' => $steps]);
        }

        PageCache::flush();
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('how_to_use');
        });

        PageCache::flush();
    }
};
