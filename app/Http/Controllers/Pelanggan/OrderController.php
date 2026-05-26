<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

/**
 * OrderController
 * * Mengelola riwayat pesanan (order) dari sisi pelanggan, termasuk melihat daftar, detail, dan menghapus riwayat.
 */
class OrderController extends Controller
{
    /**
     * Menampilkan semua daftar pesanan milik pelanggan yang sedang login.
     * * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil data pesanan dengan teknik Nested Eager Loading ('orderDetails.product').
        // Ini akan langsung memuat data Order, OrderDetail, dan Product sekaligus untuk menghindari masalah N+1 Query.
        $orders = Order::with('orderDetails.product')
            ->where('user_id', Auth::id()) // Proteksi agar hanya mengambil data milik user yang sedang login
            ->latest()                     // Mengurutkan dari pesanan terbaru
            ->get();                       // Eksekusi query menjadi sebuah Collection

        // Mengirim data orders ke view index riwayat pesanan pelanggan
        return view('pelanggan.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail dari satu pesanan spesifik.
     * * @param  int|string $id  ID dari pesanan yang ingin dilihat
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Mencari detail pesanan spesifik dengan memuat relasi produknya.
        // Menggunakan kombinasi 'where' dan 'findOrFail' sebagai validasi ganda keandalan data dan keamanan.
        $order = Order::with('orderDetails.product')
            ->where('user_id', Auth::id()) // Proteksi krusial: mencegah user melihat nota/pesanan milik user lain via URL
            ->findOrFail($id);             // Jika ID salah atau bukan milik user tersebut, otomatis return error 404

        // Mengirim data pesanan tunggal ke view detail order
        return view('pelanggan.orders.show', compact('order'));
    }

    /**
     * Menghapus pesanan dari riwayat pelanggan (soft delete / hard delete tergantung konfigurasi model).
     * * @param  int|string $id  ID dari pesanan yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Memastikan data yang dicari ada dan benar-benar milik user aktif sebelum dieksekusi
        $order = Order::where('user_id', auth()->id())->findOrFail($id);

        // Menghapus data pesanan dari database
        $order->delete();

        // Mengarahkan kembali ke halaman utama riwayat pesanan dengan membawa pesan sukses
        return redirect()->route('pelanggan.orders')
            ->with('success', 'Pesanan berhasil dihapus dari riwayat');
    }
}