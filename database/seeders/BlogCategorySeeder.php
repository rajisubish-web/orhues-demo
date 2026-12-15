<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Saffron Benefits', 'slug' => 'saffron-benefits', 'sort_order' => 1],
            ['name' => 'Cultivation',      'slug' => 'cultivation',      'sort_order' => 2],
            ['name' => 'Recipes',          'slug' => 'recipes',          'sort_order' => 3],
            ['name' => 'Wellness',         'slug' => 'wellness',         'sort_order' => 4],
            ['name' => 'Industry News',    'slug' => 'industry-news',    'sort_order' => 5],
        ];

        foreach ($rows as $row) {
            BlogCategory::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
