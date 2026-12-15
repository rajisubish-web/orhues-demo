<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Class" / "Masterclass" became "Training" / "Training Program".
 *
 * The blade templates only hold fallback strings; the text a visitor actually
 * reads lives in these rows, so the rename has to happen here too. Every update
 * is guarded on the old value: a phrase the client has already rewritten in
 * /admin/pages/* is left exactly as they left it.
 *
 * Also repoints the two stored links at /services/training so they stop leaning
 * on the 301, and fixes the footer_links row whose route_name would otherwise no
 * longer resolve (FooterLink::children() drops unknown routes silently).
 */
return new class extends Migration
{
    /** @var array<int, array{table: string, where: array<string, string>, from: array<string, string>, to: array<string, string>}> */
    private array $renames = [
        // The service card on the Home page and on /services.
        [
            'table' => 'feature_cards',
            'where' => ['section' => 'our_services', 'slug' => 'class'],
            'from' => ['title' => 'Class', 'link_label' => 'Explore the class', 'link_url' => '/services/class'],
            'to' => ['title' => 'Training Program', 'link_label' => 'Explore the training program', 'link_url' => '/services/training'],
        ],
        // The eyebrow above the heading at the top of the Training page.
        [
            'table' => 'page_sections',
            'where' => ['page_slug' => 'masterclass', 'section_key' => 'intro'],
            'from' => ['eyebrow' => 'Masterclass'],
            'to' => ['eyebrow' => 'Training Program'],
        ],
        // A stored CTA still pointing at the old redirect.
        [
            'table' => 'page_sections',
            'where' => ['page_slug' => 'masterclass', 'section_key' => 'enroll'],
            'from' => ['cta_url' => '/masterclass'],
            'to' => ['cta_url' => '/services/training'],
        ],
        // Footer "Our Offerings" row: the route no longer exists under the old name.
        [
            'table' => 'footer_links',
            'where' => ['group' => 'offerings'],
            'from' => ['route_name' => 'masterclass', 'label' => 'Indoor Farming Masterclass'],
            'to' => ['route_name' => 'training', 'label' => 'Indoor Farming Training Program'],
        ],
        // A testimonial byline.
        [
            'table' => 'testimonials',
            'where' => [],
            'from' => ['role' => 'Masterclass Graduate'],
            'to' => ['role' => 'Training Program Graduate'],
        ],
    ];

    /** Admin-facing field labels only; the keys themselves stay as they are. */
    private array $settingLabels = [
        'masterclass.batches_completed' => ['Class — batches completed', 'Training — batches completed'],
        'masterclass.students_trained' => ['Class — students trained', 'Training — students trained'],
        'masterclass.preview_badge' => ['Masterclass preview badge', 'Training preview badge'],
        'masterclass.curriculum_heading' => ['Masterclass curriculum heading', 'Training curriculum heading'],
        'masterclass.secondary_cta_label' => ['Masterclass secondary CTA label', 'Training secondary CTA label'],
    ];

    public function up(): void
    {
        $this->apply('from', 'to');
    }

    public function down(): void
    {
        $this->apply('to', 'from');
    }

    private function apply(string $fromKey, string $toKey): void
    {
        foreach ($this->renames as $rename) {
            foreach ($rename[$fromKey] as $column => $old) {
                DB::table($rename['table'])
                    ->where($rename['where'])
                    ->where($column, $old)
                    ->update([$column => $rename[$toKey][$column]]);
            }
        }

        foreach ($this->settingLabels as $key => [$old, $new]) {
            [$old, $new] = $fromKey === 'from' ? [$old, $new] : [$new, $old];
            DB::table('site_settings')->where('key', $key)->where('label', $old)->update(['label' => $new]);
        }

        // The public pages cache their whole payload, so the old text would
        // otherwise keep rendering for up to a day.
        PageCache::flush();
    }
};
