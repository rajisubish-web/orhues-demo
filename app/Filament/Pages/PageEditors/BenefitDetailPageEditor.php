<?php

namespace App\Filament\Pages\PageEditors;

/**
 * Mirrors resources/views/components/benefit-detail.blade.php and
 * HomeController::benefit().
 *
 * One set of wording is shared by every /benefits/{slug} page. The content that
 * differs per benefit (title, description, "Why It Matters", the daily-ritual
 * steps) lives on the individual benefit cards, editable on the Home and
 * Benefits pages.
 */
class BenefitDetailPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Benefit detail template';

    protected static ?string $title = 'Benefit detail template';

    protected static ?int $navigationSort = 91;

    public static function pageSlug(): string
    {
        return 'benefit_detail';
    }

    public function getSubheading(): ?string
    {
        return 'Shared wording for every individual benefit page. The text unique to each benefit is '
            .'edited on its card under Benefits.';
    }

    protected function blocks(): array
    {
        return [
            $this->settings('Breadcrumb & link wording', [
                // The first breadcrumb is the same word on every page, so it is
                // a shared label now (nav.home_label, on Popups & Forms) rather
                // than a Benefit-detail setting nothing ever read.
                'benefit_detail.breadcrumb_benefits' => 'Second breadcrumb (benefits)',
                'benefit_detail.back_label' => 'Back link text',
                'benefit_detail.related_card_cta' => 'Link text on related benefit cards',
                'benefit_detail.closing_secondary_label' => 'Second button text in the closing band',
            ]),

            $this->section(
                'hero',
                'Header band',
                [
                    'eyebrow',
                    'cta_label' => 'Button text',
                    'cta_url' => 'Button link',
                ],
                description: 'The title and description come from the benefit card itself.',
            ),

            $this->cards(
                'benefit_highlights',
                'Key highlight tiles',
                description: 'The same tiles appear on every benefit page. Use the small label above the title for the figure.',
                hide: ['image_url', 'image_path', 'link_url', 'link_label'],
            ),

            $this->section(
                'why_matters',
                '"Why It Matters" heading',
                ['eyebrow', 'heading'],
                description: 'The body text below this heading comes from each benefit card.',
            ),

            $this->section(
                'daily_ritual',
                '"A Daily Ritual" heading',
                ['eyebrow', 'heading'],
                description: 'The three steps below it come from each benefit card.',
            ),

            $this->section(
                'purity',
                'Purity band',
                [
                    'eyebrow',
                    'heading',
                    'body' => ['label' => 'Text', 'help' => 'A benefit card with its own purity text overrides this.'],
                    'image_path' => ['label' => 'Background image', 'width' => 1600, 'height' => 900],
                    'cta_label' => 'Button text',
                    'cta_url' => 'Button link',
                ],
            ),

            $this->section(
                'related',
                '"Related Benefits" heading',
                ['eyebrow', 'heading', 'cta_label' => 'Button text', 'cta_url' => 'Button link'],
            ),

            $this->section(
                'closing',
                'Closing call to action',
                [
                    'heading' => ['label' => 'Heading', 'help' => 'Write :title where the benefit name should appear, e.g. "Begin Your :title Ritual Today".'],
                    'subheading',
                    'cta_label' => 'Button text',
                    'cta_url' => 'Button link',
                ],
            ),
        ];
    }
}
