<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Cek role: Jika admin, arahkan ke route /admin
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin')->with('success', 'Selamat datang kembali, Admin!');
            }

            // PERBAIKAN: Jika customer, arahkan ke halaman utama (root '/')
            // Sebelumnya '/katalog' yang membuat error Not Found
            return redirect()->intended('/')->with('success', 'Berhasil masuk! Selamat berbelanja.');
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}