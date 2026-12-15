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
        'tiktok',
        'whatsapp',
        'hubinmas',
        'tahun_berdiri',
        'akreditasi',
        'tahun_ppdb',
        'peta_embed',
    ];

    /** Nomor WhatsApp dalam format internasional (62xxx), atau null jika belum diisi. */
    public function waNomor(): ?string
    {
        $n = preg_replace('/\D+/', '', (string) ($this->whatsapp ?: $this->hubinmas));

        if ($n === '') {
            return null;
        }

        if (str_starts_with($n, '0')) {
            return '62' . substr($n, 1);
        }

        return str_starts_with($n, '8') ? '62' . $n : $n;
    }

    /** Tautan wa.me yang langsung membuka chat dengan teks pembuka sudah terisi. */
    public function waUrl(?string $pesan = null): ?string
    {
        $nomor = $this->waNomor();

        if (! $nomor) {
            return null;
        }

        $pesan ??= "Assalamu'alaikum, saya ingin bertanya mengenai informasi di " . ($this->nama_sekolah ?: 'sekolah') . '.';

        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
    }
}
