<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkKonselor extends Model
{
    protected $table = 'bk_konselor';

    protected $fillable = ['nama', 'jabatan', 'foto', 'urutan'];
}
