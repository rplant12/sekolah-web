<?php

namespace App\Filament\Resources\BkLayanans;

use App\Filament\Resources\BkLayanans\Pages\EditBkLayanan;
use App\Filament\Resources\BkLayanans\Pages\ListBkLayanans;
use App\Filament\Resources\BkLayanans\Pages\CreateBkLayanan;
use App\Models\BkLayanan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BkLayananResource extends Resource
{
    protected static ?string $model = BkLayanan::class;

    protected static ?string $modelLabel = 'Layanan BK';

    protected static ?string $pluralModelLabel = 'Layanan BK';

    protected static ?string $slug = 'bk-layanan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('judul')->label('Judul')->required()->maxLength(255),
                Select::make('kategori')->label('Kategori')->options(['Layanan' => 'Layanan', 'Program' => 'Program', 'Bimbingan' => 'Bimbingan']),
                Textarea::make('deskripsi')->label('Deskripsi')->required()->rows(4)->columnSpanFull(),
                TextInput::make('urutan')->label('Urutan')->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->label('Judul')->searchable()->sortable(),
                TextColumn::make('kategori')->label('Kategori')->badge()->sortable(),
                TextColumn::make('deskripsi')->label('Deskripsi')->searchable()->sortable(),
                TextColumn::make('urutan')->label('Urutan')->searchable()->sortable(),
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
            'index' => ListBkLayanans::route('/'),
            'create' => CreateBkLayanan::route('/create'),
            'edit' => EditBkLayanan::route('/{record}/edit'),
        ];
    }
}
