<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Siswa::with('kelasSiswa.kelas.jurusan');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$s}%")->orWhere('nis', 'like', "%{$s}%")->orWhere('nisn', 'like', "%{$s}%"));
        }
        if ($request->filled('kelas_id')) {
            $query->whereHas('kelasSiswa', fn ($q) => $q->where('kelas_id', $request->kelas_id));
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:siswa,nis',
            'nisn' => 'nullable|string|unique:siswa,nisn',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'nullable|string',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'email' => 'nullable|email',
            'nama_ayah' => 'nullable|string',
            'nama_ibu' => 'nullable|string',
            'pekerjaan_ayah' => 'nullable|string',
            'pekerjaan_ibu' => 'nullable|string',
            'alamat_orangtua' => 'nullable|string',
            'no_telp_orangtua' => 'nullable|string',
            'foto' => 'nullable|string',
        ]);
        $siswa = Siswa::create($validated);

        return response()->json($siswa, 201);
    }

    public function show(Siswa $siswa): JsonResponse
    {
        return response()->json($siswa->load('kelasSiswa.kelas', 'presensi', 'nilai.mapel'));
    }

    public function update(Request $request, Siswa $siswa): JsonResponse
    {
        $validated = $request->validate([
            'nis' => 'string|unique:siswa,nis,'.$siswa->id,
            'nisn' => 'nullable|string|unique:siswa,nisn,'.$siswa->id,
            'nama' => 'string|max:255',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'in:L,P',
            'agama' => 'nullable|string',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'email' => 'nullable|email',
            'nama_ayah' => 'nullable|string',
            'nama_ibu' => 'nullable|string',
            'pekerjaan_ayah' => 'nullable|string',
            'pekerjaan_ibu' => 'nullable|string',
            'alamat_orangtua' => 'nullable|string',
            'no_telp_orangtua' => 'nullable|string',
            'foto' => 'nullable|string',
            'status' => 'in:aktif,alumni,keluar,mutasi',
        ]);
        $siswa->update($validated);

        return response()->json($siswa);
    }

    public function destroy(Siswa $siswa): JsonResponse
    {
        $siswa->delete();

        return response()->json(null, 204);
    }
}
