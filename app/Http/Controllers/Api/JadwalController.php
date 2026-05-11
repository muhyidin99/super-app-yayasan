<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Jadwal::with(['guru', 'mapel', 'kelas.jurusan']);
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        return response()->json($query->orderBy('jam_mulai')->paginate($request->per_page ?? 50));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        return response()->json(Jadwal::create($validated)->load(['guru', 'mapel', 'kelas']), 201);
    }

    public function show(Jadwal $jadwal): JsonResponse
    {
        return response()->json($jadwal->load(['guru', 'mapel', 'kelas.jurusan']));
    }

    public function update(Request $request, Jadwal $jadwal): JsonResponse
    {
        $validated = $request->validate([
            'guru_id' => 'exists:guru,id',
            'mapel_id' => 'exists:mata_pelajaran,id',
            'kelas_id' => 'exists:kelas,id',
            'hari' => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'date_format:H:i',
            'jam_selesai' => 'date_format:H:i|after:jam_mulai',
        ]);
        $jadwal->update($validated);

        return response()->json($jadwal->load(['guru', 'mapel', 'kelas']));
    }

    public function destroy(Jadwal $jadwal): JsonResponse
    {
        $jadwal->delete();

        return response()->json(null, 204);
    }
}
