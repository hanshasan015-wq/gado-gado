<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/**
 * AuthController
 * * Mengelola sistem autentikasi pengguna mulai dari login, registrasi, hingga logout.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan formulir login.
     * * @return \Illuminate\View\View
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses permintaan login pengguna.
     * * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Mengambil input email dan password saja dari request
        $credentials = $request->only('email', 'password');

        // Melakukan percobaan login (Authentication attempt)
        if (Auth::attempt($credentials)) {
            // Mencegah Session Fixation Attack dengan meregenerasi ID sesi
            $request->session()->regenerate();

            $user = Auth::user();

            // LOGIKA REDIRECT BERDASARKAN ROLE
            // Memisahkan halaman tujuan antara Admin dan Pelanggan biasa
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('pelanggan.home');
        }

        // Jika gagal, kembali ke halaman sebelumnya dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    /**
     * Menampilkan formulir registrasi.
     * * @return \Illuminate\View\View
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran pengguna baru.
     * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // 1. Validasi input pengguna
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:15', // Tambahkan validasi phone
            'address'  => 'required|string',         // Tambahkan validasi address
            'password' => 'required|min:6|confirmed',
        ]);

        // 2. Membuat data user baru di database
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,     // Simpan phone
            'address'  => $request->address,   // Simpan address
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan'          // Role default
        ]);

        // 3. Redirect ke login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login');
    }

    /**
     * Melakukan proses keluar sistem (logout).
     * * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Menghapus status login pengguna
        Auth::logout();

        // Menghancurkan data di sesi saat ini
        $request->session()->invalidate();

        // Meregenerasi token CSRF untuk keamanan sesi berikutnya
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}