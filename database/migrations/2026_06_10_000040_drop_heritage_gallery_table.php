<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('heritage_gallery');
    }

    public function down(): void
    {
        // No-op; the previous create_heritage_gallery_table migration handles recreation.
    }
};
