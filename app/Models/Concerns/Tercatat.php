<?php

namespace App\Models\Concerns;

use App\Models\LogAktivitas;

trait Tercatat
{
    protected static function bootTercatat(): void
    {
        foreach (['created' => 'tambah', 'updated' => 'ubah', 'deleted' => 'hapus'] as $event => $aksi) {
            static::$event(fn ($m) => auth('web')->check() && LogAktivitas::create([
                'user_id' => auth('web')->id(), 'aksi' => $aksi, 'nama_tabel' => $m->getTable(), 'data_id' => $m->id,
                'detail' => $aksi === 'ubah' ? $m->getChanges() : $m->attributesToArray(),
            ]));
        }
    }
}
