<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    protected $fillable = ['nama', 'poin', 'kategori', 'tingkat', 'deskripsi'];

    public function poinSiswa()
    {
        return $this->morphMany(PoinSiswa::class, 'ref');
    }
}
