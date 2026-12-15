<?php

namespace App\Filament\Pages\PageEditors;

class PrivacyPolicyPageEditor extends BaseLegalPageEditor
{
    protected static ?string $navigationLabel = 'Privacy Policy';

    protected static ?string $title = 'Privacy Policy page';

    protected static ?int $navigationSort = 110;

    public static function pageSlug(): string
    {
        return 'privacy_policy';
    }

    protected static function publicRoute(): ?string
    {
        return 'privacy-policy';
    }
}
