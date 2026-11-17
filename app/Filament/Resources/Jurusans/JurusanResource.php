<?php

namespace App\Filament\Resources\Jurusans;

use App\Filament\Resources\Jurusans\Pages\CreateJurusan;
use App\Filament\Resources\Jurusans\Pages\EditJurusan;
use App\Filament\Resources\Jurusans\Pages\ListJurusans;
use App\Models\Jurusan;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class JurusanResource extends Resource
{
    protected static ?string $model = Jurusan::class;

    protected static ?string $slug = 'jurusan';

    protected static ?string $modelLabel = 'Program Keahlian';

    protected static ?string $pluralModelLabel = 'Program Keahlian';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_jurusan')
                ->label('Nama Jurusan')
                ->required(),
            TextInput::make('singkatan')
                ->label('Singkatan (contoh: RPL)')
                ->required()
                ->maxLength(10),
            Textarea::make('deskripsi')
                ->label('Ringkasan Jurusan')
                ->required()
                ->columnSpanFull(),
            FileUpload::make('logo')
                ->label('Logo Jurusan')
                ->image()
                ->disk('public')
                ->directory('jurusan'),
            TextInput::make('urutan')
                ->numeric()
                ->default(1)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               ImageColumn::make('logo')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn () => asset('img/default/placeholder.png')),
                TextColumn::make('singkatan')
                    ->badge()
                    ->sortable(),
                TextColumn::make('nama_jurusan')
                    ->searchable(),
                TextColumn::make('urutan')
                    ->sortable(),
            ])
            ->defaultSort('urutan')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJurusans::route('/'),
            'create' => CreateJurusan::route('/create'),
            'edit' => EditJurusan::route('/{record}/edit'),
        ];
    }
}