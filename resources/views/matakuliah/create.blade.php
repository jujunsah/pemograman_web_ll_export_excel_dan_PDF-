<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Matakuliah - Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f9fafb; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .form-control, .form-select { border-radius: 10px; padding: 0.75rem; }
        .form-control:focus, .form-select:focus { border-color: #000; box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5" style="max-width: 600px;">
        <div class="card card-custom p-4">
            <h4 class="fw-bold mb-4">Tambah Matakuliah</h4>

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('matakuliah.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Kode Matakuliah</label>
                    <input type="text" name="kode_matakuliah" class="form-control" value="{{ old('kode_matakuliah') }}" placeholder="Contoh: IF-101" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Nama Matakuliah</label>
                    <input type="text" name="nama_matakuliah" class="form-control" value="{{ old('nama_matakuliah') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">SKS</label>
                    <input type="number" name="sks" class="form-control" min="1" max="6" value="{{ old('sks') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Jurusan</label>
                    <select name="id_jurusan" class="form-select" required>
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id_jurusan }}" {{ old('id_jurusan') == $jurusan->id_jurusan ? 'selected' : '' }}>
                                {{ $jurusan->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan Data</button>
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>