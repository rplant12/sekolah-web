<?php

namespace App\Filament\Resources\Jurusans;

use App\Filament\Resources\Jurusans\Pages\CreateJurusan;
use App\Filament\Resources\Jurusans\Pages\EditJurusan;
use App\Filament\Resources\Jurusans\Pages\ListJurusans;
use App\Models\Jurusan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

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
                ->maxLength(10)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, $set, $get) {
                    if (! $get('slug')) {
                        $set('slug', Str::slug($state));
                    }
                }),
            TextInput::make('slug')
                ->label('Slug URL')
                ->helperText('Alamat halaman detail: /jurusan/slug-ini (contoh: rpl, tjkt, dkv, pspt)')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))
                ->unique(ignoreRecord: true),
            Textarea::make('deskripsi')
                ->label('Ringkasan Jurusan')
                ->required()
                ->columnSpanFull(),
            RichEditor::make('deskripsi_lengkap')
                ->label('Deskripsi Lengkap')
                ->helperText('Ditampilkan di halaman detail jurusan.')
                ->required()
                ->columnSpanFull(),
            Repeater::make('kompetensi')
                ->label('Kompetensi / Kurikulum')
                ->helperText('Daftar poin kompetensi atau materi yang dipelajari siswa.')
                ->schema([
                    TextInput::make('poin')
                        ->label('Poin Kompetensi')
                        ->required(),
                ])
                ->addActionLabel('Tambah Poin')
                ->defaultItems(1)
                ->reorderable()
                ->columnSpanFull(),
            Repeater::make('prospek_karier')
                ->label('Prospek Karier')
                ->helperText('Daftar pilihan karier atau profesi lulusan.')
                ->schema([
                    TextInput::make('poin')
                        ->label('Poin Prospek Karier')
                        ->required(),
                ])
                ->addActionLabel('Tambah Poin')
                ->defaultItems(1)
                ->reorderable()
                ->columnSpanFull(),
            Repeater::make('materi')
                ->label('Materi Pembelajaran Pokok')
                ->helperText('Mata pelajaran inti jurusan, singkat saja (contoh: Pemrograman Web). Tampil di kartu Akademik dan halaman detail.')
                ->schema([
                    TextInput::make('poin')
                        ->label('Nama Materi')
                        ->required(),
                ])
                ->addActionLabel('Tambah Materi')
                ->reorderable()
                ->columnSpanFull(),
            Textarea::make('fasilitas_praktik')
                ->label('Fasilitas Praktik & Laboratorium')
                ->helperText('Ditampilkan di halaman detail jurusan.')
                ->rows(3)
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
                TextColumn::make('slug')
                    ->label('Slug URL')
                    ->searchable()
                    ->toggleable(),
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
