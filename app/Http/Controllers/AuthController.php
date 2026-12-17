<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Login admin. Formulir login berupa pop-up di beranda, sehingga semua aksi
 * mengarahkan kembali ke beranda. Galat login memakai error bag bernama "login"
 * agar tidak tercampur dengan galat pengaduan.
 */
class AuthController extends Controller
{
    /** Alamat /login (termasuk tujuan middleware auth): buka pop-up login di beranda. */
    public function showLoginForm()
    {
        return redirect()->route('home')->with('buka', 'login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validateWithBag('login', [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Batas percobaan: 5 kali per menit untuk kombinasi email + alamat IP.
        $kunci = 'login:' . Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()
                ->withErrors(['login' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."], 'login')
                ->onlyInput('email');
        }

        // Jika sudah ada sesi login, Auth::attempt() menggantikannya dengan akun baru
        // (selama kredensial benar). Jika salah, sesi lama tidak berubah.
        if (Auth::attempt($credentials)) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($kunci, 60);

        return back()
            ->withErrors(['login' => 'Email atau password yang Anda masukkan salah.'], 'login')
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
