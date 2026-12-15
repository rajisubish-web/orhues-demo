<?php

namespace App\Filament\Pages\PageEditors;

class ShippingPageEditor extends BaseLegalPageEditor
{
    protected static ?string $navigationLabel = 'Shipping';

    protected static ?string $title = 'Shipping page';

    protected static ?int $navigationSort = 130;

    public static function pageSlug(): string
    {
        return 'shipping';
    }

    protected static function publicRoute(): ?string
    {
        return 'shipping';
    }
}
