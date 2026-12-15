<?php

namespace App\Filament\Resources\BkKonselors\Pages;

use App\Filament\Resources\BkKonselors\BkKonselorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBkKonselor extends EditRecord
{
    protected static string $resource = BkKonselorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
