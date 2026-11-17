<?php

namespace App\Filament\Resources\Ekstrakurikulers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EkstrakurikulersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                   ->disk('public')
                   ->square()
                   ->defaultImageUrl(fn () => asset('img/default/placeholder.png')),
                TextColumn::make('nama_ekskul')
                    ->label('Nama Ekskul')
                    ->searchable(),
                TextColumn::make('pembina')
                    ->searchable(),
                TextColumn::make('jadwal'),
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