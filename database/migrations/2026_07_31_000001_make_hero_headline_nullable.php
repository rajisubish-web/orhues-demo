<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A hero band can be edited from a page editor that shows only some of its
 * columns, and clearing those columns must not fail against a NOT NULL headline
 * (MySQL runs in strict mode here). The templates already fall back to their own
 * wording when the headline is blank.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->string('headline')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->string('headline')->nullable(false)->change();
        });
    }
};
