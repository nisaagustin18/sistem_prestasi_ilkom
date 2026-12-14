<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // akun yang belum disetujui admin (aktif = false) tidak bisa masuk
        if (! Auth::attempt($data + ['aktif' => true])) {
            return back()->withErrors(['email' => 'Email/password salah, atau akun belum disetujui admin.'])->onlyInput('email');
        }

        $request->session()->regenerate(); // cegah pencurian sesi

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}