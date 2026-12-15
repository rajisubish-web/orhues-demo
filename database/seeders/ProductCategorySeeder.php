<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Saffron Threads',  'slug' => 'saffron-threads', 'description' => 'Premium hand-picked saffron filaments.',                'sort_order' => 1],
            ['name' => 'Gift Collections', 'slug' => 'gift-boxes',      'description' => 'Curated gift sets featuring saffron-infused luxuries.',  'sort_order' => 2],
            ['name' => 'Infusions',        'slug' => 'infusions',       'description' => 'Saffron blends, teas, and ready-to-use infusions.',      'sort_order' => 3],
        ];

        foreach ($rows as $row) {
            ProductCategory::updateOrCreate(['slug' => $row['slug']], $row + ['is_active' => true]);
        }
    }
}
