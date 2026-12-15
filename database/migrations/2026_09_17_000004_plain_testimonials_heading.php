<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Connoisseurs" read as jargon; the testimonials band now uses the plain
 * wording visitors expect. Only the seeded heading is replaced, so a heading
 * the client has already rewritten in admin is left alone.
 */
return new class extends Migration
{
    private const OLD = 'What Our Connoisseurs Say';

    private const NEW = 'What Our Customers Say';

    public function up(): void
    {
        $this->swap(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->swap(self::NEW, self::OLD);
    }

    private function swap(string $from, string $to): void
    {
        DB::table('page_sections')
            ->where(['page_slug' => 'home', 'section_key' => 'testimonials', 'heading' => $from])
            ->update(['heading' => $to, 'updated_at' => now()]);

        PageCache::flush();
    }
};
