<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Pengumuman::with('createdBy');
        if (! $request->user()->isAdmin()) {
            $query->where('is_published', true);
        }

        return response()->json($query->latest()->paginate($request->per_page ?? 25));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'target' => 'in:semua,siswa,guru,wali_kelas,orangtua',
            'is_published' => 'boolean',
        ]);

        $validated['created_by'] = $request->user()->id;

        if ($validated['is_published'] ?? false) {
            $validated['published_at'] = now();
        }

        return response()->json(Pengumuman::create($validated)->load('createdBy'), 201);
    }

    public function show(Pengumuman $pengumuman): JsonResponse
    {
        return response()->json($pengumuman->load('createdBy'));
    }

    public function update(Request $request, Pengumuman $pengumuman): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'string|max:255',
            'konten' => 'string',
            'target' => 'in:semua,siswa,guru,wali_kelas,orangtua',
            'is_published' => 'boolean',
        ]);

        if (isset($validated['is_published']) && $validated['is_published'] && ! $pengumuman->is_published) {
            $validated['published_at'] = now();
        }

        $pengumuman->update($validated);

        return response()->json($pengumuman->load('createdBy'));
    }

    public function destroy(Pengumuman $pengumuman): JsonResponse
    {
        $pengumuman->delete();

        return response()->json(null, 204);
    }
}
