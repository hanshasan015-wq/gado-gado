<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * CategoryController
 * * Mengelola data master kategori produk melalui panel Admin (Create, Read, Update, Delete).
 */
class CategoryController extends Controller
{
    /**
     * Menampilkan halaman daftar semua kategori.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua data kategori dari database, diurutkan dari yang terbaru (descending)
        $categories = Category::latest()->get();
        
        // Mengarahkan ke view list kategori milik admin dengan membawa data 'categories'
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menyimpan data kategori baru ke dalam database.
     * 
     * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Menyimpan seluruh data inputan form secara otomatis (Mass Assignment).
        // PERHATIAN: Pastikan property $fillable pada Model 'Category' sudah diisi
        // (misal: protected $fillable = ['name', 'slug'];) agar baris ini tidak error.
        Category::create($request->all());
        
        return back()->with('success', 'Kategori berhasil ditambah');
    }

    /**
     * Memperbarui data kategori yang sudah ada di database.
     * 
     * @param  Request $request
     * @param  Category $category  Instance model yang otomatis dicari Laravel dari URL (Route Model Binding)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Category $category)
    {
        // Memperbarui data kategori tersebut menggunakan inputan terbaru dari form
        $category->update($request->all());
        
        // UBAH BAGIAN INI: Arahkan kembali ke halaman index (daftar kategori)
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }
    /**
     * Menghapus data kategori spesifik dari database.
     * 
     * @param  Category $category  Instance model yang otomatis dicari Laravel dari URL (Route Model Binding)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Category $category)
    {
        // Menghapus record (baris data) kategori yang terpilih secara permanen
        $category->delete();
        
        return back()->with('success', 'Kategori dihapus');
    }
    /**
     * Menampilkan halaman form untuk mengedit kategori.
     * * @param  Category $category
     * @return \Illuminate\View\View
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }
}