<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * CartController
 * * Mengatur siklus hidup keranjang belanja pelanggan (tambah, lihat, ubah jumlah, dan hapus item).
 */
class CartController extends Controller
{
    /**
     * Menampilkan daftar item yang ada di dalam keranjang belanja pelanggan.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil data keranjang milik user yang sedang login dengan Eager Loading relasi produk
        $carts = auth()->user()->carts()->with('product')->get();
        
        return view('pelanggan.cart.index', compact('carts'));
    }

    /**
     * Menambahkan produk ke dalam keranjang.
     * * @param  int|string $id  ID dari produk yang ingin ditambahkan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add($id)
    {
        // Validasi awal: pastikan produknya memang ada di database
        $product = Product::findOrFail($id);

        // Memeriksa apakah produk tersebut sudah pernah dimasukkan ke keranjang oleh user ini
        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            // JIKA SUDAH ADA: Cukup tambahkan jumlah (quantity) sebanyak 1 secara otomatis
            $cart->increment('quantity');
        } else {
            // JIKA BELUM ADA: Buat baris baru di tabel database dengan kuantitas awal 1
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $id,
                'quantity'   => 1
            ]);
        }

        return back()->with('success', 'Ditambahkan ke keranjang');
    }

    /**
     * Menghapus produk sepenuhnya dari keranjang belanja.
     * * @param  int|string $id  ID dari produk yang ingin dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remove($id)
    {
        // Proteksi keamanan: Hanya menghapus item yang sesuai dengan ID produk DAN milik user aktif
        Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->delete();

        return back();
    }

    /**
     * Menambah kuantitas produk sebanyak 1 item langsung dari halaman keranjang.
     * * @param  int|string $id  ID dari produk yang ingin ditambah jumlahnya
     * @return \Illuminate\Http\RedirectResponse
     */
    public function increase($id)
    {
        // Mencari item di keranjang atau gagalkan dengan error 404 jika tidak valid
        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->firstOrFail();

        // Menggunakan fungsi bawaan Laravel untuk menaikkan nilai kolom 'quantity' sebesar 1
        $cart->increment('quantity');

        return back();
    }

    /**
     * Mengurangi kuantitas produk sebanyak 1 item atau menghapusnya jika kuantitas tersisa 1.
     * * @param  int|string $id  ID dari produk yang ingin dikurangi jumlahnya
     * @return \Illuminate\Http\RedirectResponse
     */
    public function decrease($id)
    {
        // Mencari item di keranjang milik user aktif
        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->firstOrFail();

        // Logika Pengondisian Kuantitas:
        if ($cart->quantity > 1) {
            // Jika jumlah barang masih lebih dari 1, kurangi nilainya sebesar 1
            $cart->decrement('quantity');
        } else {
            // Jika jumlah barang sudah menyentuh angka 1 dan dikurangi lagi,
            // maka item tersebut langsung dihapus dari keranjang agar tidak bernilai 0 atau minus.
            $cart->delete();
        }

        return back();
    }
}