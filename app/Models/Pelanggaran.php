<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $table = 'pelanggaran';

    protected $fillable = ['nama', 'poin', 'kategori', 'deskripsi'];

    public function poinSiswa()
    {
        return $this->morphMany(PoinSiswa::class, 'ref');
    }
}
