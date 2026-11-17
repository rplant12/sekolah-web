<?php

namespace App\Filament\Resources\MitraBkks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MitraBkksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_perusahaan')
                    ->label('Nama Perusahaan')
                    ->searchable(),
                TextColumn::make('bidang_keahlian')
                    ->label('Bidang Keahlian')
                    ->badge()
                    ->color(fn (string $state, $record): string => match ($record->warna_badge) {
                        'navy' => 'info',
                        'gold' => 'warning',
                        'green' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('deskripsi')
                    ->limit(60),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}