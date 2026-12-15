<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The ways the class is taught (1-day offline, 3-day online) and their prices. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_formats', function (Blueprint $table) {
            $table->id();
            $table->string('key', 20)->unique();
            $table->string('title');
            $table->string('duration_label')->nullable();
            $table->string('time_label')->nullable();
            $table->string('summary')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('price_note')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_formats');
    }
};
