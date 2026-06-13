<?php
namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::paginate(10);
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:100',
            'akreditasi'   => 'required|string|max:5',
        ]);
        Jurusan::create($request->all());
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:100',
            'akreditasi'   => 'required|string|max:5',
        ]);
        $jurusan->update($request->all());
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diupdate!');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus!');
    }

    // --- TAMBAHAN KODE UNTUK PRINT & EXCEL ---

    public function print()
    {
        // Mengambil seluruh data jurusan untuk dicetak
        $jurusan = Jurusan::all(); 
        
        // Mengembalikan view print [cite: 23, 27, 33]
        return view('jurusan.print', compact('jurusan'));
    }

    public function exportExcel()
    {
        // Mengambil seluruh data jurusan
        $jurusan = Jurusan::all(); 
        
        // Mengembalikan response view berupa format excel [cite: 44, 48, 54, 57]
        return response()
            ->view('jurusan.excel', compact('jurusan'))
            ->header('Content-Type', 'application/vnd.ms-excel') // Header agar terbaca sebagai file excel [cite: 60]
            ->header('Content-Disposition', 'attachment; filename="data_jurusan.xls"'); // Nama file saat didownload [cite: 63]
    }
}