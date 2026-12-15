<?php

namespace App\Filament\Resources\Pengaturans;

use App\Filament\Resources\Pengaturans\Pages\EditPengaturan;
use App\Filament\Resources\Pengaturans\Pages\ListPengaturans;
use App\Models\Pengaturan;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;

class PengaturanResource extends Resource
{
    protected static ?string $model = Pengaturan::class;

    protected static ?string $slug = 'pengaturan-situs';

    protected static ?string $modelLabel = 'Pengaturan Situs';

    protected static ?string $pluralModelLabel = 'Pengaturan Situs';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // --- 1. Identitas Sekolah & Logo ---
            FileUpload::make('logo')
                ->label('Logo Sekolah')
                ->image()
                ->disk('public')
                ->directory('pengaturan')
                ->columnSpanFull(),
            TextInput::make('nama_sekolah')
                ->label('Nama Sekolah')
                ->required(),
            TextInput::make('badge_kota')
                ->label('Badge Kota (contoh: Bogor)')
                ->required(),

            // --- 2. Teks Hero & Statistik Beranda ---
            TextInput::make('hero_badge')
                ->label('Badge Teks Atas Hero')
                ->columnSpanFull(),
            FileUpload::make('hero_background')
                ->label('Foto Background Hero Beranda')
                ->disk('public')
                ->directory('pengaturan')
                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/webp'])
                ->helperText('Upload foto gedung atau siswa untuk background atas beranda')
                ->columnSpanFull(),
            Textarea::make('hero_deskripsi')
                ->label('Deskripsi Singkat Hero di Beranda')
                ->rows(2)
                ->columnSpanFull(),
            TextInput::make('stat_siswa')
                ->label('Statistik Siswa Aktif')
                ->required(),
            TextInput::make('stat_guru')
                ->label('Statistik Guru & Tenaga Pendidik')
                ->required(),
            TextInput::make('stat_jurusan')
                ->label('Statistik Jumlah Jurusan')
                ->required(),
            TextInput::make('stat_rombel')
                ->label('Statistik Rombongan Belajar')
                ->required(),

            // --- 3. Sambutan & Profil ---
            TextInput::make('nama_kepsek')
                ->label('Nama Kepala Sekolah'),
            FileUpload::make('foto_kepsek')
                ->label('Foto Kepala Sekolah')
                ->image()
                ->disk('public')
                ->directory('pengaturan'),
            Textarea::make('sambutan_kepsek')
                ->label('Sambutan Kepala Sekolah')
                ->rows(3)
                ->columnSpanFull(),
            Textarea::make('sejarah')
                ->label('Sejarah Sekolah')
                ->rows(3)
                ->columnSpanFull(),
            Textarea::make('visi')
                ->label('Visi Sekolah')
                ->rows(2)
                ->columnSpanFull(),
            Textarea::make('misi')
                ->label('Misi Sekolah')
                ->rows(4)
                ->columnSpanFull(),

            // --- 4. Brosur PPDB ---
            FileUpload::make('brosur_ppdb')
                ->label('File Brosur PPDB (PDF atau Gambar)')
                ->disk('public')
                ->directory('dokumen')
                ->columnSpanFull(),

            // --- 5. Kontak & Sosmed ---
            TextInput::make('telepon')
                ->label('Nomor Telepon'),
            TextInput::make('email')
                ->label('Email'),
            TextInput::make('alamat')
                ->label('Alamat Lengkap')
                ->columnSpanFull(),
            TextInput::make('jam_operasional')
                ->label('Jam Operasional')
                ->columnSpanFull(),
            TextInput::make('facebook')
                ->label('Link URL Facebook')
                ->url(),
            TextInput::make('instagram')
                ->label('Link URL Instagram')
                ->url(),
            TextInput::make('youtube')
                ->label('Link URL YouTube')
                ->url(),
            TextInput::make('tiktok')->label('Link URL TikTok')->url(),
            TextInput::make('whatsapp')->label('WhatsApp Panitia (format 628xxx)'),
            TextInput::make('hubinmas')->label('Nomor Hubinmas'),
            TextInput::make('tahun_berdiri')->label('Tahun Berdiri')->maxLength(4),
            TextInput::make('akreditasi')->label('Akreditasi (mis. A)')->maxLength(20),
            TextInput::make('tahun_ppdb')->label('Tahun Ajaran PPDB (mis. 2027/2028)')->maxLength(20),
            Textarea::make('peta_embed')->label('Kode Embed Google Maps (iframe)')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(fn () => asset('img/default/logo.svg')),
                TextColumn::make('nama_sekolah')
                    ->label('Nama Sekolah'),
                TextColumn::make('nama_kepsek')
                    ->label('Kepala Sekolah'),
                TextColumn::make('telepon')
                    ->label('Telepon'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPengaturans::route('/'),
            'edit' => EditPengaturan::route('/{record}/edit'),
        ];
    }
}
