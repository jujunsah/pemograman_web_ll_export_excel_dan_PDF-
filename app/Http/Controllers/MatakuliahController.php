<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = Matakuliah::with('jurusan')->paginate(10);
        return view('matakuliah.index', compact('matakuliahs'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('matakuliah.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|string|max:50|unique:matakuliahs,kode_matakuliah',
            'nama_matakuliah' => 'required|string|max:100',
            'sks'             => 'required|integer|min:1|max:6',
            'id_jurusan'      => 'required|exists:jurusans,id_jurusan',
        ]);
        
        Matakuliah::create($request->all());
        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil ditambahkan!');
    }

    public function edit(Matakuliah $matakuliah)
    {
        $jurusans = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $request->validate([
            // Pengecualian ID agar tidak error unique saat edit data yang sama
            'kode_matakuliah' => 'required|string|max:50|unique:matakuliahs,kode_matakuliah,' . $matakuliah->id_matakuliah . ',id_matakuliah',
            'nama_matakuliah' => 'required|string|max:100',
            'sks'             => 'required|integer|min:1|max:6',
            'id_jurusan'      => 'required|exists:jurusans,id_jurusan',
        ]);
        
        $matakuliah->update($request->all());
        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil diupdate!');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil dihapus!');
    }

    // --- TAMBAHAN KODE UNTUK PRINT & EXCEL ---

    public function print()
    {
        // Mengambil seluruh data matakuliah beserta relasi jurusan
        $matakuliah = Matakuliah::with('jurusan')->get(); 
        
        // Mengembalikan view print
        return view('matakuliah.print', compact('matakuliah'));
    }

    public function exportExcel()
    {
        // Mengambil seluruh data matakuliah beserta relasi jurusan
        $matakuliah = Matakuliah::with('jurusan')->get(); 
        
        // Mengembalikan response view berupa format excel [cite: 54-63]
        return response()
            ->view('matakuliah.excel', compact('matakuliah'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="data_matakuliah.xls"');
    }
}