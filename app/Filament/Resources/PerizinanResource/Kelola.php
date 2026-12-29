<?php

namespace App\Filament\Resources\PerizinanResource;

use App\Filament\Resources\PerizinanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class Kelola extends ManageRecords
{
    protected static string $resource = PerizinanResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
