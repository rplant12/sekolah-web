<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbPendaftar extends Model
{
    protected $table = 'ppdb_pendaftar';

    protected $fillable = ['no_pendaftaran', 'ppdb_gelombang_id', 'nama', 'nisn', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'asal_sekolah', 'pilihan_jurusan', 'no_wa', 'email', 'alamat', 'nama_ortu', 'status', 'catatan'];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    /** Contoh: PPDB-2027-0001 (urut per tahun berjalan). */
    public static function buatNomor(): string
    {
        $tahun = now()->format('Y');
        $urut = static::whereYear('created_at', $tahun)->count() + 1;

        do {
            $no = sprintf('PPDB-%s-%04d', $tahun, $urut++);
        } while (static::where('no_pendaftaran', $no)->exists());

        return $no;
    }

    public function gelombang()
    {
        return $this->belongsTo(PpdbGelombang::class, 'ppdb_gelombang_id');
    }
}
