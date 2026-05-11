<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PerpustakaanController extends Controller
{
    // ── Buku ──
    public function indexBuku(Request $request): JsonResponse
    {
        $query = Buku::query();
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('judul', 'like', "%{$s}%")->orWhere('penulis', 'like', "%{$s}%")->orWhere('isbn', 'like', "%{$s}%"));
        }

        return response()->json($query->paginate($request->per_page ?? 25));
    }

    public function storeBuku(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'penulis' => 'nullable|string',
            'penerbit' => 'nullable|string',
            'isbn' => 'nullable|string|unique:buku,isbn',
            'tahun_terbit' => 'nullable|integer|min:1900|max:'.date('Y'),
            'kategori' => 'nullable|string',
            'lokasi_rak' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);
        $validated['jumlah_tersedia'] = $validated['jumlah'];

        return response()->json(Buku::create($validated), 201);
    }

    public function updateBuku(Request $request, Buku $buku): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'string',
            'penulis' => 'nullable|string',
            'penerbit' => 'nullable|string',
            'isbn' => 'nullable|string|unique:buku,isbn,'.$buku->id,
            'tahun_terbit' => 'nullable|integer|min:1900|max:'.date('Y'),
            'kategori' => 'nullable|string',
            'lokasi_rak' => 'nullable|string',
            'jumlah' => 'integer|min:1',
            'jumlah_tersedia' => 'integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);
        $buku->update($validated);

        return response()->json($buku);
    }

    public function destroyBuku(Buku $buku): JsonResponse
    {
        if ($buku->peminjaman()->where('status', 'dipinjam')->exists()) {
            return response()->json(['message' => 'Buku masih dipinjam.'], 422);
        }
        $buku->delete();

        return response()->json(null, 204);
    }

    // ── Peminjaman ──
    public function indexPeminjaman(Request $request): JsonResponse
    {
        $query = Peminjaman::with(['buku', 'siswa']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        return response()->json($query->latest()->paginate($request->per_page ?? 25));
    }

    public function storePeminjaman(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);
        if ($buku->jumlah_tersedia < 1) {
            return response()->json(['message' => 'Stok buku tidak tersedia.'], 422);
        }

        $validated['created_by'] = $request->user()->id;
        $validated['status'] = 'dipinjam';

        $peminjaman = Peminjaman::create($validated);
        $buku->decrement('jumlah_tersedia');

        return response()->json($peminjaman->load(['buku', 'siswa']), 201);
    }

    public function pengembalian(Request $request, Peminjaman $peminjaman): JsonResponse
    {
        $validated = $request->validate([
            'keterangan' => 'nullable|string',
        ]);

        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan',
            'keterangan' => $validated['keterangan'] ?? $peminjaman->keterangan,
        ]);

        $peminjaman->buku->increment('jumlah_tersedia');

        return response()->json($peminjaman->load(['buku', 'siswa']));
    }

    public function destroyPeminjaman(Peminjaman $peminjaman): JsonResponse
    {
        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->buku->increment('jumlah_tersedia');
        }
        $peminjaman->delete();

        return response()->json(null, 204);
    }
}
