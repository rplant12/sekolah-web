<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $guarded = ['id'];

    protected $casts = ["tanggal_lahir" => "date"];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function akun()
    {
        return $this->hasOne(AkunSiswa::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function poin()
    {
        return $this->hasMany(PoinSiswa::class);
    }

    public function perizinan()
    {
        return $this->hasMany(Perizinan::class);
    }

    public function keterlambatan()
    {
        return $this->hasMany(Keterlambatan::class);
    }

    public function resetAkun(): void
    {
        $this->akun()->updateOrCreate([], ['password' => null, 'diaktifkan_at' => null, 'kode_aktivasi' => strtoupper(\Illuminate\Support\Str::random(8))]);
        LogAktivitas::create(['user_id' => auth('web')->id(), 'aksi' => 'reset', 'nama_tabel' => 'akun_siswa', 'data_id' => $this->id]);
    }
}
