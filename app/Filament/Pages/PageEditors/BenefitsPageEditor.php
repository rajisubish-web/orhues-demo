<?php

namespace App\Filament\Pages\PageEditors;

/** Mirrors resources/views/pages/benefits.blade.php and HomeController::benefits(). */
class BenefitsPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Benefits';

    protected static ?string $title = 'Benefits page';

    protected static ?int $navigationSort = 90;

    public static function pageSlug(): string
    {
        return 'benefits';
    }

    protected static function publicRoute(): ?string
    {
        return 'benefits';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                'Page header',
                description: 'Leave a field blank to keep the wording the page uses today (shown in grey).',
                placeholders: [
                    'eyebrow' => "Nature's Gold",
                    'headline' => 'The Natural Power of Pure Saffron',
                    'subheadline' => 'For centuries, saffron has been treasured around the world for its unique properties, rich heritage, and remarkable versatility.',
                ],
                only: ['eyebrow', 'headline', 'subheadline', 'is_active'],
            ),

            $this->section(
                'benefits',
                'Benefit cards heading',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The wording above the cards. Until now the heading here was fixed in '
                    .'the template and could not be changed.',
                placeholders: [
                    'eyebrow' => "Nature's Gold",
                    'heading' => 'Why Saffron Matters',
                ],
            ),

            $this->cards(
                'home_benefits',
                'Benefit cards',
                description: 'The same cards as the home page — editing them here changes both. '
                    .'The third card is shown larger when it has an image.',
                extras: ['benefit'],
            ),

            $this->section(
                'cta',
                'Closing call to action',
                [
                    'heading',
                    'subheading',
                    'cta_label' => 'Main button text',
                    'cta_url' => 'Main button link',
                    'body2' => ['label' => 'Second button text', 'help' => 'This button always links to the Heritage page.'],
                ],
            ),
        ];
    }
}
