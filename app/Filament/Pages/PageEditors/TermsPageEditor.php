<?php

namespace App\Filament\Pages\PageEditors;

class TermsPageEditor extends BaseLegalPageEditor
{
    protected static ?string $navigationLabel = 'Terms of Service';

    protected static ?string $title = 'Terms of Service page';

    protected static ?int $navigationSort = 120;

    public static function pageSlug(): string
    {
        return 'terms';
    }

    protected static function publicRoute(): ?string
    {
        return 'terms';
    }
}
