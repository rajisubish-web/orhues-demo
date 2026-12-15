<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The home page's journal band is now labelled "Blog", matching the menu.
 * Only the seeded label is replaced, so a label the client already changed
 * is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->swap('FROM THE JOURNAL', 'Blog');
    }

    public function down(): void
    {
        $this->swap('Blog', 'FROM THE JOURNAL');
    }

    private function swap(string $from, string $to): void
    {
        DB::table('page_sections')
            ->where('page_slug', 'home')
            ->where('section_key', 'journal')
            ->where('eyebrow', $from)
            ->update(['eyebrow' => $to, 'updated_at' => now()]);

        PageCache::flush();
    }
};
