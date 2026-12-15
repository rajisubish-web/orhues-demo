<?php

namespace Database\Seeders;

use App\Models\FooterLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterLinkSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            FooterLink::query()->delete();

            $headerPrimary = [
                ['label' => 'Home',        'route_name' => 'home'],
                ['label' => 'Shop',        'route_name' => 'shop'],
                ['label' => 'Our Story',   'route_name' => 'heritage'],
                ['label' => 'Masterclass', 'route_name' => 'masterclass'],
                ['label' => 'Gallery',     'route_name' => 'gallery'],
                ['label' => 'Blog',        'route_name' => 'blog'],
                ['label' => 'Contact',     'route_name' => 'contact'],
            ];

            foreach ($headerPrimary as $i => $row) {
                FooterLink::create(array_merge($row, [
                    'group' => 'header_primary',
                    'url' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                ]));
            }

            $footerQuick = [
                ['label' => 'Home',         'route_name' => 'home'],
                ['label' => 'Gallery',      'route_name' => 'gallery'],
                ['label' => 'Shop',         'route_name' => 'shop'],
                ['label' => 'Testimonials', 'route_name' => 'testimonials'],
                ['label' => 'Our Team',     'route_name' => 'team'],
                ['label' => 'Blog',         'route_name' => 'blog'],
            ];

            foreach ($footerQuick as $i => $row) {
                FooterLink::create(array_merge($row, [
                    'group' => 'footer_quick',
                    'url' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                ]));
            }

            // These render in the footer of every public page, so none of them
            // may ship as '#'. Point each at the page that actually sells it.
            $offerings = [
                ['label' => 'Premium Saffron Threads',      'route_name' => 'shop',        'icon' => 'local_florist'],
                ['label' => 'Saffron Powder',               'route_name' => 'shop',        'icon' => 'grain'],
                ['label' => 'Gift Collections',             'route_name' => 'shop',        'icon' => 'redeem'],
                ['label' => 'Indoor Farming Masterclass',   'route_name' => 'masterclass', 'icon' => 'school'],
                ['label' => 'Consultation Services',        'route_name' => 'contact',     'icon' => 'handshake'],
            ];

            foreach ($offerings as $i => $row) {
                FooterLink::create(array_merge($row, [
                    'group' => 'offerings',
                    'url' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                ]));
            }

            $legal = [
                ['label' => 'Privacy Policy',    'route_name' => 'privacy-policy'],
                ['label' => 'Terms of Service',  'route_name' => 'terms'],
                ['label' => 'Shipping',          'route_name' => 'shipping'],
            ];

            foreach ($legal as $i => $row) {
                FooterLink::create(array_merge($row, [
                    'group' => 'footer_legal',
                    'url' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                ]));
            }
        });
    }
}
