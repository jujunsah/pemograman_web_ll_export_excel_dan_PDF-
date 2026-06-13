<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanApi extends Controller
{
    // 1. TAMPILKAN SEMUA DATA (GET)
    public function index()
    {
        $jurusan = Jurusan::all(); 

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data jurusan berhasil diambil',
            'result' => $jurusan
        ], 200);
    }

    // 2. TAMPILKAN DATA BERDASARKAN ID (GET)
    public function show($id)
    {
        $jurusan = Jurusan::find($id);

        if (!$jurusan) {
            return response()->json([
                'status' => 404,
                'success' => false,
                'message' => 'Data jurusan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Detail data jurusan',
            'result' => $jurusan
        ], 200);
    }

    // 3. TAMBAH DATA BARU (POST)
    public function store(Request $request)
    {
        $jurusan = Jurusan::create($request->all());

        return response()->json([
            'status' => 201,
            'success' => true,
            'message' => 'Data jurusan berhasil ditambahkan',
            'result' => $jurusan
        ], 201);
    }

    // 4. UBAH DATA (PUT)
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::find($id);

        if (!$jurusan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jurusan tidak ditemukan'
            ], 404);
        }

        $jurusan->update($request->all());

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data jurusan berhasil diupdate',
            'result' => $jurusan
        ], 200);
    }

    // 5. HAPUS DATA (DELETE)
    public function destroy($id)
    {
        $jurusan = Jurusan::find($id);

        if (!$jurusan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jurusan tidak ditemukan'
            ], 404);
        }

        $jurusan->delete();

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Data jurusan berhasil dihapus'
        ], 200);
    }
}