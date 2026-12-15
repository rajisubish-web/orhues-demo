<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('feature_cards', function (Blueprint $table) {
            $table->string('eyebrow')->nullable()->after('title');
            $table->text('quote_text')->nullable()->after('body');
            $table->text('purity_note')->nullable()->after('quote_text');
            $table->json('ritual_steps')->nullable()->after('purity_note');
        });
    }

    public function down(): void
    {
        Schema::table('feature_cards', function (Blueprint $table) {
            $table->dropColumn(['eyebrow', 'quote_text', 'purity_note', 'ritual_steps']);
        });
    }
};
