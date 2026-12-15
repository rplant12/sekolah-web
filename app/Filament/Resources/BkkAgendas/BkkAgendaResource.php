<?php

namespace App\Filament\Resources\BkkAgendas;

use App\Filament\Resources\BkkAgendas\Pages\EditBkkAgenda;
use App\Filament\Resources\BkkAgendas\Pages\ListBkkAgendas;
use App\Filament\Resources\BkkAgendas\Pages\CreateBkkAgenda;
use App\Models\BkkAgenda;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BkkAgendaResource extends Resource
{
    protected static ?string $model = BkkAgenda::class;

    protected static ?string $modelLabel = 'Agenda Rekrutmen';

    protected static ?string $pluralModelLabel = 'Agenda Rekrutmen';

    protected static ?string $slug = 'bkk-agenda';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('judul')->label('Judul')->required()->maxLength(255),
                DatePicker::make('tanggal')->label('Tanggal')->required(),
                TextInput::make('tempat')->label('Tempat')->maxLength(255),
                Textarea::make('keterangan')->label('Keterangan')->rows(4)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->label('Judul')->searchable()->sortable(),
                TextColumn::make('tanggal')->label('Tanggal')->date('d M Y')->sortable(),
                TextColumn::make('tempat')->label('Tempat')->searchable()->sortable(),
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
            'index' => ListBkkAgendas::route('/'),
            'create' => CreateBkkAgenda::route('/create'),
            'edit' => EditBkkAgenda::route('/{record}/edit'),
        ];
    }
}
