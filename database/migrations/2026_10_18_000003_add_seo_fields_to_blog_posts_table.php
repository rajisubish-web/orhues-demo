<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-post SEO.
 *
 * layouts/app.blade.php falls back to seo.default_title / seo.default_description
 * / seo.og_image_path for every page, so each article currently shares one site
 * meta description and one share image. These three columns let a post control
 * its own Google result and its own WhatsApp and LinkedIn preview.
 *
 * All nullable: a post that sets none of them keeps the existing behaviour.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('blog_posts', 'seo_title')) {
                $table->string('seo_title')->nullable()->after('excerpt');
            }

            if (! Schema::hasColumn('blog_posts', 'meta_description')) {
                $table->string('meta_description', 320)->nullable()->after('seo_title');
            }

            if (! Schema::hasColumn('blog_posts', 'og_image_path')) {
                $table->string('og_image_path')->nullable()->after('cover_image_path');
            }

            if (! Schema::hasColumn('blog_posts', 'cover_image_alt')) {
                $table->string('cover_image_alt')->nullable()->after('og_image_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            foreach (['seo_title', 'meta_description', 'og_image_path', 'cover_image_alt'] as $column) {
                if (Schema::hasColumn('blog_posts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
