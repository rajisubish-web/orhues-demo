<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use CopiesSeedImage;

    public function run(): void
    {
        $threads = ProductCategory::where('slug', 'saffron-threads')->first();
        $gifts = ProductCategory::where('slug', 'gift-boxes')->first();
        $infusions = ProductCategory::where('slug', 'infusions')->first();

        $rows = [
            [
                'product_category_id' => $threads?->id,
                'name' => 'Premium Harvest',
                'slug' => 'premium-harvest',
                'short_description' => 'Our most sought-after threads, known for deep crimson color and intense aroma.',
                'description' => 'Hand-picked, grade A Super Negin saffron threads with exceptional aroma and coloring strength. Lab-tested for crocin, picrocrocin, and safranal.',
                'price' => 49.99,
                'currency' => 'INR',
                'weight' => '2g',
                'image_path' => $this->copySeedImage('assets/images/product-saffron-threads.webp'),
                'rating' => 5.0,
                'review_count' => 128,
                'stock' => 50,
                'badge' => null,
                'is_best_seller' => true,
                'is_latest' => false,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'product_category_id' => $gifts?->id,
                'name' => 'Saffron Infused Honey',
                'slug' => 'saffron-infused-honey',
                'short_description' => 'Raw, organic wild honey delicately infused with premium saffron threads.',
                'description' => 'A luxurious gift — raw wild honey from Kerala\'s western Ghats, gently infused with our premium saffron threads for a deep amber color and floral sweetness.',
                'price' => 45.00,
                'currency' => 'INR',
                'weight' => '250g',
                'image_path' => $this->copySeedImage('assets/images/product-saffron-honey.webp'),
                'rating' => 4.5,
                'review_count' => 84,
                'stock' => 30,
                'badge' => null,
                'is_best_seller' => false,
                'is_latest' => false,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'product_category_id' => $infusions?->id,
                'name' => 'Luxury Saffron Tea',
                'slug' => 'luxury-saffron-tea',
                'short_description' => 'A calming blend of green tea, cardamom, and pure saffron threads.',
                'description' => 'A restorative daily ritual — premium green tea, single-origin cardamom, and orhues saffron threads, blended for a balanced, golden cup.',
                'price' => 35.00,
                'currency' => 'INR',
                'weight' => '50g',
                'image_path' => $this->copySeedImage('assets/images/product-saffron-oil.webp'),
                'rating' => 4.0,
                'review_count' => 56,
                'stock' => 40,
                'badge' => null,
                'is_best_seller' => false,
                'is_latest' => false,
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        // Stand-in extra photos for the product page gallery until real shots are uploaded.
        $gallery = array_values(array_filter([
            $this->copySeedImage('assets/images/saffron-threads.webp'),
            $this->copySeedImage('assets/images/packaging.webp'),
        ]));

        $howToUse = [
            'premium-harvest' => "Gently crush 4–5 threads between your fingers.\n"
                ."Steep them in 2 tablespoons of warm milk or water for 15–20 minutes.\n"
                ."Stir the golden liquid and threads into biryani, desserts, tea or milk towards the end of cooking.\n"
                .'Store the rest in an airtight container, away from light and moisture.',
            'saffron-infused-honey' => "Stir a spoonful into warm milk, tea or water.\n"
                ."Drizzle over yoghurt, toast, pancakes or desserts.\n"
                ."Enjoy a spoonful on its own as a daily treat.\n"
                .'Keep the lid closed and store at room temperature; no need to refrigerate.',
            'luxury-saffron-tea' => "Add one teaspoon of the blend to your cup.\n"
                ."Pour over water just off the boil (about 80–85°C).\n"
                ."Steep for 3–4 minutes, then strain.\n"
                .'Sweeten with honey if you like, and enjoy warm.',
        ];

        foreach ($rows as $row) {
            Product::updateOrCreate(['slug' => $row['slug']], array_merge($row, [
                'gallery' => $gallery,
                'how_to_use' => $howToUse[$row['slug']] ?? null,
                'is_active' => true,
            ]));
        }
    }
}
