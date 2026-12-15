<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Let a feature card take an uploaded image.
 *
 * feature_cards.image_url is a text column holding a root-relative URL, and the
 * live rows point at files bundled in the repo under /assets/images (see
 * 2026_09_14_000002_make_feature_card_image_urls_host_relative). A FileUpload
 * bound to that column renders those as a broken "existing file" and blanks them
 * on the first save, so the column cannot simply be reused — card images were
 * therefore not uploadable at all.
 *
 * This adds a proper storage path alongside it. FeatureCard::image_src prefers
 * the upload and falls back to the URL, so every existing row keeps working and
 * nothing has to be migrated off /assets.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('feature_cards', 'image_path')) {
            return;
        }

        Schema::table('feature_cards', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('image_url');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('feature_cards', 'image_path')) {
            return;
        }

        Schema::table('feature_cards', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};
