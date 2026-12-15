<?php

namespace App\Filament\Resources\BkkTestimonis;

use App\Filament\Resources\BkkTestimonis\Pages\EditBkkTestimoni;
use App\Filament\Resources\BkkTestimonis\Pages\ListBkkTestimonis;
use App\Filament\Resources\BkkTestimonis\Pages\CreateBkkTestimoni;
use App\Models\BkkTestimoni;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BkkTestimoniResource extends Resource
{
    protected static ?string $model = BkkTestimoni::class;

    protected static ?string $modelLabel = 'Testimoni Alumni';

    protected static ?string $pluralModelLabel = 'Testimoni Alumni';

    protected static ?string $slug = 'bkk-testimoni';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('nama')->label('Nama')->required()->maxLength(255),
                TextInput::make('keterangan')->label('Keterangan (mis. Alumni RPL 2025 - Web Developer)')->maxLength(255),
                Textarea::make('kutipan')->label('Kutipan')->required()->rows(4)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('keterangan')->label('Keterangan')->searchable()->sortable(),
                TextColumn::make('kutipan')->label('Kutipan')->searchable()->sortable(),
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
            'index' => ListBkkTestimonis::route('/'),
            'create' => CreateBkkTestimoni::route('/create'),
            'edit' => EditBkkTestimoni::route('/{record}/edit'),
        ];
    }
}
