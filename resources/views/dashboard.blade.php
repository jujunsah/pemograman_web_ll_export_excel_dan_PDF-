<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Akademik</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* Tipografi & Background Desktop macOS Sonoma/Sequoia */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f7;
            /* Vibrant abstract gradient khas wallpaper Mac terbaru */
            background-image: 
                radial-gradient(at 80% 0%, hsla(189,100%,56%,0.15) 0px, transparent 50%),
                radial-gradient(at 0% 50%, hsla(340,100%,76%,0.15) 0px, transparent 50%),
                radial-gradient(at 80% 100%, hsla(242,100%,70%,0.15) 0px, transparent 50%),
                radial-gradient(at 0% 0%, hsla(343,100%,76%,0.15) 0px, transparent 50%);
            background-attachment: fixed;
            -webkit-font-smoothing: antialiased;
            color: #1d1d1f;
            min-height: 100vh;
            margin: 0;
            padding-bottom: 3rem;
        }

        /* Navbar Glassmorphism */
        .navbar-mac {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: saturate(180%) blur(30px);
            -webkit-backdrop-filter: saturate(180%) blur(30px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Card Menu bergaya Widget/App macOS */
        .card-menu-mac {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: saturate(180%) blur(40px);
            -webkit-backdrop-filter: saturate(180%) blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 28px;
            padding: 2.25rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: all 0.4s cubic-bezier(0.25, 1, 0.5, 1);
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .card-menu-mac:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(0, 0, 0, 0.04);
            background: rgba(255, 255, 255, 0.85);
        }

        /* Animasi kilauan kaca saat di-hover */
        .card-menu-mac::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            transition: all 0.6s ease;
        }

        .card-menu-mac:hover::after {
            left: 150%;
        }

        /* Icon Wrapper (Squircle) */
        .icon-wrapper-mac {
            width: 68px;
            height: 68px;
            border-radius: 18px; /* Rasio Squircle */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 1.5rem;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12), inset 0 1px 2px rgba(255, 255, 255, 0.3);
        }

        /* Gradasi Warna Ikon ala Apple App */
        .icon-blue { background: linear-gradient(135deg, #007AFF 0%, #0056b3 100%); }
        .icon-green { background: linear-gradient(135deg, #34C759 0%, #248a3d 100%); }
        .icon-orange { background: linear-gradient(135deg, #FF9500 0%, #b36800 100%); }

        /* Tombol Logout */
        .btn-mac-logout {
            background-color: rgba(29, 29, 31, 0.04);
            color: #FF3B30; /* Apple Red */
            border: 1px solid rgba(255, 59, 48, 0.15);
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            transition: all 0.3s ease;
        }

        .btn-mac-logout:hover {
            background-color: #FF3B30;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(255, 59, 48, 0.3);
        }

        /* Animasi Masuk */
        .fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg py-3 navbar-mac">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/dashboard') }}" style="letter-spacing: -0.02em;">
                <i class="bi bi-mortarboard-fill me-2" style="color: #007AFF;"></i>Sistem Akademik
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-4">
                        <span class="nav-link" style="font-weight: 500; color: #1d1d1f;">
                            <i class="bi bi-person-circle me-1 text-secondary"></i> {{ Auth::user()->name ?? 'Admin' }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-mac-logout">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row mb-5 fade-in-up">
            <div class="col-12">
                <h2 class="fw-bold text-dark" style="letter-spacing: -0.03em;">Dashboard Utama</h2>
                <p style="color: #86868b; font-size: 1.05rem;">Selamat datang di panel kelola. Silakan pilih menu di bawah untuk mengelola data akademik.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4 fade-in-up delay-1">
                <a href="{{ url('/jurusan') }}" class="card-menu-mac">
                    <div class="icon-wrapper-mac icon-blue">
                        <i class="bi bi-building"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Data Jurusan</h5>
                    <p class="small mb-0" style="color: #86868b;">Kelola daftar fakultas dan program studi.</p>
                </a>
            </div>

            <div class="col-md-4 fade-in-up delay-2">
                <a href="{{ url('/mahasiswa') }}" class="card-menu-mac">
                    <div class="icon-wrapper-mac icon-green">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Data Mahasiswa</h5>
                    <p class="small mb-0" style="color: #86868b;">Kelola informasi dan biodata mahasiswa.</p>
                </a>
            </div>

            <div class="col-md-4 fade-in-up delay-3">
                <a href="{{ url('/matakuliah') }}" class="card-menu-mac">
                    <div class="icon-wrapper-mac icon-orange">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Data Matakuliah</h5>
                    <p class="small mb-0" style="color: #86868b;">Kelola jadwal dan pembagian SKS.</p>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>