<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PklMitra extends Model
{
    protected $table = 'pkl_mitra';

    protected $fillable = ['nama_mitra', 'bidang', 'deskripsi', 'jurusan', 'lokasi', 'kuota', 'logo'];
}
