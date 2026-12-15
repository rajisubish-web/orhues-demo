<?php

namespace Database\Seeders;

use App\Models\FaqCategory;
use Illuminate\Database\Seeder;

class FaqCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'General',      'slug' => 'general',      'sort_order' => 1],
            ['name' => 'Products',     'slug' => 'products',     'sort_order' => 2],
            ['name' => 'Saffron Training', 'slug' => 'masterclass',  'sort_order' => 3],
            ['name' => 'Shipping',     'slug' => 'shipping',     'sort_order' => 4],
        ];

        foreach ($rows as $row) {
            FaqCategory::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
