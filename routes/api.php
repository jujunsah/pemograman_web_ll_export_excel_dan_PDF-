<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaApi;
use App\Http\Controllers\JurusanApi; // Panggil controller Jurusan

Route::apiResource('mahasiswa', MahasiswaApi::class);
Route::apiResource('jurusan', JurusanApi::class); // Daftarkan rutenya