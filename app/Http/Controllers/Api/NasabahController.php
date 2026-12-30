<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NasabahController extends Controller
{
    // Menampilkan semua data nasabah
    public function index()
    {
        $nasabah = Nasabah::latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data nasabah berhasil ditampilkan',
            'data' => $nasabah
        ], 200);
    }

    // Menambahkan nasabah baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_nasabah' => 'required|string|max:255|unique:nasabahs,kode_nasabah',
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:nasabahs,nik',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
            'tanggal_daftar' => 'required|date',
            'status' => 'sometimes|in:aktif,nonaktif',
        ]);

        $nasabah = Nasabah::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Nasabah berhasil ditambahkan',
            'data' => $nasabah
        ], 201);
    }

    // Menampilkan detail nasabah
    public function show(string $id)
    {
        $nasabah = Nasabah::find($id);

        if (!$nasabah) {
            return response()->json([
                'success' => false,
                'message' => 'Nasabah tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail nasabah berhasil ditampilkan',
            'data' => $nasabah
        ], 200);
    }

    // Memperbarui data nasabah
    public function update(Request $request, string $id)
    {
        $nasabah = Nasabah::find($id);

        if (!$nasabah) {
            return response()->json([
                'success' => false,
                'message' => 'Nasabah tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'kode_nasabah' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('nasabahs', 'kode_nasabah')->ignore($nasabah->id),
            ],
            'nama' => 'sometimes|required|string|max:255',
            'nik' => [
                'sometimes',
                'required',
                'string',
                'size:16',
                Rule::unique('nasabahs', 'nik')->ignore($nasabah->id),
            ],
            'alamat' => 'sometimes|required|string',
            'no_telepon' => 'sometimes|required|string|max:15',
            'tanggal_daftar' => 'sometimes|required|date',
            'status' => 'sometimes|in:aktif,nonaktif',
        ]);

        $nasabah->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data nasabah berhasil diperbarui',
            'data' => $nasabah->fresh()
        ], 200);
    }

    // Menghapus data nasabah
    public function destroy(string $id)
    {
        $nasabah = Nasabah::find($id);

        if (!$nasabah) {
            return response()->json([
                'success' => false,
                'message' => 'Nasabah tidak ditemukan'
            ], 404);
        }

        $nasabah->delete();

        return response()->json([
            'success' => true,
            'message' => 'Nasabah berhasil dihapus'
        ], 200);
    }
}