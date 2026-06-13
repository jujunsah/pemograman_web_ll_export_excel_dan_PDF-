<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jurusan - Sistem Akademik</title>
    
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
            0% { opacity: 0; transform: scale(0.98) translateY(15px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* Animasi Splash Effect untuk Icon */
        @keyframes splashEffect {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 102, 255, 0.6), 0 4px 12px rgba(0, 102, 255, 0.3);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(0, 102, 255, 0), 0 4px 12px rgba(0, 102, 255, 0.3);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 102, 255, 0), 0 4px 12px rgba(0, 102, 255, 0.3);
            }
        }

        .navbar-mac {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: saturate(180%) blur(30px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
            position: sticky; top: 0; z-index: 1000;
        }

        /* Ikon Squircle (Warna Biru + Splash Effect) */
        .header-icon-mac {
            width: 56px; height: 56px;
            /* Gradasi warna biru sesuai gambar */
            background: linear-gradient(135deg, #007AFF 0%, #0056b3 100%); 
            color: #ffffff; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; 
            /* Menerapkan efek splash */
            animation: splashEffect 2s infinite cubic-bezier(0.25, 1, 0.5, 1);
        }

        .card-mac {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: saturate(180%) blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            animation: windowFadeIn 0.6s cubic-bezier(0.25, 1, 0.5, 1) forwards;
            overflow: hidden;
        }

        .btn-mac {
            border-radius: 12px; font-weight: 600; font-size: 0.9rem;
            padding: 0.6rem 1.25rem; transition: all 0.3s cubic-bezier(0.25, 0.1, 0.25, 1);
            display: inline-flex; align-items: center; gap: 0.5rem; border: none;
        }
        
        .btn-mac-primary { background-color: #007AFF; color: #ffffff; }
        .btn-mac-primary:hover { background-color: #0066CC; transform: scale(1.02); color: #ffffff; }

        .btn-mac-danger { background-color: rgba(255, 59, 48, 0.1); color: #FF3B30; border: 1px solid rgba(255, 59, 48, 0.2); }
        .btn-mac-danger:hover { background-color: #FF3B30; color: #ffffff; }

        .btn-mac-success { background-color: rgba(52, 199, 89, 0.1); color: #248a3d; border: 1px solid rgba(52, 199, 89, 0.2); }
        .btn-mac-success:hover { background-color: #34C759; color: #ffffff; }

        .table-mac { margin-bottom: 0; }
        .table-mac th { font-size: 0.75rem; color: #86868b; text-transform: uppercase; padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.06); }
        .table-mac td { padding: 1.2rem 1.5rem; vertical-align: middle; border-bottom: 1px solid rgba(0,0,0,0.04); }
        .table-mac tbody tr:hover td { background-color: rgba(0,0,0,0.02); }

        .action-icon { color: #86868b; transition: 0.2s; padding: 0.4rem 0.6rem; border-radius: 8px; }
        .action-icon:hover { color: #007AFF; background: rgba(0,122,255,0.1); }
        .action-icon.delete:hover { color: #FF3B30; background: rgba(255,59,48,0.1); }
        
        .badge-mac { border-radius: 8px; padding: 0.35em 0.75em; background-color: rgba(0,0,0,0.04); font-size: 0.85rem; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar navbar-mac py-3 mb-4">
        <div class="container">
            <a href="{{ url('/dashboard') }}" style="color: #007AFF; text-decoration: none; font-weight: 500;">
                <i class="bi bi-chevron-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <div class="container" style="max-width: 1100px;">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div class="d-flex align-items-center mb-3 mb-md-0" style="animation: windowFadeIn 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards;">
                <div class="header-icon-mac me-3"><i class="bi bi-building"></i></div>
                <div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Data Jurusan</h2>
                    <p class="mb-0 text-secondary" style="font-size: 0.95rem;">Kelola daftar fakultas dan program studi.</p>
                </div>
            </div>
            
            <div class="d-flex gap-2" style="animation: windowFadeIn 0.5s cubic-bezier(0.25, 1, 0.5, 1) forwards;">
                <a href="{{ route('jurusan.print') }}" target="_blank" class="btn-mac btn-mac-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                <a href="{{ route('jurusan.export-excel') }}" target="_blank" class="btn-mac btn-mac-success"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</a>
                <a href="{{ route('jurusan.create') }}" class="btn-mac btn-mac-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 py-3 mb-4">{{ session('success') }}</div>
        @endif

        <div class="card-mac mb-4">
            <div class="table-responsive">
                <table class="table table-mac">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th width="50%">Nama Jurusan</th>
                            <th width="25%">Akreditasi</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jurusans as $index => $jurusan)
                            <tr>
                                <td>{{ $index + ($jurusans->firstItem() ?? 1) }}</td>
                                <td class="fw-medium">{{ $jurusan->nama_jurusan }}</td>
                                <td><span class="badge-mac">{{ $jurusan->akreditasi }}</span></td>
                                <td class="text-center">
                                    <a href="{{ route('jurusan.edit', $jurusan) }}" class="action-icon"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <form action="{{ route('jurusan.destroy', $jurusan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-icon delete border-0 bg-transparent"><i class="bi bi-trash3 fs-6"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-secondary">Data kosong.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>