<?php

namespace App\Filament\Resources\KehadiranResource;

use App\Filament\Resources\KehadiranResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class Kelola extends ManageRecords
{
    protected static string $resource = KehadiranResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
