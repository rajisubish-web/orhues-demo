<?php

use App\Models\GalleryFilter;
use Illuminate\Database\Migrations\Migration;

/**
 * Gallery items were tagged "cultivation" and "lab", but no filter button ever
 * carried those slugs — so those four photos could only be reached through
 * "All". Add the missing buttons rather than retag the photos, which keeps the
 * tagging the client already did.
 */
return new class extends Migration
{
    /** slug => [label, sort_order] */
    private const FILTERS = [
        'cultivation' => ['Cultivation', 5],
        'lab' => ['Lab', 6],
    ];

    public function up(): void
    {
        foreach (self::FILTERS as $slug => [$label, $sort]) {
            GalleryFilter::firstOrCreate(
                ['slug' => $slug],
                ['label' => $label, 'sort_order' => $sort, 'is_active' => true],
            );
        }
    }

    public function down(): void
    {
        GalleryFilter::whereIn('slug', array_keys(self::FILTERS))->delete();
    }
};
