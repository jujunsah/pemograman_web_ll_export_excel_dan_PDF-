<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Akademik</title>
    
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 2rem 0; /* Tambahan padding untuk layar kecil karena form lebih panjang */
        }

        /* Efek Animasi Window & Splash */
        @keyframes windowFadeIn {
            0% { opacity: 0; transform: scale(0.95) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes splashPulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 102, 204, 0.4); }
            70% { box-shadow: 0 0 0 25px rgba(0, 102, 204, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 102, 204, 0); }
        }

        /* Card bergaya Glassmorphism macOS */
        .auth-card-mac {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: saturate(180%) blur(40px);
            -webkit-backdrop-filter: saturate(180%) blur(40px);
            padding: 3.5rem 2.5rem;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px; /* Sedikit dilebarkan untuk form register */
            text-align: center;
            animation: windowFadeIn 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        /* Logo Squircle dengan Efek Splash Biru macOS */
        .logo-box-mac {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #1d1d1f 0%, #333336 100%);
            color: #ffffff;
            border-radius: 18px; /* Squircle Apple Ratio */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin: 0 auto 1.5rem;
            position: relative;
            animation: splashPulse 2.5s infinite cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 1;
        }

        .brand-name {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 2rem;
            color: #111827;
        }

        /* Form Input Premium */
        .form-group {
            text-align: left;
            margin-bottom: 1.25rem;
        }
        
        .form-label-mac {
            display: block;
            margin-bottom: 0.4rem;
            color: #424245;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-control-mac {
            width: 100%;
            padding: 0.85rem 1rem;
            background-color: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            font-size: 0.95rem;
            color: #1d1d1f;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
            transition: all 0.2s cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        .form-control-mac:focus {
            outline: none;
            background-color: #ffffff;
            border-color: #007AFF; /* Apple Authentic Blue */
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.2), inset 0 1px 2px rgba(0, 0, 0, 0.02);
        }

        /* Tombol Interaktif Warna Biru Apple */
        .btn-mac-dark {
            width: 100%;
            padding: 0.85rem;
            background-color: #007AFF; 
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.1, 0.25, 1);
            margin-top: 0.5rem;
            box-shadow: 0 2px 5px rgba(0, 122, 255, 0.3);
        }

        .btn-mac-dark:hover {
            background-color: #0066CC;
            transform: scale(1.02);
            box-shadow: 0 6px 15px rgba(0, 122, 255, 0.4);
        }

        .btn-mac-dark:active {
            transform: scale(0.97);
            box-shadow: 0 2px 5px rgba(0, 122, 255, 0.3);
        }

        /* Link & Alert */
        .register-link {
            display: inline-block;
            margin-top: 1.75rem;
            font-size: 0.85rem;
            color: #86868b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .register-link:hover {
            color: #007AFF;
        }

        .alert-mac-error {
            background-color: rgba(255, 59, 48, 0.1);
            color: #FF3B30;
            padding: 0.8rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 59, 48, 0.2);
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            text-align: left;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="auth-card-mac">
        <div class="brand-section">
            <div class="logo-box-mac">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <h1 class="brand-name">Sistem Akademik</h1>
        </div>

        @if($errors->any())
            <div class="alert-mac-error">
                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf 
            
            <div class="form-group">
                <label for="name" class="form-label-mac">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control-mac" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="email" class="form-label-mac">Email Address</label>
                <input type="email" id="email" name="email" class="form-control-mac" value="{{ old('email') }}" required placeholder="Masukkan email Anda">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label-mac">Password</label>
                <input type="password" id="password" name="password" class="form-control-mac" required placeholder="••••••••">
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label-mac">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control-mac" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn-mac-dark">Create Account</button>
        </form>

        <a href="{{ route('login') }}" class="register-link">Sudah punya akun? Sign In</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>