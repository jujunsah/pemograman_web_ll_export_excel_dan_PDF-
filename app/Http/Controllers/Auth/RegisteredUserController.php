<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman form pendaftaran (Register).
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Memproses data saat form register disubmit.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari user
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Simpan user baru ke database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
        ]);

        // 3. Langsung login-kan user tersebut setelah berhasil mendaftar
        Auth::login($user);

        // 4. Arahkan ke dashboard
        return redirect()->route('dashboard');
    }
}