<?php

namespace Database\Seeders;

use App\Models\GalleryFilter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleryFilterSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            GalleryFilter::query()->delete();

            $filters = [
                ['slug' => 'all',      'label' => 'All'],
                ['slug' => 'farm',     'label' => 'Indoor Farm'],
                ['slug' => 'harvest',  'label' => 'Harvest'],
                ['slug' => 'products', 'label' => 'Products'],
            ];

            foreach ($filters as $i => $row) {
                GalleryFilter::create(array_merge($row, [
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }
        });
    }
}
