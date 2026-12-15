<?php

namespace App\Filament\Pages\PageEditors;

/**
 * Mirrors resources/views/pages/services.blade.php and HomeController::services().
 *
 * The page went live in a9230c1 with its content already in hero_sections and
 * page_sections, but no admin screen — so until now the only way to change a word
 * on it was a migration.
 */
class ServicesPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Services';

    protected static ?string $title = 'Services page';

    protected static ?int $navigationSort = 30;

    public static function pageSlug(): string
    {
        return 'services';
    }

    protected static function publicRoute(): ?string
    {
        return 'services';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                description: 'The banner at the top of the Services page.',
                placeholders: [
                    'headline' => 'Our Services',
                    'subheadline' => 'Training and grow-room infrastructure to help you cultivate premium saffron indoors.',
                ],
            ),

            $this->section(
                'offerings',
                'Services heading',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The wording above the two service cards.',
                placeholders: [
                    'eyebrow' => 'What We Offer',
                    'heading' => 'Two Ways to Grow With Us',
                ],
            ),

            $this->cards(
                'our_services',
                'Service cards',
                description: 'The two large cards. The same list also appears on the home page.',
                // service-card renders an image, so both image fields stay.
            ),

            $this->section(
                'why',
                '"Why Orhues" band',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'cta_label' => 'Button text',
                    'cta_url' => ['label' => 'Button link', 'help' => 'Leave blank to point at the Technology page.'],
                ],
                description: 'The band beside the technology cards.',
                placeholders: [
                    'eyebrow' => 'Why Orhues',
                    'heading' => 'Built on Our Own Harvests',
                    'cta_label' => 'Explore Our Technology',
                ],
            ),

            $this->cards(
                'technology',
                'Technology cards',
                description: 'The first three are shown here. This is the Technology page’s list — '
                    .'editing it in either place changes both.',
                hide: ['image_url', 'image_path'],
            ),

            $this->section(
                'cta',
                'Closing call to action',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'cta_label' => 'Button text',
                    'cta_url' => ['label' => 'Button link', 'help' => 'Leave blank to point at the Contact page.'],
                ],
                description: 'The orange band at the foot of the page. A WhatsApp button is added '
                    .'automatically when a WhatsApp link is set under Social Links.',
                placeholders: [
                    'eyebrow' => 'Get in touch',
                    'heading' => 'Not Sure Where to Begin?',
                    'cta_label' => 'Contact Us',
                ],
            ),
        ];
    }
}
