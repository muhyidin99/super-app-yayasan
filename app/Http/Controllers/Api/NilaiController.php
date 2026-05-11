<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Nilai::with(['siswa', 'mapel', 'kelas', 'guru']);
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }
        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'nilai_pengetahuan' => 'nullable|numeric|between:0,100',
            'nilai_keterampilan' => 'nullable|numeric|between:0,100',
            'catatan' => 'nullable|string',
        ]);

        if (isset($validated['nilai_pengetahuan']) || isset($validated['nilai_keterampilan'])) {
            $p = $validated['nilai_pengetahuan'] ?? 0;
            $k = $validated['nilai_keterampilan'] ?? 0;
            $validated['nilai_akhir'] = round(($p + $k) / 2, 2);
        }

        $nilai = Nilai::updateOrCreate(
            [
                'siswa_id' => $validated['siswa_id'],
                'mapel_id' => $validated['mapel_id'],
                'kelas_id' => $validated['kelas_id'],
                'tahun_ajaran_id' => $validated['tahun_ajaran_id'],
            ],
            $validated
        );

        return response()->json($nilai->load(['siswa', 'mapel', 'guru']), 201);
    }

    public function show(Nilai $nilai): JsonResponse
    {
        return response()->json($nilai->load(['siswa', 'mapel', 'kelas', 'guru']));
    }

    public function destroy(Nilai $nilai): JsonResponse
    {
        $nilai->delete();

        return response()->json(null, 204);
    }

    public function rapor(Request $request): JsonResponse
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        $nilai = Nilai::with('mapel')
            ->where('siswa_id', $request->siswa_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->get();

        return response()->json([
            'siswa_id' => $request->siswa_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'total_mapel' => $nilai->count(),
            'rata_rata' => round($nilai->avg('nilai_akhir'), 2),
            'nilai' => $nilai,
        ]);
    }
}
