<?php

namespace Database\Seeders;

use App\Models\MasterclassCourse;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;

class MasterclassCourseSeeder extends Seeder
{
    use CopiesSeedImage;

    public function run(): void
    {
        MasterclassCourse::query()->delete();

        MasterclassCourse::create([
            'title' => 'Indoor Saffron Cultivation Training',
            'tagline' => '1-day offline or 3-day online training · from ₹8,000 + GST',
            'description' => 'A practical, step-by-step programme that takes you through the complete fundamentals of growing saffron indoors — the crop, the materials, cultivation practice, environmental control, IoT automation and the business basics — taught by the team that runs our own grow rooms in Thrissur.',
            'price' => 8000,
            'currency' => 'INR',
            'modules_count' => 7,
            'video_hours' => null,
            'assets_count' => 0,
            'has_certification' => true,
            'preview_image_path' => $this->copySeedImage('assets/images/growing-chamber.webp'),
            'preview_video_url' => null,
            'guarantee_text' => null,
            'cta_label' => 'Book Your Seat',
            'cta_url' => '#book',
        ]);
    }
}
