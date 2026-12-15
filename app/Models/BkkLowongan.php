<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkkLowongan extends Model
{
    protected $table = 'bkk_lowongan';

    protected $fillable = ['posisi', 'perusahaan', 'tipe', 'lokasi', 'deskripsi', 'batas_akhir', 'aktif'];

    protected function casts(): array
    {
        return [
            'batas_akhir' => 'date',
            'aktif' => 'boolean',
        ];
    }
}
