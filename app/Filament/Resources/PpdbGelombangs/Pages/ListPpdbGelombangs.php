<?php

namespace App\Filament\Resources\PpdbGelombangs\Pages;

use App\Filament\Resources\PpdbGelombangs\PpdbGelombangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpdbGelombangs extends ListRecords
{
    protected static string $resource = PpdbGelombangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
