<?php

namespace Database\Seeders;

use App\Models\MasterclassCurriculum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterclassCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            MasterclassCurriculum::query()->delete();

            $modules = [
                ['Understanding Saffron & the Crop', 'Crocus sativus, its growth cycle, what makes saffron valuable and why it can be grown indoors.'],
                ['Materials, Corms & Room Setup', 'Choosing and preparing corms, and the racks, trays, lighting and equipment an indoor setup needs.'],
                ['Cultivation Practices', 'Planting, care through each growth stage, nutrition, hygiene and preventing pests and disease.'],
                ['Environmental Control', 'Managing temperature, humidity, light cycles and airflow so the crop flowers on schedule.'],
                ['IoT & Automation Fundamentals', 'Sensors, controllers and dashboards that monitor and manage the key cultivation parameters — no coding needed.'],
                ['Harvesting, Drying & Grading', 'Picking flowers, separating stigmas, drying and curing, and judging quality and grade.'],
                ['Business Basics & Getting Started', 'Setup costs, scale, corm sourcing, selling your saffron and planning your first cultivation cycle.'],
            ];

            foreach ($modules as $i => [$title, $description]) {
                MasterclassCurriculum::create([
                    'module_number' => $i + 1,
                    'title' => $title,
                    'description' => $description,
                    'duration_label' => null,
                    'sort_order' => $i + 1,
                ]);
            }
        });
    }
}
