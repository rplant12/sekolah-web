<?php

namespace App\Filament\Resources\BkKonsultasis\Pages;

use App\Filament\Resources\BkKonsultasis\BkKonsultasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBkKonsultasis extends ListRecords
{
    protected static string $resource = BkKonsultasiResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
