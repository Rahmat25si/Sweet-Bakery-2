<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('beranda');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'login_as' => 'required|in:admin,pelanggan',
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            // Pastikan role akun sesuai dengan tab opsi yang dipilih
            if (Auth::user()->role !== $credentials['login_as']) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $label = $credentials['login_as'] === 'admin' ? 'Admin' : 'Pelanggan';
                return back()->withErrors([
                    'email' => "Akun ini tidak terdaftar sebagai {$label}. Silakan pilih opsi login yang sesuai.",
                ])->onlyInput('email', 'login_as');
            }

            $request->session()->regenerate();

            return Auth::user()->role === 'admin'
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->route('beranda');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email', 'login_as');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
