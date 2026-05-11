<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InventarisController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\KeuanganController;
use App\Http\Controllers\Api\MasterController;
use App\Http\Controllers\Api\NilaiController;
use App\Http\Controllers\Api\PengumumanController;
use App\Http\Controllers\Api\PerpustakaanController;
use App\Http\Controllers\Api\PoinController;
use App\Http\Controllers\Api\PresensiController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public
Route::post('/login', [AuthController::class, 'login']);

// Authenticated
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Master Data
    Route::get('/master/guru', [MasterController::class, 'indexGuru']);
    Route::post('/master/guru', [MasterController::class, 'storeGuru'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/master/guru/{guru}', [MasterController::class, 'showGuru']);
    Route::put('/master/guru/{guru}', [MasterController::class, 'updateGuru'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/master/guru/{guru}', [MasterController::class, 'destroyGuru'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/master/jurusan', [MasterController::class, 'indexJurusan']);
    Route::post('/master/jurusan', [MasterController::class, 'storeJurusan'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/master/jurusan/{jurusan}', [MasterController::class, 'updateJurusan'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/master/jurusan/{jurusan}', [MasterController::class, 'destroyJurusan'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/master/tahun-ajaran', [MasterController::class, 'indexTahunAjaran']);
    Route::post('/master/tahun-ajaran', [MasterController::class, 'storeTahunAjaran'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/master/tahun-ajaran/{tahun_ajaran}', [MasterController::class, 'updateTahunAjaran'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/master/kelas', [MasterController::class, 'indexKelas']);
    Route::post('/master/kelas', [MasterController::class, 'storeKelas'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/master/kelas/{kelas}', [MasterController::class, 'updateKelas'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/master/kelas/{kelas}', [MasterController::class, 'destroyKelas'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/master/mapel', [MasterController::class, 'indexMapel']);
    Route::post('/master/mapel', [MasterController::class, 'storeMapel'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/master/mapel/{mata_pelajaran}', [MasterController::class, 'updateMapel'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/master/mapel/{mata_pelajaran}', [MasterController::class, 'destroyMapel'])->middleware('role:superadmin,admin_yayasan');

    // Siswa
    Route::get('/siswa', [SiswaController::class, 'index']);
    Route::post('/siswa', [SiswaController::class, 'store'])->middleware('role:superadmin,admin_yayasan,operator');
    Route::get('/siswa/{siswa}', [SiswaController::class, 'show']);
    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->middleware('role:superadmin,admin_yayasan,operator');
    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->middleware('role:superadmin,admin_yayasan');

    // Presensi
    Route::get('/presensi', [PresensiController::class, 'index']);
    Route::post('/presensi', [PresensiController::class, 'store'])->middleware('role:superadmin,admin_yayasan,guru,wali_kelas');
    Route::post('/presensi/batch', [PresensiController::class, 'storeBatch'])->middleware('role:superadmin,admin_yayasan,guru,wali_kelas');
    Route::get('/presensi/{presensi}', [PresensiController::class, 'show']);
    Route::put('/presensi/{presensi}', [PresensiController::class, 'update'])->middleware('role:superadmin,admin_yayasan,guru,wali_kelas');
    Route::delete('/presensi/{presensi}', [PresensiController::class, 'destroy'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/presensi/rekap', [PresensiController::class, 'rekap']);

    // Keuangan
    Route::get('/keuangan/biaya-spp', [KeuanganController::class, 'indexBiayaSpp']);
    Route::post('/keuangan/biaya-spp', [KeuanganController::class, 'storeBiayaSpp'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/keuangan/biaya-spp/{biayaSpp}', [KeuanganController::class, 'updateBiayaSpp'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/keuangan/biaya-spp/{biayaSpp}', [KeuanganController::class, 'destroyBiayaSpp'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/keuangan/pembayaran', [KeuanganController::class, 'indexPembayaran']);
    Route::post('/keuangan/pembayaran', [KeuanganController::class, 'storePembayaran'])->middleware('role:superadmin,admin_yayasan,operator');
    Route::delete('/keuangan/pembayaran/{pembayaranSpp}', [KeuanganController::class, 'destroyPembayaran'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/keuangan/kas', [KeuanganController::class, 'indexKas']);
    Route::post('/keuangan/kas', [KeuanganController::class, 'storeKas'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/keuangan/kas/{kas}', [KeuanganController::class, 'destroyKas'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/keuangan/kas/rekap', [KeuanganController::class, 'rekapKas']);

    // Nilai / E-Rapor
    Route::get('/nilai', [NilaiController::class, 'index']);
    Route::post('/nilai', [NilaiController::class, 'store'])->middleware('role:superadmin,admin_yayasan,guru');
    Route::get('/nilai/{nilai}', [NilaiController::class, 'show']);
    Route::delete('/nilai/{nilai}', [NilaiController::class, 'destroy'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/nilai/rapor/{siswa}', [NilaiController::class, 'rapor']);

    // Poin Kedisiplinan & Prestasi
    Route::get('/poin/pelanggaran', [PoinController::class, 'indexPelanggaran']);
    Route::post('/poin/pelanggaran', [PoinController::class, 'storePelanggaran'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/poin/pelanggaran/{pelanggaran}', [PoinController::class, 'updatePelanggaran'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/poin/pelanggaran/{pelanggaran}', [PoinController::class, 'destroyPelanggaran'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/poin/prestasi', [PoinController::class, 'indexPrestasi']);
    Route::post('/poin/prestasi', [PoinController::class, 'storePrestasi'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/poin/prestasi/{prestasi}', [PoinController::class, 'updatePrestasi'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/poin/prestasi/{prestasi}', [PoinController::class, 'destroyPrestasi'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/poin/siswa', [PoinController::class, 'indexPoin']);
    Route::post('/poin/siswa', [PoinController::class, 'storePoin'])->middleware('role:superadmin,admin_yayasan,guru,bk');
    Route::delete('/poin/siswa/{poinSiswa}', [PoinController::class, 'destroyPoin'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/poin/rekap', [PoinController::class, 'rekapSiswa']);

    // Inventaris
    Route::get('/inventaris', [InventarisController::class, 'index']);
    Route::post('/inventaris', [InventarisController::class, 'store'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/inventaris/{inventari}', [InventarisController::class, 'show']);
    Route::put('/inventaris/{inventari}', [InventarisController::class, 'update'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/inventaris/{inventari}', [InventarisController::class, 'destroy'])->middleware('role:superadmin,admin_yayasan');

    // Jadwal
    Route::get('/jadwal', [JadwalController::class, 'index']);
    Route::post('/jadwal', [JadwalController::class, 'store'])->middleware('role:superadmin,admin_yayasan');
    Route::get('/jadwal/{jadwal}', [JadwalController::class, 'show']);
    Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->middleware('role:superadmin,admin_yayasan');

    // Perpustakaan
    Route::get('/perpustakaan/buku', [PerpustakaanController::class, 'indexBuku']);
    Route::post('/perpustakaan/buku', [PerpustakaanController::class, 'storeBuku'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/perpustakaan/buku/{buku}', [PerpustakaanController::class, 'updateBuku'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/perpustakaan/buku/{buku}', [PerpustakaanController::class, 'destroyBuku'])->middleware('role:superadmin,admin_yayasan');

    Route::get('/perpustakaan/peminjaman', [PerpustakaanController::class, 'indexPeminjaman']);
    Route::post('/perpustakaan/peminjaman', [PerpustakaanController::class, 'storePeminjaman'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/perpustakaan/peminjaman/{peminjaman}/kembali', [PerpustakaanController::class, 'pengembalian'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/perpustakaan/peminjaman/{peminjaman}', [PerpustakaanController::class, 'destroyPeminjaman'])->middleware('role:superadmin,admin_yayasan');

    // Pengumuman
    Route::get('/pengumuman', [PengumumanController::class, 'index']);
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->middleware('role:superadmin,admin_yayasan,kepala_sekolah');
    Route::get('/pengumuman/{pengumuman}', [PengumumanController::class, 'show']);
    Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->middleware('role:superadmin,admin_yayasan,kepala_sekolah');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->middleware('role:superadmin,admin_yayasan');

    // RBAC
    Route::get('/roles', [RoleController::class, 'index'])->middleware('role:superadmin,admin_yayasan');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('role:superadmin');
    Route::get('/roles/{role}', [RoleController::class, 'show'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('role:superadmin');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('role:superadmin');
    Route::get('/permissions', [RoleController::class, 'permissions'])->middleware('role:superadmin,admin_yayasan');

    // User Management
    Route::get('/users', [MasterController::class, 'indexUser'])->middleware('role:superadmin,admin_yayasan');
    Route::post('/users', [MasterController::class, 'storeUser'])->middleware('role:superadmin,admin_yayasan');
    Route::put('/users/{user}', [MasterController::class, 'updateUser'])->middleware('role:superadmin,admin_yayasan');
    Route::delete('/users/{user}', [MasterController::class, 'destroyUser'])->middleware('role:superadmin');
});
