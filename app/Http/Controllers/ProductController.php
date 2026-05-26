<?php

namespace App\Http\Controllers;

use App\Models\Product;

/**
 * ProductController
 * * Mengelola logika yang berkaitan dengan tampilan dan detail produk bagi pelanggan.
 */
class ProductController extends Controller
{
    /**
     * Menampilkan detail produk berdasarkan ID.
     * 
     * @param  int|string $id  ID unik produk yang dicari
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Mencari data produk berdasarkan ID. 
        // findOrFail akan secara otomatis mengembalikan response 404 (Not Found) 
        // jika ID yang diminta tidak ditemukan di database, sehingga mencegah error aplikasi.
        $product = Product::findOrFail($id);

        // Mengembalikan view detail produk yang terletak di folder 'pelanggan'
        // 'compact' digunakan untuk mengirimkan variabel $product ke dalam view tersebut.
        return view('pelanggan.product-detail', compact('product'));
    }
}