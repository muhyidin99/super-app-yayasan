<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Inventaris::query();
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$s}%")->orWhere('kode_barang', 'like', "%{$s}%"));
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:inventaris,kode_barang',
            'nama' => 'required|string',
            'kategori' => 'required|string',
            'kondisi' => 'in:baik,rusak_ringan,rusak_berat,hilang',
            'lokasi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'nullable|numeric|min:0',
            'tanggal_pengadaan' => 'nullable|date',
            'sumber_dana' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        return response()->json(Inventaris::create($validated), 201);
    }

    public function show(Inventaris $inventari): JsonResponse
    {
        return response()->json($inventari);
    }

    public function update(Request $request, Inventaris $inventari): JsonResponse
    {
        $validated = $request->validate([
            'kode_barang' => 'string|unique:inventaris,kode_barang,'.$inventari->id,
            'nama' => 'string',
            'kategori' => 'string',
            'kondisi' => 'in:baik,rusak_ringan,rusak_berat,hilang',
            'lokasi' => 'nullable|string',
            'jumlah' => 'integer|min:1',
            'harga' => 'nullable|numeric|min:0',
            'tanggal_pengadaan' => 'nullable|date',
            'sumber_dana' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);
        $inventari->update($validated);

        return response()->json($inventari);
    }

    public function destroy(Inventaris $inventari): JsonResponse
    {
        $inventari->delete();

        return response()->json(null, 204);
    }
}
