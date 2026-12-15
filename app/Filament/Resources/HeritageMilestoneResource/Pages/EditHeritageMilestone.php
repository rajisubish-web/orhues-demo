<?php

namespace App\Filament\Resources\HeritageMilestoneResource\Pages;

use App\Filament\Resources\HeritageMilestoneResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHeritageMilestone extends EditRecord
{
    protected static string $resource = HeritageMilestoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
