<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AkunSiswa extends Model
{
    protected $table = 'akun_siswa';

    protected $guarded = ['id'];

    protected $casts = [
        'password' => 'hashed',
        'diaktifkan_at' => 'datetime',
        'login_terakhir_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}