<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Press coverage for /press-releases. Each item points off-site (link_url) or
 * plays in the on-page lightbox (video_url); there is no detail page.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('press_releases', function (Blueprint $table) {
            $table->id();
            $table->string('publication');
            $table->string('logo_path')->nullable();
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->string('image_path')->nullable();
            $table->date('published_on')->nullable();
            $table->string('link_url', 500)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->string('link_label', 40)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('press_releases');
    }
};
