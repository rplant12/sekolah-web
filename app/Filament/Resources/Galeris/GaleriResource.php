<?php

namespace App\Filament\Resources\Galeris;

use App\Filament\Resources\Galeris\Pages\CreateGaleri;
use App\Filament\Resources\Galeris\Pages\EditGaleri;
use App\Filament\Resources\Galeris\Pages\ListGaleris;
use App\Models\Galeri;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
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

class GaleriResource extends Resource
{
    protected static ?string $model = Galeri::class;

    protected static ?string $slug = 'galeri';

    protected static ?string $modelLabel = 'Galeri Foto';

    protected static ?string $pluralModelLabel = 'Galeri Foto';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')
                ->label('Judul Dokumentasi')
                ->required()
                ->columnSpanFull(),
            TextInput::make('kategori')
                ->label('Kategori Kegiatan')
                ->placeholder('Contoh: Praktikum / Ekstrakurikuler / Lomba')
                ->default('Kegiatan Siswa')
                ->required(),
            DatePicker::make('tanggal')
                ->label('Tanggal Kegiatan')
                ->default(now())
                ->required(),
            FileUpload::make('foto')
                ->label('Foto Sampul (tampil di card)')
                ->image()
                ->disk('public')
                ->directory('galeri')
                ->columnSpanFull(),
            FileUpload::make('foto_album')
                ->label('Foto Tambahan (boleh banyak, tampil sebagai slide pop-up)')
                ->helperText('Pilih beberapa foto sekaligus. Urutan bisa digeser.')
                ->image()
                ->multiple()
                ->reorderable()
                ->appendFiles()
                ->maxFiles(30)
                ->disk('public')
                ->directory('galeri')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn () => asset('img/default/placeholder.svg')),
                TextColumn::make('judul')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('kategori')
                    ->badge(),
                TextColumn::make('foto_album')
                    ->label('Jml Foto')
                    ->state(fn ($record) => count($record->semuaFotoUrl()))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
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
            'index' => ListGaleris::route('/'),
            'create' => CreateGaleri::route('/create'),
            'edit' => EditGaleri::route('/{record}/edit'),
        ];
    }
}
