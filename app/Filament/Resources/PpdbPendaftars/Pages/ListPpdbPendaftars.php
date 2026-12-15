<?php

namespace App\Filament\Resources\PpdbPendaftars\Pages;

use App\Filament\Resources\PpdbPendaftars\PpdbPendaftarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpdbPendaftars extends ListRecords
{
    protected static string $resource = PpdbPendaftarResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
