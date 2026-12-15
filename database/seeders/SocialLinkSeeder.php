<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            SocialLink::query()->delete();

            $links = [
                ['platform' => 'YouTube',   'url' => 'https://youtube.com/@orhues?si=68Qrj2melo2cPhuw',          'icon' => 'youtube',   'label' => 'YouTube'],
                ['platform' => 'Instagram', 'url' => 'https://www.instagram.com/orhues__/',                       'icon' => 'instagram', 'label' => 'Instagram'],
                ['platform' => 'Facebook',  'url' => 'https://www.facebook.com/professional_dashboard/?ref=profile_action', 'icon' => 'facebook', 'label' => 'Facebook'],
                ['platform' => 'WhatsApp',  'url' => 'https://wa.me/919349256600',                                'icon' => 'whatsapp',  'label' => 'WhatsApp'],
            ];

            foreach ($links as $i => $link) {
                SocialLink::create(array_merge($link, [
                    'sort_order' => $i,
                    'is_active' => true,
                ]));
            }
        });
    }
}
