<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Training batches for the Class page; seats are kept up to date by the admin. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('batch_number');
            $table->string('format', 20)->default('offline'); // class_formats.key
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('time_label')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('total_seats')->default(0);
            $table->unsignedInteger('seats_booked')->default(0);
            $table->string('status', 20)->default('open'); // open | closed | completed
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_batches');
    }
};
