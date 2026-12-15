<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Seat bookings and call-back requests from the Class page and the header popup. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('booking'); // booking | callback
            $table->foreignId('class_batch_id')->nullable()->constrained('class_batches')->nullOnDelete();
            $table->string('format', 20)->nullable();
            $table->string('name', 120);
            $table->string('phone', 40);
            $table->string('email', 180)->nullable();
            $table->unsignedSmallInteger('seats')->nullable();
            $table->string('city', 120)->nullable();
            $table->string('preferred_time', 40)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new'); // new | contacted | confirmed | cancelled
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_bookings');
    }
};
