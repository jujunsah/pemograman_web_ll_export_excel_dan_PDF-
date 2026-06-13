@extends('layouts.app')
@section('content')
<h4>Tambah Jurusan</h4>
<form action="{{ route('jurusan.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Jurusan</label>
        <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror"
               value="{{ old('nama_jurusan') }}">
        @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label>Akreditasi</label>
        <select name="akreditasi" class="form-select">
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
        </select>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection