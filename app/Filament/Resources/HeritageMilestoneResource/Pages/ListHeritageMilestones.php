<?php

namespace App\Filament\Resources\HeritageMilestoneResource\Pages;

use App\Filament\Resources\HeritageMilestoneResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHeritageMilestones extends ListRecords
{
    protected static string $resource = HeritageMilestoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
