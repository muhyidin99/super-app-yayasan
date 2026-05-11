<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Presensi::with(['siswa', 'kelas', 'createdBy']);
        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->paginate($request->per_page ?? 50));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:H,IP,SK,SP',
            'keterangan' => 'nullable|string',
        ]);

        $validated['created_by'] = $request->user()->id;

        $presensi = Presensi::updateOrCreate(
            ['siswa_id' => $validated['siswa_id'], 'tanggal' => $validated['tanggal']],
            $validated
        );

        return response()->json($presensi->load('siswa'), 201);
    }

    public function storeBatch(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tanggal' => 'required|date',
            'presensi' => 'required|array',
            'presensi.*.siswa_id' => 'required|exists:siswa,id',
            'presensi.*.status' => 'required|in:H,IP,SK,SP',
            'presensi.*.keterangan' => 'nullable|string',
        ]);

        $userId = $request->user()->id;
        $results = [];

        foreach ($validated['presensi'] as $item) {
            $results[] = Presensi::updateOrCreate(
                ['siswa_id' => $item['siswa_id'], 'tanggal' => $validated['tanggal']],
                [
                    'kelas_id' => $validated['kelas_id'],
                    'tahun_ajaran_id' => $validated['tahun_ajaran_id'],
                    'tanggal' => $validated['tanggal'],
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                    'created_by' => $userId,
                ]
            );
        }

        return response()->json($results, 201);
    }

    public function show(Presensi $presensi): JsonResponse
    {
        return response()->json($presensi->load(['siswa', 'kelas', 'createdBy']));
    }

    public function update(Request $request, Presensi $presensi): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'in:H,IP,SK,SP',
            'keterangan' => 'nullable|string',
        ]);

        $presensi->update($validated);

        return response()->json($presensi->load('siswa'));
    }

    public function destroy(Presensi $presensi): JsonResponse
    {
        $presensi->delete();

        return response()->json(null, 204);
    }

    public function rekap(Request $request): JsonResponse
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'bulan' => 'nullable|integer|between:1,12',
        ]);

        $query = Presensi::where('kelas_id', $request->kelas_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id);

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        $rekap = $query->get()->groupBy('siswa_id')->map(function ($items) {
            $counts = ['H' => 0, 'IP' => 0, 'SK' => 0, 'SP' => 0];
            foreach ($items as $item) {
                $counts[$item->status] = ($counts[$item->status] ?? 0) + 1;
            }

            return [
                'siswa' => $items->first()->siswa,
                'total_hari' => $items->count(),
                'rekap' => $counts,
            ];
        })->values();

        return response()->json($rekap);
    }
}
