<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id',
        'guru_id', 'nilai_pengetahuan', 'nilai_keterampilan',
        'nilai_akhir', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_pengetahuan' => 'decimal:2',
            'nilai_keterampilan' => 'decimal:2',
            'nilai_akhir' => 'decimal:2',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
