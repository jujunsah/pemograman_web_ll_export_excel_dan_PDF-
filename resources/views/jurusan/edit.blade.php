@extends('layouts.app')
@section('content')
<h4>Edit Jurusan</h4>
<form action="{{ route('jurusan.update', $jurusan->id_jurusan) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama Jurusan</label>
        <input type="text" name="nama_jurusan" class="form-control"
               value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
    </div>
    <div class="mb-3">
        <label>Akreditasi</label>
        <select name="akreditasi" class="form-select">
            @foreach(['A','B','C'] as $ak)
            <option value="{{ $ak }}" {{ $jurusan->akreditasi == $ak ? 'selected' : '' }}>{{ $ak }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection