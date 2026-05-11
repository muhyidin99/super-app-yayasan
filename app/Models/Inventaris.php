<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    protected $table = 'inventaris';

    protected $fillable = [
        'kode_barang', 'nama', 'kategori', 'kondisi',
        'lokasi', 'jumlah', 'harga', 'tanggal_pengadaan',
        'sumber_dana', 'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'tanggal_pengadaan' => 'date',
        ];
    }
}
