<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';

    protected $fillable = [
        'nama_jurusan',
        'singkatan',
        'slug',
        'deskripsi',
        'deskripsi_lengkap',
        'kompetensi',
        'prospek_karier',
        'materi',
        'fasilitas_praktik',
        'logo',
        'urutan',
    ];

    protected $casts = [
        'kompetensi' => 'array',
        'prospek_karier' => 'array',
        'materi' => 'array',
    ];

    /** Daftar kompetensi/kurikulum yang sudah dinormalisasi jadi array string. */
    public function kompetensiList(): array
    {
        return $this->normalizeList($this->kompetensi);
    }

    /** Daftar materi pembelajaran pokok. */
    public function materiList(): array
    {
        return $this->normalizeList($this->materi);
    }

    /** Daftar prospek karier yang sudah dinormalisasi jadi array string. */
    public function prospekKarierList(): array
    {
        return $this->normalizeList($this->prospek_karier);
    }

    /**
     * Repeater Filament menyimpan tiap poin sebagai array asosiatif,
     * sedangkan data lama bisa berupa string biasa. Samakan keduanya.
     */
    private function normalizeList($value): array
    {
        $items = is_array($value) ? $value : [];
        $result = [];

        foreach ($items as $item) {
            if (is_array($item)) {
                $item = reset($item);
            }

            $item = trim((string) $item);

            if ($item !== '') {
                $result[] = $item;
            }
        }

        return $result;
    }
}
