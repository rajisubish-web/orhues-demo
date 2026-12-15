<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * "Hear From Our Students" is a row of short student videos (play on hover).
 * Until the real clips are filmed, seed five clearly-marked sample videos and
 * portraits (assets/class-students, copied to the public disk so the admin can
 * swap them like any upload). Replace or delete them under
 * Website Pages → Masterclass → Student videos.
 */
return new class extends Migration
{
    private const STUDENTS = [
        ['student-1', 'Anjali Menon', 'Kochi, Kerala'],
        ['student-2', 'Rahul Nair', 'Thrissur, Kerala'],
        ['student-3', 'Fathima Rasheed', 'Kozhikode, Kerala'],
        ['student-4', 'Arjun Pillai', 'Bengaluru, Karnataka'],
        ['student-5', 'Sneha Varghese', 'Dubai, UAE'],
    ];

    public function up(): void
    {
        // The earlier placeholder quotes/photos slot is replaced by videos.
        if (DB::table('gallery_items')->where('page_section', 'class_students')->exists()) {
            return;
        }

        $disk = Storage::disk('public');
        $disk->makeDirectory('class-students');
        $now = now();

        foreach (self::STUDENTS as $i => [$file, $name, $place]) {
            $paths = [];
            foreach (['webp', 'webm'] as $ext) {
                $source = base_path("assets/class-students/{$file}.{$ext}");
                $dest = "class-students/{$file}.{$ext}";
                if (file_exists($source) && ! $disk->exists($dest)) {
                    $disk->put($dest, file_get_contents($source));
                }
                $paths[$ext] = $disk->exists($dest) ? $dest : null;
            }

            DB::table('gallery_items')->insert([
                'page_section' => 'class_students',
                'media_type' => 'video',
                'title' => $name,
                'category' => $place,
                'thumbnail_path' => $paths['webp'],
                'image_path' => $paths['webp'],
                'video_url' => $paths['webm'],
                'alt_text' => "Sample video placeholder for {$name}",
                'caption' => null,
                'sort_order' => $i + 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        PageCache::flush();
    }

    public function down(): void
    {
        DB::table('gallery_items')->where('page_section', 'class_students')
            ->where('video_url', 'like', 'class-students/student-%')->delete();

        PageCache::flush();
    }
};
