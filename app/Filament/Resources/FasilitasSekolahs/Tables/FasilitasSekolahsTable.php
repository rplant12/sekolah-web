<?php

namespace App\Filament\Resources\FasilitasSekolahs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FasilitasSekolahsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn () => asset('img/default/placeholder.png')),
                TextColumn::make('nama_fasilitas')
                    ->label('Nama Fasilitas')
                    ->searchable(),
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