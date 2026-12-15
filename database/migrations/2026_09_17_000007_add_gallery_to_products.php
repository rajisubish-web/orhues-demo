<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Product pages show the main photo plus up to two more, like the reference
 * store. Until the client uploads real extra shots, existing products get two
 * stand-in photos from the committed assets so the gallery isn't empty.
 */
return new class extends Migration
{
    private const PLACEHOLDERS = [
        'public/assets/images/saffron-threads.webp' => 'seed/saffron-threads.webp',
        'public/assets/images/packaging.webp' => 'seed/packaging.webp',
    ];

    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('image_path');
        });

        $paths = [];
        foreach (self::PLACEHOLDERS as $source => $dest) {
            $source = base_path($source);
            if (! file_exists($source)) {
                continue;
            }
            Storage::disk('public')->makeDirectory('seed');
            if (! Storage::disk('public')->exists($dest)) {
                Storage::disk('public')->put($dest, file_get_contents($source));
            }
            $paths[] = $dest;
        }

        if ($paths) {
            DB::table('products')
                ->whereNull('gallery')
                ->update(['gallery' => json_encode($paths)]);
        }

        PageCache::flush();
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });

        PageCache::flush();
    }
};
