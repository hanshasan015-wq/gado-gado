<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * UserController
 * * Mengelola manajemen akun pengguna (User/Pelanggan) yang dikontrol langsung oleh Admin.
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna dengan filter role 'user'.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua user yang memiliki role 'user' dari yang paling baru didaftarkan
        $users = User::where('role', 'user')->latest()->get();
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan formulir pengubahan data user tertentu.
     * * @param  int|string $id  ID dari user yang akan diubah
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        // Mencari data user, memicu error 404 jika ID tidak valid
        $user = User::findOrFail($id);
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data profil pengguna di database.
     * * @param  Request $request
     * @param  int|string $id  ID dari user yang diperbarui
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input form perubahan data profil user
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:15',
            'address' => 'nullable|string',
        ]);

        // 2. Mengambil baris data target
        $user = User::findOrFail($id);

        // 3. Mengompilasi dan mengeksekusi perubahan data
        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diupdate');
    }

    /**
     * Menghapus akun pengguna dari sistem secara permanen.
     * * @param  int|string $id  ID dari user yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Menemukan entitas user sekaligus mengeksekusi fungsi hapus (chaining method)
        User::findOrFail($id)->delete();

        return back()->with('success', 'User berhasil dihapus');
    }

    /**
     * Menampilkan formulir pembuatan pengguna baru secara manual oleh admin.
     * * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Memproses pendaftaran akun pengguna baru dari sisi admin.
     * * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi input pembentukan akun baru
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:15',
            'address' => 'nullable|string',
        ]);

        // 2. Alur Penanganan Error (Try-Catch Block) untuk mengamankan proses input database
        try {
            User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password), // Mengamankan kata sandi dengan enkripsi Hash
                'phone'    => $request->phone,
                'address'  => $request->address,
                'role'     => 'user', // Mengunci hak akses akun yang dibuat lewat sini sebagai 'user'
            ]);

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil ditambahkan');

        } catch (\Throwable $e) {
            // JIKA GAGAL: Mengembalikan admin ke form awal beserta isian sebelumnya (withInput)
            // agar admin tidak perlu mengetik ulang seluruh data dari awal.
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan user');
        }
    }
}