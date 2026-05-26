<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * ProductController
 * * Mengelola siklus hidup data produk (CRUD) di panel Admin, 
 * * termasuk validasi data dan manajemen file gambar produk.
 */
class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk beserta kategorinya.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua produk dengan Eager Loading 'category' untuk mencegah N+1 Query.
        // Diurutkan berdasarkan yang terbaru.
        $products = Product::with('category')->latest()->get();
        
        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan halaman formulir tambah produk baru.
     * * @return \Illuminate\View\View
     */
    public function create()
    {
        // Mengambil semua kategori untuk opsi pilihan (dropdown) di form input produk
        $categories = Category::all();
        
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru yang dikirim dari formulir ke database.
     * * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi Input: Memastikan data sesuai dengan tipe dan batasan ukuran server
        $request->validate([
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // Maksimal 2MB
        ]);

        $imagePath = null;

        // 2. Manajemen File: Jika admin mengunggah gambar, simpan ke folder storage
        if ($request->hasFile('image')) {
            // Menyimpan file ke dalam folder 'storage/app/public/products'
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // 3. Eksekusi Query: Membuat data produk baru
        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image'       => $imagePath,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Menampilkan formulir edit produk berdasarkan model yang dipilih.
     * * @param  Product $product  Instance model otomatis via Route Model Binding
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
        // Mengambil seluruh kategori untuk keperluan perubahan kategori produk jika diperlukan
        $categories = Category::all();
        
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui data produk dan mengelola penggantian file gambar lama.
     * * @param  Request $request
     * @param  Product $product  Instance model otomatis via Route Model Binding
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validasi Input perubahan data
        $request->validate([
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Mengamankan path gambar lama sebagai nilai default jika tidak ada gambar baru yang diunggah
        $imagePath = $product->image;

        // 2. Alur Penggantian File Gambar (Jika ada gambar baru)
        if ($request->hasFile('image')) {

            // Fitur Pembersihan: Hapus fisik file gambar lama dari server jika filenya ada.
            // Hal ini sangat penting untuk mencegah penumpukan sampah file di penyimpanan server.
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }

            // Simpan file gambar baru yang diunggah
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // 3. Eksekusi Perubahan Data ke Database
        $product->update([
            'name'        => $request->name,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'image'       => $imagePath,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Menghapus data produk dari database.
     * * @param  Product $product  Instance model otomatis via Route Model Binding
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Product $product)
    {
        // Menghapus baris data produk dari database
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus');
    }
}