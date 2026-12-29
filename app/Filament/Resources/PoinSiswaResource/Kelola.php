<?php

namespace App\Filament\Resources\PoinSiswaResource;

use App\Filament\Resources\PoinSiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class Kelola extends ManageRecords
{
    protected static string $resource = PoinSiswaResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
