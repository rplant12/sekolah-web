<?php

namespace App\Filament\Resources\ProgramJepangs;

use App\Filament\Resources\ProgramJepangs\Pages\EditProgramJepang;
use App\Filament\Resources\ProgramJepangs\Pages\ListProgramJepangs;
use App\Filament\Resources\ProgramJepangs\Pages\CreateProgramJepang;
use App\Models\ProgramJepang;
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

class ProgramJepangResource extends Resource
{
    protected static ?string $model = ProgramJepang::class;

    protected static ?string $modelLabel = 'Program Jepang';

    protected static ?string $pluralModelLabel = 'Program Jepang';

    protected static ?string $slug = 'program-jepang';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAsiaAustralia;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('judul')->label('Judul')->required()->maxLength(255),
                Textarea::make('deskripsi_hero')->label('Deskripsi Hero')->rows(4)->columnSpanFull(),
                TextInput::make('durasi')->label('Durasi')->maxLength(255),
                TextInput::make('jurusan_terbuka')->label('Jurusan Terbuka')->maxLength(255),
                TextInput::make('gaji')->label('Gaji')->maxLength(255),
                TextInput::make('lokasi')->label('Lokasi')->maxLength(255),
                Textarea::make('tentang')->label('Tentang')->rows(4)->columnSpanFull(),
                Textarea::make('tujuan')->label('Tujuan & Manfaat (satu poin per baris)')->rows(4)->columnSpanFull(),
                Textarea::make('persyaratan')->label('Persyaratan (satu poin per baris)')->rows(4)->columnSpanFull(),
                Textarea::make('pelatihan')->label('Pelatihan')->rows(4)->columnSpanFull(),
                Textarea::make('tahapan')->label('Tahapan seleksi (satu tahap per baris)')->rows(4)->columnSpanFull(),
                Textarea::make('perusahaan_tujuan')->label('Perusahaan Tujuan')->rows(4)->columnSpanFull(),
                Textarea::make('faq')->label('FAQ (format per baris: Pertanyaan | Jawaban)')->rows(4)->columnSpanFull(),
                TextInput::make('whatsapp')->label('Nomor WhatsApp (628xxx)')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->label('Judul')->searchable()->sortable(),
                TextColumn::make('durasi')->label('Durasi')->searchable()->sortable(),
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
            'index' => ListProgramJepangs::route('/'),
            'create' => CreateProgramJepang::route('/create'),
            'edit' => EditProgramJepang::route('/{record}/edit'),
        ];
    }
}
