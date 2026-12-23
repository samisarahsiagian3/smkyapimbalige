<?php

namespace App\Http\Controllers;

use App\Models\{Alumni, Berita, Ekstrakurikuler, Galeri, PesanKontak, Pengumuman, Prestasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $q)
    {
        $cred = $q->validate(['username' => 'required', 'password' => 'required']);
        if (Auth::attempt($cred, $q->boolean('remember'))) {
            $q->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
        return back()->withErrors(['username' => 'Username atau kata sandi salah.'])->onlyInput('username');
    }

    public function logout(Request $q)
    {
        Auth::logout();
        $q->session()->invalidate();
        $q->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function dashboard()
    {
        $stat = [
            'Berita' => [Berita::count(), 'fa-newspaper', 'text-emerald-600'],
            'Pengumuman' => [Pengumuman::count(), 'fa-bullhorn', 'text-amber-600'],
            'Prestasi' => [Prestasi::count(), 'fa-trophy', 'text-purple-600'],
            'Ekstrakurikuler' => [Ekstrakurikuler::count(), 'fa-futbol', 'text-rose-600'],
            'Foto Galeri' => [Galeri::count(), 'fa-images', 'text-sky-600'],
            'Alumni Tampil' => [Alumni::where('disetujui', 1)->count(), 'fa-user-graduate', 'text-indigo-600'],
            'Pesan Masuk' => [PesanKontak::count(), 'fa-envelope', 'text-brand-700'],
        ];
        return view('admin.dashboard', compact('stat'));
    }
}

