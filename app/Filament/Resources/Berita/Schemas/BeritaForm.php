<?php

namespace App\Filament\Resources\Berita\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->label('Judul Berita')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
                Select::make('kategori')
                    ->options(['Kegiatan' => 'Kegiatan', 'Akademik' => 'Akademik', 'Prestasi' => 'Prestasi', 'Pengumuman' => 'Pengumuman'])
                    ->default('Kegiatan')
                    ->required(),
                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->unique(ignoreRecord: true),
                Textarea::make('ringkasan')
                    ->label('Ringkasan Singkat')
                    ->required()
                    ->columnSpanFull(),
                RichEditor::make('isi')
                    ->label('Isi Berita Lengkap')
                    ->columnSpanFull(),

                // Kolom Gambar yang ramah untuk Screenshot Windows & semua tipe foto
                FileUpload::make('gambar')
                    ->label('Foto Berita')
                    ->disk('public')
                    ->directory('berita')
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/gif'])
                    ->helperText('Mendukung file PNG, JPG, JPEG, WEBP (termasuk hasil screenshot)'),

                TextInput::make('url_sumber')
                    ->label('URL Sumber')
                    ->url()
                    ->helperText('Untuk video YouTube, tempel tautan youtube.com/watch?v=... atau youtu.be/... lalu pilih Tipe Publikasi = Link. Video akan diputar otomatis di halaman berita dan thumbnail YouTube dipakai bila gambar kosong.'),
                Select::make('tipe')
                    ->label('Tipe Publikasi')
                    ->options([
                        'manual' => 'Manual (Artikel Web)',
                        'link' => 'Link (Instagram / YouTube / Eksternal)',
                    ])
                    ->default('manual')
                    ->required(),
                DatePicker::make('tanggal')
                    ->label('Tanggal Berita')
                    ->required()
                    ->default(now()),
            ]);
    }
}
