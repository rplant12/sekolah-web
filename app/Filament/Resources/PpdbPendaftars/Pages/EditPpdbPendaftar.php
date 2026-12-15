<?php

namespace App\Filament\Resources\PpdbPendaftars\Pages;

use App\Filament\Resources\PpdbPendaftars\PpdbPendaftarResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPpdbPendaftar extends EditRecord
{
    protected static string $resource = PpdbPendaftarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
