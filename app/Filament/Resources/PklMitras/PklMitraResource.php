<?php

namespace App\Filament\Resources\PklMitras;

use App\Filament\Resources\PklMitras\Pages\EditPklMitra;
use App\Filament\Resources\PklMitras\Pages\ListPklMitras;
use App\Filament\Resources\PklMitras\Pages\CreatePklMitra;
use App\Models\PklMitra;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PklMitraResource extends Resource
{
    protected static ?string $model = PklMitra::class;

    protected static ?string $modelLabel = 'Mitra PKL';

    protected static ?string $pluralModelLabel = 'Mitra PKL';

    protected static ?string $slug = 'pkl-mitra';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nama_mitra';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('nama_mitra')->label('Nama Mitra')->required()->maxLength(255),
                TextInput::make('bidang')->label('Bidang Usaha')->required()->maxLength(255),
                Textarea::make('deskripsi')->label('Deskripsi')->rows(4)->columnSpanFull(),
                TextInput::make('jurusan')->label('Jurusan (pisahkan koma, mis. RPL, TJKT)')->maxLength(255),
                TextInput::make('lokasi')->label('Lokasi')->maxLength(255),
                TextInput::make('kuota')->label('Kuota')->numeric(),
                FileUpload::make('logo')->label('Logo')->image()->disk('public')->directory('pkl'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_mitra')->label('Nama Mitra')->searchable()->sortable(),
                TextColumn::make('bidang')->label('Bidang Usaha')->searchable()->sortable(),
                TextColumn::make('jurusan')->label('Jurusan')->searchable()->sortable(),
                TextColumn::make('lokasi')->label('Lokasi')->searchable()->sortable(),
                TextColumn::make('kuota')->label('Kuota')->searchable()->sortable(),
                ImageColumn::make('logo')->label('Logo')->disk('public')->square()->defaultImageUrl(fn () => asset('img/default/placeholder.png')),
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

    public static function getPages(): array
    {
        return [
            'index' => ListPklMitras::route('/'),
            'create' => CreatePklMitra::route('/create'),
            'edit' => EditPklMitra::route('/{record}/edit'),
        ];
    }
}
