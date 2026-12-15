<?php

namespace App\Filament\Resources\PpdbGelombangs\Pages;

use App\Filament\Resources\PpdbGelombangs\PpdbGelombangResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPpdbGelombang extends EditRecord
{
    protected static string $resource = PpdbGelombangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
