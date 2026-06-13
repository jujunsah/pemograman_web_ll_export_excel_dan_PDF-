<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Beritahu Laravel bahwa primary key-nya adalah id_mahasiswa
    protected $primaryKey = 'id_mahasiswa';
    
    // Kolom yang diizinkan untuk diisi dari form
    protected $fillable = [
        'nim', 
        'nama', 
        'id_jurusan'
    ];

    // Relasi ke tabel Jurusan (Fungsi lama Anda)
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan', 'id_jurusan');
    }

    // Relasi ke tabel jurusan (Sesuai panduan PDF Dosen)
    // Dipindahkan ke DALAM class dan disesuaikan key-nya
    public function detail_jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan', 'id_jurusan');
    }
}