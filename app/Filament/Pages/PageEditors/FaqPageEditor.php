<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\Faq;
use App\Models\FaqCategory;

/**
 * The FAQ questions. There is no FAQ page any more (/faq redirects to the home
 * page's FAQ band): the first five questions show on the home page, and the
 * "Saffron Training" group shows on the Class page.
 */
class FaqPageEditor extends BasePageEditor
{
    // Not a page editor despite the name and the base class: there is no FAQ
    // page any more, this owns no hero_sections or page_sections rows, and
    // pageSlug() only shapes the URL. It is the question library that feeds
    // the home and Training FAQ bands, so it belongs with the other lists.
    protected static ?string $navigationGroup = 'Content Library';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'FAQs';

    protected static ?string $title = 'FAQs';

    protected static ?int $navigationSort = 60;

    public static function pageSlug(): string
    {
        return 'faq';
    }

    protected function blocks(): array
    {
        return [
            $this->collection(
                FaqCategory::class,
                'categories',
                'Question groups',
                $this->faqCategorySchema(),
                description: 'The home page shows the first five questions, in this group order. The "Saffron Training" group is the Class page FAQ.',
                icon: 'heroicon-o-rectangle-group',
                mutate: $this->slugFrom('name'),
            ),

            $this->collection(
                Faq::class,
                'faqs',
                'Questions',
                $this->faqSchema(),
                description: 'Add a group above first, then assign each question to one.',
                icon: 'heroicon-o-chat-bubble-left-right',
            ),
        ];
    }
}
