<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The header now groups Class + Infrastructure under "Our Services" and
 * Blog + Articles + Gallery under "Media". Only the top level is stored here;
 * the dropdown children are declared in FooterLink::CHILDREN.
 */
return new class extends Migration
{
    private const LINKS = [
        ['label' => 'Home',         'route_name' => 'home'],
        ['label' => 'Shop',         'route_name' => 'shop'],
        ['label' => 'Our Story',    'route_name' => 'heritage'],
        ['label' => 'Our Services', 'route_name' => 'services'],
        ['label' => 'Technology',   'route_name' => 'technology'],
        ['label' => 'Media',        'route_name' => 'media'],
        ['label' => 'Contact',      'route_name' => 'contact'],
    ];

    private const PREVIOUS = [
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
        $this->replaceWith(self::LINKS);
    }

    public function down(): void
    {
        $this->replaceWith(self::PREVIOUS);
    }

    private function replaceWith(array $links): void
    {
        DB::transaction(function () use ($links) {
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
            ], $links, array_keys($links)));
        });

        Cache::forget('layout.header_links');
    }
};
