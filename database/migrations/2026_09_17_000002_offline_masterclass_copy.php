<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The masterclass is taught in person, but the home page band still described
 * it as an online course ("five hours of HD video"). Rewrite its paragraph for
 * the offline programme; it stays editable under Home → Masterclass heading.
 */
return new class extends Migration
{
    private const OLD = 'Twelve modules, five hours of HD video, and certification on completion.';

    private const NEW = 'A hands-on, in-person programme at our indoor saffron facility in Thrissur, Kerala — '
        .'from corm selection to an ISO Grade 1 cure, taught by the team behind orhues.';

    public function up(): void
    {
        $scope = ['page_slug' => 'home', 'section_key' => 'masterclass'];

        if (DB::table('page_sections')->where($scope)->exists()) {
            DB::table('page_sections')->where($scope)->update(['subheading' => self::NEW, 'updated_at' => now()]);
        } else {
            DB::table('page_sections')->insert($scope + [
                'eyebrow' => 'MASTERCLASS',
                'heading' => 'Master the Art of Indoor Saffron Farming',
                'subheading' => self::NEW,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        PageCache::flush();
    }

    public function down(): void
    {
        DB::table('page_sections')
            ->where(['page_slug' => 'home', 'section_key' => 'masterclass', 'subheading' => self::NEW])
            ->update(['subheading' => self::OLD, 'updated_at' => now()]);

        PageCache::flush();
    }
};
