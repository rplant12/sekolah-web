<?php

namespace App\Filament\Resources\BkKonsultasis\Pages;

use App\Filament\Resources\BkKonsultasis\BkKonsultasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBkKonsultasi extends EditRecord
{
    protected static string $resource = BkKonsultasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
