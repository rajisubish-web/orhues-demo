<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Talk with CEO" requests pick a day as well as a slot, and preferred_time only
 * held the slot (the call-back form has no date at all).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_bookings', function (Blueprint $table) {
            $table->date('preferred_date')->nullable()->after('preferred_time');
        });
    }

    public function down(): void
    {
        Schema::table('class_bookings', function (Blueprint $table) {
            $table->dropColumn('preferred_date');
        });
    }
};
