<?php

namespace App\Filament\Resources;

use App\Models\Perizinan;
use App\Models\Siswa;
use App\Models\Jurusan;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PerizinanResource extends Resource
{
    protected static ?string $model = Perizinan::class;
    protected static ?string $navigationLabel = 'Perizinan Siswa';
    protected static ?string $modelLabel = 'Perizinan Siswa';
    protected static ?string $pluralModelLabel = 'Perizinan Siswa';
    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan';
    protected static ?int $navigationSort = 4;

    public static function canCreate(): bool { return true; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Select::make('siswa_id')->label('Siswa')->relationship('siswa', 'nama_lengkap')->searchable(['nama_lengkap', 'nisn'])->required(), Select::make('jenis')->options(['sakit' => 'Sakit', 'keperluan' => 'Keperluan'])->required(), DatePicker::make('tanggal_mulai')->required(), DatePicker::make('tanggal_selesai')->required()->afterOrEqual('tanggal_mulai'), TextInput::make('keterangan')->maxLength(255), Select::make('status')->options(['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'])->required()]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')
            ->columns([TextColumn::make('siswa.nisn')->label('NISN')->searchable(), TextColumn::make('siswa.nama_lengkap')->label('Nama')->searchable(), TextColumn::make('siswa.kelas')->label('Kelas'), TextColumn::make('jenis'), TextColumn::make('tanggal_mulai'), TextColumn::make('tanggal_selesai'), TextColumn::make('status')])
            ->filters([SelectFilter::make('kelas')->options(fn () => Siswa::orderBy('kelas')->pluck('kelas', 'kelas')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'kelas', $v))),
                SelectFilter::make('jurusan')->options(fn () => Jurusan::pluck('singkatan', 'id')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'jurusan_id', $v)))])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => PerizinanResource\Kelola::route('/')];
    }
}
