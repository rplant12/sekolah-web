<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraBkk extends Model
{
    protected $table = 'mitra_bkk';

    protected $fillable = [
        'nama_perusahaan', 'bidang_keahlian', 'deskripsi', 'warna_badge',
    ];
}