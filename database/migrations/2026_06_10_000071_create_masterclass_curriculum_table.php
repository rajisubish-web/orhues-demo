<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('masterclass_curriculum', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('module_number')->default(0);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('duration_label')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masterclass_curriculum');
    }
};
