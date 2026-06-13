<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Matakuliah - Sistem Akademik</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f7;
            background-image: 
                radial-gradient(at 80% 0%, hsla(189,100%,56%,0.15) 0px, transparent 50%),
                radial-gradient(at 0% 50%, hsla(340,100%,76%,0.15) 0px, transparent 50%),
                radial-gradient(at 80% 100%, hsla(242,100%,70%,0.15) 0px, transparent 50%),
                radial-gradient(at 0% 0%, hsla(343,100%,76%,0.15) 0px, transparent 50%);
            background-attachment: fixed;
            color: #1d1d1f;
            min-height: 100vh;
            padding-bottom: 3rem;
        }

        @keyframes windowFadeIn {
            0% { opacity: 0; transform: scale(0.98) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* Animasi Splash Effect untuk Icon (Warna Oranye) */
        @keyframes splashEffect {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 149, 0, 0.6), 0 4px 12px rgba(255, 149, 0, 0.2);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(255, 149, 0, 0), 0 4px 12px rgba(255, 149, 0, 0.2);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 149, 0, 0), 0 4px 12px rgba(255, 149, 0, 0.2);
            }
        }

        .navbar-mac {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 1000;
        }

        .header-icon-mac {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #FF9500 0%, #d97700 100%);
            color: #fff; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; 
            /* Menerapkan efek splash */
            animation: splashEffect 2s infinite cubic-bezier(0.25, 1, 0.5, 1);
        }

        .card-mac {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: windowFadeIn 0.5s ease-out forwards;
            overflow: hidden;
        }

        .btn-mac {
            border-radius: 12px; font-weight: 600; padding: 0.6rem 1.2rem;
            transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 0.5rem;
        }
        
        .table-mac { margin-bottom: 0; }
        .table-mac th {
            font-size: 0.7rem; color: #86868b; text-transform: uppercase;
            padding: 1rem 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .table-mac td {
            padding: 1.1rem 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.03);
            vertical-align: middle; transition: 0.2s;
        }
        .table-mac tbody tr:hover td { background: rgba(0,0,0,0.02); }

        .action-icon {
            color: #86868b; transition: 0.2s; padding: 0.4rem; border-radius: 8px;
        }
        .action-icon:hover { color: #007AFF; background: rgba(0,122,255,0.1); }
        .action-icon.delete:hover { color: #FF3B30; background: rgba(255,59,48,0.1); }
        
        .badge-mac {
            background: rgba(0,0,0,0.05); color: #333; padding: 0.3em 0.8em;
            border-radius: 8px; font-size: 0.8rem; font-weight: 600;
        }
    </style>
</head>
<body>

    <nav class="navbar py-3 mb-4 navbar-mac">
        <div class="container">
            <a class="text-decoration-none" href="{{ url('/dashboard') }}" style="color: #007AFF; font-weight: 500;">
                <i class="bi bi-chevron-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <div class="container" style="max-width: 1100px;">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div class="d-flex align-items-center">
                <div class="header-icon-mac me-3"><i class="bi bi-journal-bookmark-fill"></i></div>
                <div>
                    <h2 class="fw-bold mb-0">Data Matakuliah</h2>
                    <p class="text-secondary small">Kelola daftar matakuliah dan pembagian SKS.</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('matakuliah.print') }}" target="_blank" class="btn btn-mac btn-outline-danger"><i class="bi bi-file-pdf"></i> PDF</a>
                <a href="{{ route('matakuliah.export-excel') }}" target="_blank" class="btn btn-mac btn-outline-success"><i class="bi bi-file-excel"></i> Excel</a>
                <a href="{{ route('matakuliah.create') }}" class="btn btn-mac btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
            </div>
        </div>

        <div class="card-mac">
            <div class="table-responsive">
                <table class="table table-mac">
                    <thead>
                        <tr>
                            <th>No</th><th>Kode</th><th>Nama Matakuliah</th><th>SKS</th><th>Jurusan</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matakuliahs as $index => $mk)
                            <tr>
                                <td>{{ $index + ($matakuliahs->firstItem() ?? 1) }}</td>
                                <td class="fw-bold">{{ $mk->kode_matakuliah }}</td>
                                <td class="fw-medium">{{ $mk->nama_matakuliah }}</td>
                                <td><span class="badge-mac">{{ $mk->sks }} SKS</span></td>
                                <td>{{ $mk->jurusan->nama_jurusan ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('matakuliah.edit', $mk) }}" class="action-icon"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('matakuliah.destroy', $mk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-icon delete border-0 bg-transparent"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-5 text-secondary">Data kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>