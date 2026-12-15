<?php

namespace App\Filament\Resources\BkKonselors;

use App\Filament\Resources\BkKonselors\Pages\EditBkKonselor;
use App\Filament\Resources\BkKonselors\Pages\ListBkKonselors;
use App\Filament\Resources\BkKonselors\Pages\CreateBkKonselor;
use App\Models\BkKonselor;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BkKonselorResource extends Resource
{
    protected static ?string $model = BkKonselor::class;

    protected static ?string $modelLabel = 'Konselor BK';

    protected static ?string $pluralModelLabel = 'Konselor BK';

    protected static ?string $slug = 'bk-konselor';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('nama')->label('Nama')->required()->maxLength(255),
                TextInput::make('jabatan')->label('Jabatan')->required()->maxLength(255),
                FileUpload::make('foto')->label('Foto')->image()->disk('public')->directory('bk'),
                TextInput::make('urutan')->label('Urutan')->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('jabatan')->label('Jabatan')->searchable()->sortable(),
                ImageColumn::make('foto')->label('Foto')->disk('public')->square()->defaultImageUrl(fn () => asset('img/default/placeholder.png')),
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
            'index' => ListBkKonselors::route('/'),
            'create' => CreateBkKonselor::route('/create'),
            'edit' => EditBkKonselor::route('/{record}/edit'),
        ];
    }
}
