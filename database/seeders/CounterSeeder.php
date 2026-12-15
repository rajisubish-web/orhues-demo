<?php

namespace Database\Seeders;

use App\Models\Counter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CounterSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Counter::query()->delete();

            $rows = [
                // Hero stats row on home
                ['hero_row',  'Happy Connoisseurs', '2000', '+', null, 1],
                ['hero_row',  'Years Heritage',       '15', '+', null, 2],
                ['hero_row',  'Purity Grade',        '100', '%', null, 3],

                // Media stats row (lower home section)
                ['media_row', 'Video Views',           '2', 'M+', null, 1],
                ['media_row', 'Social Reach',         '50', 'k',  null, 2],
                ['media_row', 'Happy Customers',      '10', 'k',  null, 3],
                ['media_row', 'Years Cultivating',     '5', null, null, 4],

                // Heritage Kerala showcase stats
                ['kerala_stats', 'Organic Purity',     '100', '%',   null, 1],
                ['kerala_stats', 'Certified Quality',  'ISO', null,  null, 2],
                ['kerala_stats', 'Additives',          '0',   '%',   null, 3],

                // Gallery stats banner
                ['gallery_stats', 'Total Video Views', '2',   '.4M+', null, 1],
                ['gallery_stats', 'Social Reach',      '150', 'K+',   null, 2],
                ['gallery_stats', 'Gallery Photos',    '500', '+',    null, 3],
            ];

            foreach ($rows as [$section, $label, $value, $suffix, $pad, $order]) {
                Counter::create([
                    'section' => $section,
                    'label' => $label,
                    'value' => $value,
                    'suffix' => $suffix,
                    'pad' => $pad,
                    'sort_order' => $order,
                ]);
            }
        });
    }
}
