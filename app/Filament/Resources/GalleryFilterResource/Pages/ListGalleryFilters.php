<?php

namespace App\Filament\Resources\GalleryFilterResource\Pages;

use App\Filament\Resources\GalleryFilterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGalleryFilters extends ListRecords
{
    protected static string $resource = GalleryFilterResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
