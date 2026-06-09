<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses data login yang dikirim admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Fungsi logout keselamatan (Sudah Diperbarui ke Halaman Depan Utama)
    public function logout(Request $request)
    {
        // 1. Hapus sesi login dari sistem auth Laravel
        Auth::logout();

        // 2. Batalkan sesi yang sedang aktif saat ini
        $request->session()->invalidate();

        // 3. Buat ulang token CSRF baru demi keamanan sistem
        $request->session()->regenerateToken();

        // 4. Alihkan langsung ke halaman depan utama (welcome.blade.php)
        return redirect('/');
    }
}