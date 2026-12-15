<?php

namespace App\Filament\Resources\BkKonselors\Pages;

use App\Filament\Resources\BkKonselors\BkKonselorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBkKonselors extends ListRecords
{
    protected static string $resource = BkKonselorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
