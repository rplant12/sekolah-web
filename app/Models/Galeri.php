<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'foto',
        'foto_album',
        'kategori',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'foto_album' => 'array',
            'tanggal' => 'date',
        ];
    }

    /**
     * URL semua foto card ini: foto sampul lebih dulu, lalu foto tambahan.
     *
     * @return array<int, string>
     */
    public function semuaFotoUrl(): array
    {
        $paths = array_values(array_unique(array_filter(array_merge(
            [$this->foto],
            (array) $this->foto_album,
        ))));

        return array_map(fn ($p) => asset('storage/' . $p), $paths);
    }
}
