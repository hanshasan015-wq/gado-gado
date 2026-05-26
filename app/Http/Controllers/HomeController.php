<?php

namespace App\Http\Controllers;

use App\Models\Product;

/**
 * HomeController
 * * Bertanggung jawab untuk mengatur alur data pada halaman utama aplikasi.
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman index secara umum.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil seluruh data produk dan diurutkan dari yang terbaru (created_at descending)
        $products = Product::latest()->get();
        
        // Mengarahkan ke view 'home' dengan membawa variabel data 'products'
        return view('home', compact('products'));
    }

    /**
     * Menampilkan halaman beranda khusus untuk sisi pelanggan (customer).
     * * @return \Illuminate\View\View
     */
    public function home()
    {
        // Mengambil data produk dengan beberapa metode (chaining query) yang spesifik:
        $products = Product::with('category') // Eager loading relasi 'category' untuk menghindari masalah N+1 query
            ->active() // Menggunakan local scope 'active' (biasanya untuk memfilter produk yang statusnya aktif saja)
            ->latest() // Mengurutkan data berdasarkan yang paling baru ditambahkan
            ->take(3)  // Membatasi hasil query agar hanya mengambil 3 data produk teratas
            ->get();   // Mengeksekusi query dan menyimpan hasilnya dalam bentuk Collection

        // Mengarahkan ke view 'home' yang berada di dalam folder 'pelanggan'
        // dan membawa variabel data 'products' yang sudah difilter
        return view('pelanggan.home', compact('products'));
    }
}