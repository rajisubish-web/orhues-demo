<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Two pieces of stale content, both admin-editable, both wrong on every page.
 *
 * 1. home.harvest_badge drove a star pill pinned to the bottom-right corner of
 *    the hero image. The pill is gone from home.blade.php, so the setting would
 *    otherwise linger in Settings -> Home doing nothing.
 *
 * 2. Every "Our Offerings" footer link shipped with url = '#'. They render in
 *    the footer of all 13 public pages, so five dead links appeared site-wide.
 *    Each now resolves through route_name, which getResolvedUrlAttribute()
 *    prefers over url. These are defaults — override any of them in
 *    Admin -> Footer Links.
 */
return new class extends Migration
{
    /** Offering label => route name it should point at. */
    private const OFFERING_ROUTES = [
        'Premium Saffron Threads'    => 'shop',
        'Saffron Powder'             => 'shop',
        'Gift Collections'           => 'shop',
        'Indoor Farming Masterclass' => 'masterclass',
        'Consultation Services'      => 'contact',
    ];

    public function up(): void
    {
        DB::table('site_settings')->where('key', 'home.harvest_badge')->delete();
        SiteSetting::flushCache();

        foreach (self::OFFERING_ROUTES as $label => $routeName) {
            DB::table('footer_links')
                ->where('group', 'offerings')
                ->where('label', $label)
                ->whereIn('url', ['#', ''])
                ->whereNull('route_name')
                ->update(['url' => null, 'route_name' => $routeName]);
        }

        Cache::forget('layout.footer_offerings');
    }

    public function down(): void
    {
        foreach (self::OFFERING_ROUTES as $label => $routeName) {
            DB::table('footer_links')
                ->where('group', 'offerings')
                ->where('label', $label)
                ->where('route_name', $routeName)
                ->update(['url' => '#', 'route_name' => null]);
        }

        Cache::forget('layout.footer_offerings');
    }
};
