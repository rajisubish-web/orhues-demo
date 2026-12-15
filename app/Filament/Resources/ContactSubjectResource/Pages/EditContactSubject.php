<?php

namespace App\Filament\Resources\ContactSubjectResource\Pages;

use App\Filament\Resources\ContactSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContactSubject extends EditRecord
{
    protected static string $resource = ContactSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
