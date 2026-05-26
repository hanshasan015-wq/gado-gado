<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * CategoryPageController
 * * Mengatur halaman kategori produk dan menampilkan produk berdasarkan kategori tertentu.
 */
class CategoryPageController extends Controller
{
    /**
     * Menampilkan semua daftar kategori yang tersedia.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua data kategori dari database
        $categories = Category::all();

        // Mengarahkan ke halaman index kategori di dalam folder pelanggan/categories
        return view('pelanggan.categories.index', compact('categories'));
    }

    /**
     * Menampilkan produk-produk yang termasuk dalam kategori tertentu berdasarkan slug.
     * * @param  string $slug  String unik pengganti ID pada URL (misal: 'tas-pria')
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // Mencari kategori berdasarkan field 'slug'.
        // Menggunakan firstOrFail agar otomatis memunculkan error 404 jika slug tidak valid.
        $category = Category::where('slug', $slug)->firstOrFail();

        // Mengambil seluruh produk yang memiliki 'category_id' sesuai dengan kategori yang ditemukan
        $products = Product::where('category_id', $category->id)->get();

        // Mengirimkan data kategori dan daftar produknya ke view detail kategori
        return view('pelanggan.categories.show', compact('category', 'products'));
    }
}