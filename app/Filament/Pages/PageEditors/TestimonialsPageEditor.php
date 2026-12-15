<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\Testimonial;

/** Mirrors resources/views/pages/testimonials.blade.php and HomeController::testimonials(). */
class TestimonialsPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationLabel = 'Testimonials';

    protected static ?string $title = 'Testimonials page';

    protected static ?int $navigationSort = 95;

    public static function pageSlug(): string
    {
        return 'testimonials';
    }

    protected static function publicRoute(): ?string
    {
        return 'testimonials';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                'Page header',
                description: 'Leave a field blank to keep the wording the page uses today (shown in grey).',
                placeholders: [
                    'eyebrow' => 'WHAT PEOPLE SAY',
                    'headline' => 'Testimonials',
                    'subheadline' => 'Real stories from the connoisseurs, chefs, and home cooks who make our saffron part of their everyday craft.',
                ],
                only: ['eyebrow', 'headline', 'subheadline', 'cta_primary_label', 'cta_primary_url', 'is_active'],
            ),

            $this->section(
                'intro',
                'Introduction',
                ['eyebrow', 'heading', 'body' => 'Paragraphs'],
                description: 'An optional band above the quotes. Leave it empty to omit it entirely.',
            ),

            $this->collection(
                Testimonial::class,
                'testimonials',
                'Testimonials',
                $this->testimonialSchema(),
                description: 'Every quote appears here. Those marked "Also show on the home page" additionally appear on the home page.',
                icon: 'heroicon-o-chat-bubble-bottom-center-text',
            ),
        ];
    }
}
