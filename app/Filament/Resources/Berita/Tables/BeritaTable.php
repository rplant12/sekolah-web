<?php

namespace App\Filament\Resources\Berita\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BeritaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn () => asset('img/default/placeholder.png')),
                TextColumn::make('judul')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('tipe')
                    ->badge(),
                TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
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