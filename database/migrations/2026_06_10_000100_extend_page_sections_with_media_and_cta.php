<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('body');
            $table->string('video_url')->nullable()->after('image_path');
            $table->text('body2')->nullable()->after('video_url');
            $table->string('cta_label')->nullable()->after('body2');
            $table->string('cta_url')->nullable()->after('cta_label');
        });
    }

    public function down(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'video_url', 'body2', 'cta_label', 'cta_url']);
        });
    }
};
