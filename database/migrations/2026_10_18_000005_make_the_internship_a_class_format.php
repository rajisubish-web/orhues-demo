<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Make the Training page's Internship tile editable.
 *
 * The tile — Internship, Rolling Intake, 30 Days, ₹25,000, "On-site at our
 * facility", Enquire — was written into masterclass.blade.php, so changing the
 * price meant changing the code.
 *
 * It is really a third training format that happens to have no fixed batch, and
 * class_formats already carries title, duration_label, time_label, summary, price
 * and price_note. Four columns finish the fit: an icon, its own button label, an
 * on/off switch, and is_dated — false for an offer that takes enquiries all year
 * instead of filling a dated batch.
 *
 * Seeded with today's wording and price, so the page reads exactly as it does now.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_formats', function (Blueprint $table) {
            if (! Schema::hasColumn('class_formats', 'icon')) {
                $table->string('icon')->nullable()->after('title');
            }

            if (! Schema::hasColumn('class_formats', 'cta_label')) {
                $table->string('cta_label', 40)->nullable()->after('price_note');
            }

            if (! Schema::hasColumn('class_formats', 'is_dated')) {
                // True for the formats that run as dated batches, which is how
                // every existing row behaves.
                $table->boolean('is_dated')->default(true)->after('cta_label');
            }

            if (! Schema::hasColumn('class_formats', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_dated');
            }
        });

        // Insert-if-absent, so re-running never resurrects a row the client
        // deleted or overwrites a price they have since changed.
        if (DB::table('class_formats')->where('key', 'internship')->exists()) {
            PageCache::flush();

            return;
        }

        $now = now();

        DB::table('class_formats')->insert([
            'key' => 'internship',
            'title' => 'Internship',
            'icon' => 'school',
            'duration_label' => '30 Days',
            'time_label' => 'Rolling Intake',
            'summary' => '30 days, hands-on',
            'price' => 25000,
            'price_note' => 'On-site at our facility',
            'cta_label' => 'Enquire',
            'is_dated' => false,
            'is_active' => true,
            // After the online and offline formats.
            'sort_order' => 30,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        PageCache::flush();
    }

    public function down(): void
    {
        DB::table('class_formats')->where('key', 'internship')->delete();

        Schema::table('class_formats', function (Blueprint $table) {
            foreach (['icon', 'cta_label', 'is_dated', 'is_active'] as $column) {
                if (Schema::hasColumn('class_formats', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        PageCache::flush();
    }
};
