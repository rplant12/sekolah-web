<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkLayanan extends Model
{
    protected $table = 'bk_layanan';

    protected $fillable = ['judul', 'kategori', 'deskripsi', 'urutan'];
}
