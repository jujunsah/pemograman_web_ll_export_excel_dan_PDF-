<?php

use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// SEMUA route yang butuh login dibungkus dalam SATU middleware group ini
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ⚠️ PENTING: Taruh custom route SEBELUM Route::resource

    // --- Custom route untuk Jurusan ---
    Route::get('/jurusan/export-excel', [JurusanController::class, 'exportExcel'])
        ->name('jurusan.export-excel');
    Route::get('/jurusan/print', [JurusanController::class, 'print'])
        ->name('jurusan.print');

    // --- Custom route untuk Mahasiswa ---
    Route::get('/mahasiswa/export-excel', [MahasiswaController::class, 'exportExcel'])
        ->name('mahasiswa.export-excel');
    Route::get('/mahasiswa/print', [MahasiswaController::class, 'print'])
        ->name('mahasiswa.print');

    // --- Custom route untuk Matakuliah ---
    Route::get('/matakuliah/export-excel', [MatakuliahController::class, 'exportExcel'])
        ->name('matakuliah.export-excel');
    Route::get('/matakuliah/print', [MatakuliahController::class, 'print'])
        ->name('matakuliah.print');

    // Route Resource CRUD
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
});

// Wajib ditambahkan agar route login/register/logout terbaca oleh sistem
require __DIR__.'/auth.php';