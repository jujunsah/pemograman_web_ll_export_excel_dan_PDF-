<table border="1">
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Matakuliah</th>
        <th>SKS</th>
        <th>Jurusan</th>
    </tr>

    @foreach($matakuliah as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->kode_matakuliah }}</td>
        <td>{{ $item->nama_matakuliah }}</td>
        <td>{{ $item->sks }}</td>
        <td>{{ $item->jurusan->nama_jurusan ?? '-' }}</td>
    </tr>
    @endforeach
</table>