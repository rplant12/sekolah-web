<?php

namespace App\Filament\Resources\PklMitras\Pages;

use App\Filament\Resources\PklMitras\PklMitraResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPklMitra extends EditRecord
{
    protected static string $resource = PklMitraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
