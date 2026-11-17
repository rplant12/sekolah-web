<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'nama_sekolah',
        'badge_kota',
        'hero_badge',
        'hero_background', // <-- Tambahkan ini
        'hero_deskripsi',
        'stat_siswa',
        'stat_guru',
        'stat_jurusan',
        'stat_rombel',
        'brosur_ppdb',
        'nama_kepsek',
        'foto_kepsek',
        'sambutan_kepsek',
        'sejarah',
        'visi',
        'misi',
        'logo',
        'telepon',
        'email',
        'alamat',
        'jam_operasional',
        'facebook',
        'instagram',
        'youtube',
    ];
}