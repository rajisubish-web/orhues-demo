<?php

namespace Database\Seeders;

use App\Models\HeritageMilestone;
use App\Models\HeritageValue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeritageSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            HeritageMilestone::query()->delete();
            HeritageValue::query()->delete();

            HeritageMilestone::insert([
                ['year' => '2018', 'title' => 'Foundation',        'description' => 'Inaugural venture focused on indoor climatic research for delicate botanicals.',                    'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['year' => '2020', 'title' => 'First Harvest',     'description' => 'The first successful extraction of Grade A+ saffron filaments on Kerala soil.',                    'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['year' => '2022', 'title' => 'Knowledge Sharing', 'description' => 'Launch of online masterclasses to empower a new generation of boutique farmers.',                  'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['year' => '2024', 'title' => 'Global Expansion',  'description' => 'Reaching international culinary centers with the purest saffron from our heritage facility.',     'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ]);

            HeritageValue::insert([
                ['icon' => 'nature',     'title' => 'Sustainability', 'description' => 'Respecting the delicate balance of nature through eco-conscious vertical cultivation.',                       'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'verified',   'title' => 'Excellence',     'description' => 'Upholding the highest standards of purity and potency in every single filament.',                            'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'handshake',  'title' => 'Integrity',      'description' => 'Transparent sourcing and ethical practices at every stage of the journey.',                                  'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['icon' => 'lightbulb',  'title' => 'Innovation',     'description' => 'Pushing the boundaries of agriculture through advanced research and technology.',                            'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ]);
        });
    }
}
