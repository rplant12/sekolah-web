<?php

namespace App\Filament\Resources\ProgramJepangs\Pages;

use App\Filament\Resources\ProgramJepangs\ProgramJepangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgramJepangs extends ListRecords
{
    protected static string $resource = ProgramJepangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
