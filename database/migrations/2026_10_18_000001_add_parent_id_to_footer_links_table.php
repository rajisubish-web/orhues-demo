<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Make the header's dropdown items editable.
 *
 * The two dropdowns — Services (Training, Infrastructure) and Media (Blog, Press
 * Release, Gallery) — were a PHP constant, FooterLink::CHILDREN. Only the top
 * level lived in footer_links, so the client could reorder and rename the parent
 * menus but not the items inside them.
 *
 * The children are inserted in the same migration that adds the column, because
 * the header starts reading the relation as soon as the code deploys: a schema
 * change without the backfill would empty both dropdowns.
 */
return new class extends Migration
{
    /** Parent route_name => [child route_name => label], in order. */
    private const CHILDREN = [
        'services' => ['training' => 'Training', 'infrastructure' => 'Infrastructure'],
        'media' => ['blog' => 'Blog', 'press' => 'Press Release', 'gallery' => 'Gallery'],
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('footer_links', 'parent_id')) {
            Schema::table('footer_links', function (Blueprint $table) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('footer_links')
                    ->nullOnDelete();
            });
        }

        $now = now();

        DB::transaction(function () use ($now) {
            foreach (self::CHILDREN as $parentRoute => $children) {
                $parent = DB::table('footer_links')
                    ->where('route_name', $parentRoute)
                    ->whereNull('parent_id')
                    ->first();

                if (! $parent) {
                    continue;
                }

                $position = 0;

                foreach ($children as $route => $label) {
                    $position++;

                    // Insert-if-absent, so re-running never duplicates an item or
                    // overwrites a label the client has since changed.
                    $exists = DB::table('footer_links')
                        ->where('parent_id', $parent->id)
                        ->where('route_name', $route)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    DB::table('footer_links')->insert([
                        'parent_id' => $parent->id,
                        'group' => $parent->group,
                        'label' => $label,
                        'url' => null,
                        'route_name' => $route,
                        'icon' => null,
                        'sort_order' => $position,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });

        $this->flushNavigation();
    }

    public function down(): void
    {
        DB::table('footer_links')->whereNotNull('parent_id')->delete();

        if (Schema::hasColumn('footer_links', 'parent_id')) {
            Schema::table('footer_links', function (Blueprint $table) {
                $table->dropForeign(['parent_id']);
                $table->dropColumn('parent_id');
            });
        }

        $this->flushNavigation();
    }

    /** The header and footer link lists are cached forever until something busts them. */
    private function flushNavigation(): void
    {
        PageCache::flush();

        foreach (PageCache::layoutKeys() as $key) {
            cache()->forget($key);
        }
    }
};
