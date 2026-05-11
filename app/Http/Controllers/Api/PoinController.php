<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggaran;
use App\Models\PoinSiswa;
use App\Models\Prestasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PoinController extends Controller
{
    // ── Pelanggaran ──
    public function indexPelanggaran(): JsonResponse
    {
        return response()->json(Pelanggaran::all());
    }

    public function storePelanggaran(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'poin' => 'required|integer|min:1',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
        ]);

        return response()->json(Pelanggaran::create($validated), 201);
    }

    public function updatePelanggaran(Request $request, Pelanggaran $pelanggaran): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'string',
            'poin' => 'integer|min:1',
            'kategori' => 'string',
            'deskripsi' => 'nullable|string',
        ]);
        $pelanggaran->update($validated);

        return response()->json($pelanggaran);
    }

    public function destroyPelanggaran(Pelanggaran $pelanggaran): JsonResponse
    {
        $pelanggaran->delete();

        return response()->json(null, 204);
    }

    // ── Prestasi ──
    public function indexPrestasi(): JsonResponse
    {
        return response()->json(Prestasi::all());
    }

    public function storePrestasi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'poin' => 'required|integer|min:1',
            'kategori' => 'required|string',
            'tingkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);

        return response()->json(Prestasi::create($validated), 201);
    }

    public function updatePrestasi(Request $request, Prestasi $prestasi): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'string',
            'poin' => 'integer|min:1',
            'kategori' => 'string',
            'tingkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);
        $prestasi->update($validated);

        return response()->json($prestasi);
    }

    public function destroyPrestasi(Prestasi $prestasi): JsonResponse
    {
        $prestasi->delete();

        return response()->json(null, 204);
    }

    // ── Poin Siswa ──
    public function indexPoin(Request $request): JsonResponse
    {
        $query = PoinSiswa::with(['siswa', 'ref', 'createdBy']);
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        return response()->json($query->latest()->paginate($request->per_page ?? 25));
    }

    public function storePoin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tipe' => 'required|in:prestasi,pelanggaran',
            'ref_id' => 'required|integer',
            'ref_type' => 'required|string',
            'poin' => 'required|integer',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
        ]);
        $validated['created_by'] = $request->user()->id;

        return response()->json(PoinSiswa::create($validated), 201);
    }

    public function destroyPoin(PoinSiswa $poinSiswa): JsonResponse
    {
        $poinSiswa->delete();

        return response()->json(null, 204);
    }

    public function rekapSiswa(Request $request): JsonResponse
    {
        $request->validate(['siswa_id' => 'required|exists:siswa,id']);

        $totalPrestasi = PoinSiswa::where('siswa_id', $request->siswa_id)->where('tipe', 'prestasi')->sum('poin');
        $totalPelanggaran = PoinSiswa::where('siswa_id', $request->siswa_id)->where('tipe', 'pelanggaran')->sum('poin');

        return response()->json([
            'siswa_id' => $request->siswa_id,
            'total_poin_prestasi' => $totalPrestasi,
            'total_poin_pelanggaran' => $totalPelanggaran,
            'skor_akhir' => $totalPrestasi - $totalPelanggaran,
        ]);
    }
}
