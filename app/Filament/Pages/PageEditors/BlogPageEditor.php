<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\BlogCategory;
use App\Models\BlogPost;

/**
 * Mirrors resources/views/pages/blog.blade.php and HomeController::blog().
 *
 * The Blog header comes from a page section rather than a hero row — the
 * template never reads hero_sections for this page.
 */
class BlogPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

    protected static ?string $navigationLabel = 'Blog';

    protected static ?string $title = 'Blog page';

    protected static ?int $navigationSort = 60;

    public static function pageSlug(): string
    {
        return 'blog';
    }

    protected static function publicRoute(): ?string
    {
        return 'blog';
    }

    protected function blocks(): array
    {
        return [
            $this->section(
                'hero',
                'Page header',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The wording above the list of posts.',
                placeholders: [
                    'eyebrow' => 'FROM THE JOURNAL',
                    'heading' => 'Stories from the Fields',
                    'subheading' => 'Insights into cultivation, recipes, wellness, and the global saffron trade.',
                ],
            ),

            // The wording on an individual post's page. These keys were already
            // read by pages/blog-show.blade.php but were surfaced nowhere, so the
            // template literal was the only value they could ever have.
            $this->settings('Wording on a post page', [
                'blog.related_eyebrow' => [
                    'label' => 'Related posts — small label',
                    'help' => 'Leave blank for "Journal".',
                ],
                'blog.related_heading' => [
                    'label' => 'Related posts — heading',
                    'help' => 'Leave blank for "Keep Reading".',
                ],
                'blog.back_label' => [
                    'label' => 'Back link text',
                    'help' => 'The link under the article. Leave blank for "All journal entries".',
                ],
            ], description: 'Shown on every individual post, not on this listing page.'),

            $this->collection(
                BlogCategory::class,
                'categories',
                'Categories',
                $this->blogCategorySchema(),
                icon: 'heroicon-o-tag',
                mutate: $this->slugFrom('name'),
            ),

            $this->collection(
                BlogPost::class,
                'posts',
                'Blog posts',
                $this->blogPostSchema(),
                description: 'Posts appear newest first, nine to a page. A post stays hidden until its publish date has passed.',
                icon: 'heroicon-o-document-text',
                writesSortOrder: false,
                mutate: $this->slugFrom('title'),
            ),
        ];
    }
}
