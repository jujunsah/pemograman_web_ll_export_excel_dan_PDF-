<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Matakuliah</title>
    <style>
        /* Menggunakan font modern untuk laporan profesional */
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 10pt; 
            color: #333; 
            background-color: #fff; 
            margin: 0; 
            padding: 0; 
        }
        
        .print-container { 
            width: 100%; 
            max-width: 210mm; /* Standar ukuran A4 */
            margin: 0 auto; 
            padding: 15mm; 
        }

        /* Desain Kop Surat Premium */
        .kop-surat { 
            text-align: center; 
            border-bottom: 3px solid #111; 
            padding-bottom: 12px; 
            margin-bottom: 4px; 
            position: relative; 
        }
        .kop-surat::after { 
            content: ""; 
            position: absolute; 
            bottom: -5px; 
            left: 0; 
            width: 100%; 
            height: 1px; 
            background-color: #111; 
        }
        .kop-surat h1 { 
            font-size: 16pt; 
            font-weight: bold; 
            margin: 0 0 4px 0; 
            text-transform: uppercase; 
            letter-spacing: 1.5px;
            color: #000;
        }
        .kop-surat p { 
            font-size: 10pt; 
            margin: 2px 0; 
            color: #444;
        }

        /* Judul Dokumen */
        .judul-dokumen { 
            text-align: center; 
            margin: 30px 0 25px 0; 
        }
        .judul-dokumen h2 { 
            font-size: 14pt; 
            font-weight: bold; 
            margin: 0; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            color: #000;
        }

        /* Styling Tabel Profesional */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 30px; 
            font-size: 10pt; 
        }
        th, td { 
            border: 1px solid #cbd5e1; /* Warna border yang lebih halus */
            padding: 10px 12px; 
        }
        th { 
            background-color: #f8fafc !important; 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
            text-align: center; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-size: 9pt;
            color: #475569;
            letter-spacing: 0.5px;
        }
        tbody tr:nth-child(even) {
            background-color: #fcfcfc !important; /* Efek belang-belang tipis */
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact;
        }
        .kolom-tengah { text-align: center; }
        .kolom-kiri { text-align: left; }
        
        /* Waktu Cetak di pojok bawah */
        .footer-cetak {
            margin-top: 40px;
            font-size: 8pt;
            color: #64748b;
            text-align: right;
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
        }

        /* Konfigurasi Kertas Saat Di-print */
        @media print {
            @page { size: A4 portrait; margin: 1cm; }
            body { margin: 0; }
            .print-container { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="print-container">
        
        <div class="kop-surat">
            <h1>Universitas Teknologi Bandung</h1>
            <p>Program Studi Teknik Informatika</p>
            <p>Sistem Akademik Terpadu - Kota Bandung</p>
        </div>

        <div class="judul-dokumen">
            <h2>Laporan Data Matakuliah</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Kode MK</th>
                    <th width="35%">Nama Matakuliah</th>
                    <th width="10%">SKS</th>
                    <th width="30%">Jurusan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matakuliah as $item)
                <tr>
                    <td class="kolom-tengah">{{ $loop->iteration }}</td>
                    <td class="kolom-tengah" style="font-weight: bold; color: #000;">{{ $item->kode_matakuliah }}</td>
                    <td class="kolom-kiri">{{ $item->nama_matakuliah }}</td>
                    <td class="kolom-tengah">{{ $item->sks }}</td>
                    <td class="kolom-kiri">{{ $item->jurusan->nama_jurusan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer-cetak">
            Dokumen ini dicetak otomatis oleh Sistem Akademik pada: {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB
        </div>

    </div>

</body>
</html>