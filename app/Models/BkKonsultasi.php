<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkKonsultasi extends Model
{
    protected $table = 'bk_konsultasi';

    protected $fillable = ['kode', 'nama', 'kelas', 'kontak', 'kategori', 'pesan', 'anonim', 'status', 'balasan'];

    protected function casts(): array
    {
        return [
            'anonim' => 'boolean',
        ];
    }
}
