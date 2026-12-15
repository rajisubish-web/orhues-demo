<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('masterclass_course', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tagline')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 8)->default('USD');
            $table->unsignedInteger('modules_count')->default(0);
            $table->decimal('video_hours', 4, 1)->nullable();
            $table->unsignedInteger('assets_count')->default(0);
            $table->boolean('has_certification')->default(true);
            $table->string('preview_image_path')->nullable();
            $table->string('preview_video_url')->nullable();
            $table->string('guarantee_text')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masterclass_course');
    }
};
