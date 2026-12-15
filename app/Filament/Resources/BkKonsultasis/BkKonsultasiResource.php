<?php

namespace App\Filament\Resources\BkKonsultasis;

use App\Filament\Resources\BkKonsultasis\Pages\EditBkKonsultasi;
use App\Filament\Resources\BkKonsultasis\Pages\ListBkKonsultasis;
use App\Models\BkKonsultasi;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BkKonsultasiResource extends Resource
{
    protected static ?string $model = BkKonsultasi::class;

    protected static ?string $modelLabel = 'Konsultasi BK';

    protected static ?string $pluralModelLabel = 'Konsultasi BK';

    protected static ?string $slug = 'bk-konsultasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'kode';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('kode')->label('Kode Tiket')->required()->disabled()->dehydrated(false)->maxLength(255),
                TextInput::make('nama')->label('Nama')->maxLength(255),
                TextInput::make('kelas')->label('Kelas')->maxLength(255),
                TextInput::make('kontak')->label('Kontak (WA/Email)')->maxLength(255),
                Select::make('kategori')->label('Kategori')->options(['Belajar' => 'Belajar', 'Karir' => 'Karir', 'Pribadi' => 'Pribadi', 'Sosial' => 'Sosial', 'Lainnya' => 'Lainnya']),
                Textarea::make('pesan')->label('Pesan')->required()->rows(4)->columnSpanFull(),
                Toggle::make('anonim')->label('Anonim'),
                Select::make('status')->label('Status')->options(['baru' => 'baru', 'diproses' => 'diproses', 'selesai' => 'selesai']),
                Textarea::make('balasan')->label('Balasan')->rows(4)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')->label('Kode Tiket')->searchable()->sortable(),
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('kelas')->label('Kelas')->searchable()->sortable(),
                TextColumn::make('kontak')->label('Kontak')->searchable()->sortable(),
                TextColumn::make('kategori')->label('Kategori')->badge()->sortable(),
                IconColumn::make('anonim')->label('Anonim')->boolean(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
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
            'index' => ListBkKonsultasis::route('/'),
            'edit' => EditBkKonsultasi::route('/{record}/edit'),
        ];
    }
}
