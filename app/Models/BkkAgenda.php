<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkkAgenda extends Model
{
    protected $table = 'bkk_agenda';

    protected $fillable = ['judul', 'tanggal', 'tempat', 'keterangan'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
