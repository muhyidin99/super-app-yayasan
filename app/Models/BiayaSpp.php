<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaSpp extends Model
{
    protected $table = 'biaya_spp';

    protected $fillable = ['tingkat', 'tahun_ajaran_id', 'jumlah'];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
        ];
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranSpp::class);
    }
}
