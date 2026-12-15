<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramJepang extends Model
{
    protected $table = 'program_jepang';

    protected $fillable = ['judul', 'deskripsi_hero', 'durasi', 'jurusan_terbuka', 'gaji', 'lokasi', 'tentang', 'tujuan', 'persyaratan', 'pelatihan', 'tahapan', 'perusahaan_tujuan', 'faq', 'whatsapp'];

    /** Ubah teks multi-baris menjadi array poin. */
    public function baris(string $kolom): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->{$kolom}))));
    }

    /** FAQ dengan format per baris "Pertanyaan | Jawaban". */
    public function faqItems(): array
    {
        return array_map(function ($line) {
            [$q, $a] = array_pad(explode('|', $line, 2), 2, '');

            return ['q' => trim($q), 'a' => trim($a)];
        }, $this->baris('faq'));
    }
}
