<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbGelombang extends Model
{
    protected $table = 'ppdb_gelombang';

    protected $fillable = ['nama', 'tahun_ajaran', 'tanggal_mulai', 'tanggal_selesai', 'kuota', 'keterangan', 'aktif'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'aktif' => 'boolean',
        ];
    }
}
