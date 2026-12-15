<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('feature_cards', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('section');
            $table->longText('body')->nullable()->after('description');
            $table->string('image_url')->nullable()->after('body');

            $table->unique(['section', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::table('feature_cards', function (Blueprint $table) {
            $table->dropUnique(['section', 'slug']);
            $table->dropColumn(['slug', 'body', 'image_url']);
        });
    }
};
