<?php

namespace App\Filament\Resources\BkkLowongans\Pages;

use App\Filament\Resources\BkkLowongans\BkkLowonganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBkkLowongans extends ListRecords
{
    protected static string $resource = BkkLowonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
