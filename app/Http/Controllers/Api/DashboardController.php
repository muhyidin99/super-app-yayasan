<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Inventaris;
use App\Models\Kas;
use App\Models\Kelas;
use App\Models\KelasSiswa;
use App\Models\PembayaranSpp;
use App\Models\Peminjaman;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $ta = TahunAjaran::where('is_active', true)->first();
        $taId = $ta?->id;

        $totalSiswa = Siswa::where('status', 'aktif')->count();
        $totalGuru = Guru::where('status', 'aktif')->count();
        $totalUser = User::count();
        $totalKelas = $taId ? Kelas::where('tahun_ajaran_id', $taId)->count() : 0;

        $siswaPerKelas = $taId
            ? KelasSiswa::where('tahun_ajaran_id', $taId)
                ->selectRaw('kelas_id, count(*) as total')
                ->groupBy('kelas_id')
                ->with('kelas')
                ->get()
            : [];

        $presensiHariIni = Presensi::whereDate('tanggal', today())->count();
        $sppBelumLapor = PembayaranSpp::where('status', 'kurang')->count();
        $bukuDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        $saldoKasMasuk = Kas::where('tipe', 'masuk')->sum('jumlah');
        $saldoKasKeluar = Kas::where('tipe', 'keluar')->sum('jumlah');

        return response()->json([
            'tahun_ajaran_aktif' => $ta,
            'ringkasan' => [
                'total_siswa' => $totalSiswa,
                'total_guru' => $totalGuru,
                'total_user' => $totalUser,
                'total_kelas' => $totalKelas,
            ],
            'akademik' => [
                'siswa_per_kelas' => $siswaPerKelas,
                'presensi_hari_ini' => $presensiHariIni,
            ],
            'keuangan' => [
                'saldo_kas' => $saldoKasMasuk - $saldoKasKeluar,
                'pemasukan' => $saldoKasMasuk,
                'pengeluaran' => $saldoKasKeluar,
                'spp_belum_lunas' => $sppBelumLapor,
            ],
            'operasional' => [
                'buku_dipinjam' => $bukuDipinjam,
                'inventaris' => Inventaris::count(),
            ],
        ]);
    }
}
