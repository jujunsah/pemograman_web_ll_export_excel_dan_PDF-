<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Wajib ditambahkan untuk fungsi login/logout

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman form login.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Memproses data saat user menekan tombol login.
     */
    public function store(Request $request)
    {
        // 1. Validasi inputan dari form
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Coba mencocokkan data dengan database (Login)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Jika sukses, arahkan ke dashboard
            return redirect()->intended('dashboard');
        }

        // 3. Jika gagal, kembalikan ke halaman login beserta pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Memproses saat user melakukan logout.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login setelah logout
        return redirect('/login');
    }
}