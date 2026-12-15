<?php

namespace App\Filament\Resources\GalleryFilterResource\Pages;

use App\Filament\Resources\GalleryFilterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGalleryFilter extends EditRecord
{
    protected static string $resource = GalleryFilterResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
