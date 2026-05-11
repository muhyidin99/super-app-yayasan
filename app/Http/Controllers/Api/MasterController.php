<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    // ── Guru ──
    public function indexGuru(Request $request): JsonResponse
    {
        $query = Guru::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$s}%")->orWhere('nip', 'like', "%{$s}%"));
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function storeGuru(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|unique:guru,nip',
            'nuptk' => 'nullable|string',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'nullable|string',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'email' => 'nullable|email',
            'pendidikan_terakhir' => 'nullable|string',
            'bidang_studi' => 'nullable|string',
        ]);

        return response()->json(Guru::create($validated), 201);
    }

    public function showGuru(Guru $guru): JsonResponse
    {
        return response()->json($guru->load('jadwal.mapel'));
    }

    public function updateGuru(Request $request, Guru $guru): JsonResponse
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|unique:guru,nip,'.$guru->id,
            'nuptk' => 'nullable|string',
            'nama' => 'string|max:255',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'in:L,P',
            'agama' => 'nullable|string',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string',
            'email' => 'nullable|email',
            'pendidikan_terakhir' => 'nullable|string',
            'bidang_studi' => 'nullable|string',
            'status' => 'in:aktif,nonaktif,mutasi',
        ]);
        $guru->update($validated);

        return response()->json($guru);
    }

    public function destroyGuru(Guru $guru): JsonResponse
    {
        $guru->delete();

        return response()->json(null, 204);
    }

    // ── Jurusan ──
    public function indexJurusan(): JsonResponse
    {
        return response()->json(Jurusan::with('kelas')->get());
    }

    public function storeJurusan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:jurusan,kode',
            'nama' => 'required|string',
        ]);

        return response()->json(Jurusan::create($validated), 201);
    }

    public function updateJurusan(Request $request, Jurusan $jurusan): JsonResponse
    {
        $validated = $request->validate([
            'kode' => 'string|unique:jurusan,kode,'.$jurusan->id,
            'nama' => 'string',
        ]);
        $jurusan->update($validated);

        return response()->json($jurusan);
    }

    public function destroyJurusan(Jurusan $jurusan): JsonResponse
    {
        $jurusan->delete();

        return response()->json(null, 204);
    }

    // ── Tahun Ajaran ──
    public function indexTahunAjaran(): JsonResponse
    {
        return response()->json(TahunAjaran::latest()->get());
    }

    public function storeTahunAjaran(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:tahun_ajaran,nama',
            'semester' => 'required|in:Ganjil,Genap',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active'] ?? false) {
            TahunAjaran::where('is_active', true)->update(['is_active' => false]);
        }

        return response()->json(TahunAjaran::create($validated), 201);
    }

    public function updateTahunAjaran(Request $request, TahunAjaran $tahunAjaran): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'string|unique:tahun_ajaran,nama,'.$tahunAjaran->id,
            'semester' => 'in:Ganjil,Genap',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active'] ?? false) {
            TahunAjaran::where('is_active', true)->update(['is_active' => false]);
        }

        $tahunAjaran->update($validated);

        return response()->json($tahunAjaran);
    }

    // ── Kelas ──
    public function indexKelas(Request $request): JsonResponse
    {
        $query = Kelas::with('jurusan', 'tahunAjaran');
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }
        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        return response()->json($query->get());
    }

    public function storeKelas(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'tingkat' => 'required|string',
            'jurusan_id' => 'nullable|exists:jurusan,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        return response()->json(Kelas::create($validated)->load('jurusan'), 201);
    }

    public function updateKelas(Request $request, Kelas $kelas): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'string',
            'tingkat' => 'string',
            'jurusan_id' => 'nullable|exists:jurusan,id',
        ]);
        $kelas->update($validated);

        return response()->json($kelas->load('jurusan'));
    }

    public function destroyKelas(Kelas $kelas): JsonResponse
    {
        $kelas->delete();

        return response()->json(null, 204);
    }

    // ── Mata Pelajaran ──
    public function indexMapel(): JsonResponse
    {
        return response()->json(MataPelajaran::all());
    }

    public function storeMapel(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:mata_pelajaran,kode',
            'nama' => 'required|string',
            'kelompok' => 'nullable|string',
        ]);

        return response()->json(MataPelajaran::create($validated), 201);
    }

    public function updateMapel(Request $request, MataPelajaran $mataPelajaran): JsonResponse
    {
        $validated = $request->validate([
            'kode' => 'string|unique:mata_pelajaran,kode,'.$mataPelajaran->id,
            'nama' => 'string',
            'kelompok' => 'nullable|string',
        ]);
        $mataPelajaran->update($validated);

        return response()->json($mataPelajaran);
    }

    public function destroyMapel(MataPelajaran $mataPelajaran): JsonResponse
    {
        $mataPelajaran->delete();

        return response()->json(null, 204);
    }

    // ── User Management ──
    public function indexUser(Request $request): JsonResponse
    {
        $query = User::with('role');
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean',
        ]);
        $validated['password'] = bcrypt($validated['password']);

        return response()->json(User::create($validated), 201);
    }

    public function updateUser(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'username' => 'nullable|string|unique:users,username,'.$user->id,
            'email' => 'email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'role_id' => 'exists:roles,id',
            'is_active' => 'boolean',
        ]);
        if (! empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }
        $user->update($validated);

        return response()->json($user->load('role'));
    }

    public function destroyUser(User $user): JsonResponse
    {
        if ($user->isAdmin()) {
            return response()->json(['message' => 'Tidak dapat menghapus admin.'], 422);
        }
        $user->delete();

        return response()->json(null, 204);
    }
}
