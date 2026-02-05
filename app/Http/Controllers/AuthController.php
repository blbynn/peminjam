<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        // Jika sudah login, redirect ke dashboard
        if (session()->has('pengguna')) {
            return redirect()->route('dashboard');
        }
        return view('auth/login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $pengguna = Pengguna::where('username', $credentials['username'])->first();

        if ($pengguna && Hash::check($credentials['password'], $pengguna->password)) {
            session(['pengguna' => $pengguna]);
            LogActivityService::log('login', 'auth', 'Login berhasil: ' . $pengguna->username);
            return redirect()->route('dashboard')->with('success', 'Login berhasil!');
        }

        LogActivityService::log('login', 'auth', 'Login gagal untuk username: ' . $credentials['username']);
        return back()
            ->withErrors(['login' => 'Username atau password salah.'])
            ->withInput($request->only('username'));
    }

    public function logout()
    {
        $username = session('pengguna')->username ?? 'Unknown';
        LogActivityService::log('logout', 'auth', 'Logout: ' . $username);
        session()->forget('pengguna');
        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}

