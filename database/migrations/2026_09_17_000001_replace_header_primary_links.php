<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The redesigned header carries the full primary nav — Home, Shop, Our Story,
 * Masterclass, Gallery, Blog, Contact — instead of the old four links. The
 * rows stay in footer_links so the labels and order remain editable in admin.
 */
return new class extends Migration
{
    private const LINKS = [
        ['label' => 'Home',        'route_name' => 'home'],
        ['label' => 'Shop',        'route_name' => 'shop'],
        ['label' => 'Our Story',   'route_name' => 'heritage'],
        ['label' => 'Masterclass', 'route_name' => 'masterclass'],
        ['label' => 'Gallery',     'route_name' => 'gallery'],
        ['label' => 'Blog',        'route_name' => 'blog'],
        ['label' => 'Contact',     'route_name' => 'contact'],
    ];

    public function up(): void
    {
        DB::transaction(function () {
            DB::table('footer_links')->where('group', 'header_primary')->delete();

            $now = now();

            DB::table('footer_links')->insert(array_map(fn (array $link, int $i) => $link + [
                'group' => 'header_primary',
                'url' => null,
                'icon' => null,
                'sort_order' => $i,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ], self::LINKS, array_keys(self::LINKS)));
        });

        Cache::forget('layout.header_links');
    }

    public function down(): void
    {
        DB::transaction(function () {
            DB::table('footer_links')->where('group', 'header_primary')->delete();

            $now = now();

            foreach ([['Heritage', 'heritage'], ['Shop', 'shop'], ['Benefits', 'benefits'], ['Contact', 'contact']] as $i => [$label, $route]) {
                DB::table('footer_links')->insert([
                    'group' => 'header_primary',
                    'label' => $label,
                    'url' => null,
                    'route_name' => $route,
                    'icon' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        Cache::forget('layout.header_links');
    }
};
