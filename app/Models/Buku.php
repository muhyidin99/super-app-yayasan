<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'judul', 'penulis', 'penerbit', 'isbn', 'tahun_terbit',
        'kategori', 'lokasi_rak', 'jumlah', 'jumlah_tersedia', 'deskripsi',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
