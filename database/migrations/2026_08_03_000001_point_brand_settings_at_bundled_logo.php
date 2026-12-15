<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The brand asset was an opaque-white JPEG of the full lockup, doing duty at
 * once as the header logo, the site favicon and the admin favicon. Both the
 * logo and the favicon now resolve through brand_logo() / brand_favicon(),
 * which fall back to assets that ship with the code:
 *
 *   public/assets/images/orhues-logo.webp   transparent lockup
 *   public/favicon.png                      square emblem, legible at 16px
 *
 * So the uploads are cleared here — that leaves the Site Settings fields empty
 * and overridable rather than pinned to the old JPEGs. brand.logo_url_fallback
 * is dropped outright: it pointed at an expired Google CDN URL and nothing
 * reads it any more.
 *
 * brand.name was stored as NULL, which SiteSetting::get() returns in place of
 * the caller's default (the key exists, so Collection::get never falls back) —
 * that left the footer brand heading and every logo alt text blank.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')
            ->whereIn('key', ['brand.logo_path', 'brand.favicon_path'])
            ->update(['value' => null]);

        DB::table('site_settings')->where('key', 'brand.name')
            ->whereNull('value')
            ->update(['value' => 'Orhues']);

        DB::table('site_settings')->where('key', 'brand.logo_url_fallback')->delete();

        SiteSetting::flushCache();
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'brand.logo_path')
            ->update(['value' => 'settings/01KZ42AQX3RWQ9SRDXSDP0631Q.jpg']);

        DB::table('site_settings')->where('key', 'brand.favicon_path')
            ->update(['value' => 'settings/01KZ42AQY87MQRHXJ85C2S3K4T.jpg']);

        SiteSetting::flushCache();
    }
};
