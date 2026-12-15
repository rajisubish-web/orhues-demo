<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $links = [
            'youtube'   => 'https://youtube.com/@orhues?si=68Qrj2melo2cPhuw',
            'instagram' => 'https://www.instagram.com/orhues__/',
            'facebook'  => 'https://www.facebook.com/professional_dashboard/?ref=profile_action',
            'whatsapp'  => 'https://wa.me/919349256600',
        ];

        foreach ($links as $icon => $url) {
            $updated = DB::table('social_links')
                ->where('icon', $icon)
                ->update(['url' => $url]);

            if ($updated === 0) {
                DB::table('social_links')->updateOrInsert(
                    ['platform' => ucfirst($icon)],
                    [
                        'platform'   => ucfirst($icon),
                        'url'        => $url,
                        'icon'       => $icon,
                        'label'      => ucfirst($icon),
                        'is_active'  => true,
                        'sort_order' => array_search($icon, array_keys($links)),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        DB::table('social_links')
            ->whereIn('icon', ['youtube', 'instagram', 'facebook', 'whatsapp'])
            ->update(['url' => '#']);
    }
};
