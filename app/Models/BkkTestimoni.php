<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkkTestimoni extends Model
{
    protected $table = 'bkk_testimoni';

    protected $fillable = ['nama', 'keterangan', 'kutipan'];
}
