<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    // Menampilkan semua jenis sampah
    public function index()
    {
        $jenisSampah = JenisSampah::latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data jenis sampah berhasil ditampilkan',
            'data' => $jenisSampah
        ], 200);
    }

    // Menambahkan jenis sampah
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sampah' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'sometimes|in:aktif,nonaktif',
        ]);

        $jenisSampah = JenisSampah::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jenis sampah berhasil ditambahkan',
            'data' => $jenisSampah
        ], 201);
    }

    // Menampilkan detail jenis sampah
    public function show(string $id)
    {
        $jenisSampah = JenisSampah::find($id);

        if (!$jenisSampah) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis sampah tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail jenis sampah berhasil ditampilkan',
            'data' => $jenisSampah
        ], 200);
    }

    // Mengubah jenis sampah
    public function update(Request $request, string $id)
    {
        $jenisSampah = JenisSampah::find($id);

        if (!$jenisSampah) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis sampah tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_sampah' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:255',
            'harga_per_kg' => 'sometimes|required|numeric|min:0',
            'deskripsi' => 'sometimes|nullable|string',
            'status' => 'sometimes|in:aktif,nonaktif',
        ]);

        $jenisSampah->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data jenis sampah berhasil diperbarui',
            'data' => $jenisSampah->fresh()
        ], 200);
    }

    // Menghapus jenis sampah
    public function destroy(string $id)
    {
        $jenisSampah = JenisSampah::find($id);

        if (!$jenisSampah) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis sampah tidak ditemukan'
            ], 404);
        }

        $jenisSampah->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jenis sampah berhasil dihapus'
        ], 200);
    }
}