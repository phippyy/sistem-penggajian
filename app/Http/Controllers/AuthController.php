<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * TAMPILKAN FORM LOGIN
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * PROSES LOGIN
     */
    public function login(Request $request)
    {
        
        // validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // attempt login pakai username
        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {

            // regenerate session (anti session fixation)
            $request->session()->regenerate();

            // cek role
            if (auth()->user()->role === 'admin') {
                return redirect()->route('dashboard');
            }

            if (auth()->user()->role === 'karyawan') {
                return redirect()->route('karyawan.dashboard');
            }

            // fallback kalau role aneh
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Role user tidak dikenali');
        }

        return back()->with('error', 'Username atau password salah');
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}