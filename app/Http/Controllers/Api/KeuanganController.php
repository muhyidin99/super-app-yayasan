<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BiayaSpp;
use App\Models\Kas;
use App\Models\PembayaranSpp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    // ── Biaya SPP ──
    public function indexBiayaSpp(): JsonResponse
    {
        return response()->json(BiayaSpp::with('tahunAjaran')->get());
    }

    public function storeBiayaSpp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tingkat' => 'required|string',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'jumlah' => 'required|numeric|min:0',
        ]);

        return response()->json(BiayaSpp::create($validated), 201);
    }

    public function updateBiayaSpp(Request $request, BiayaSpp $biayaSpp): JsonResponse
    {
        $validated = $request->validate([
            'tingkat' => 'string',
            'jumlah' => 'numeric|min:0',
        ]);
        $biayaSpp->update($validated);

        return response()->json($biayaSpp);
    }

    public function destroyBiayaSpp(BiayaSpp $biayaSpp): JsonResponse
    {
        $biayaSpp->delete();

        return response()->json(null, 204);
    }

    // ── Pembayaran SPP ──
    public function indexPembayaran(Request $request): JsonResponse
    {
        $query = PembayaranSpp::with(['siswa', 'biayaSpp']);
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function storePembayaran(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'biaya_spp_id' => 'required|exists:biaya_spp,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
            'jumlah' => 'required|numeric|min:0',
            'status' => 'in:lunas,kurang,batal',
            'tanggal_bayar' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);
        $validated['created_by'] = $request->user()->id;
        $validated['status'] ??= 'lunas';

        return response()->json(PembayaranSpp::create($validated), 201);
    }

    public function destroyPembayaran(PembayaranSpp $pembayaranSpp): JsonResponse
    {
        $pembayaranSpp->delete();

        return response()->json(null, 204);
    }

    // ── Kas ──
    public function indexKas(Request $request): JsonResponse
    {
        $query = Kas::query();
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        $query->latest('tanggal');

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function storeKas(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tipe' => 'required|in:masuk,keluar',
            'kategori' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|string',
        ]);
        $validated['created_by'] = $request->user()->id;

        return response()->json(Kas::create($validated), 201);
    }

    public function destroyKas(Kas $kas): JsonResponse
    {
        $kas->delete();

        return response()->json(null, 204);
    }

    public function rekapKas(Request $request): JsonResponse
    {
        $query = Kas::query();
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $masuk = (clone $query)->where('tipe', 'masuk')->sum('jumlah');
        $keluar = (clone $query)->where('tipe', 'keluar')->sum('jumlah');

        return response()->json([
            'total_masuk' => $masuk,
            'total_keluar' => $keluar,
            'saldo' => $masuk - $keluar,
            'periode' => [
                'dari' => $request->dari,
                'sampai' => $request->sampai,
            ],
        ]);
    }
}
