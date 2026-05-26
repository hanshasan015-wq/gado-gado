<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * OrderController (Admin)
 * * Bertanggung jawab mengelola seluruh data transaksi masuk dari sisi Admin, 
 * * meliputi rekapitulasi pesanan, pengecekan detail, hingga pembaruan status pengiriman/pembayaran.
 */
class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan dari seluruh pelanggan.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil semua data pesanan secara global.
        // Eager Loading 'with("user")' memastikan pemanggilan relasi nama pembeli tidak menyebabkan N+1 Query issue
        // (yaitu query database yang berulang-ulang di dalam looping tabel Admin).
        $orders = Order::with('user')->latest()->get();
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan informasi detail dari suatu transaksi (nota, item, jumlah, harga).
     * 
     * @param  int|string $id  ID pesanan spesifik
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Mencari pesanan berdasarkan ID, sekaligus memuat struktur relasi bertingkat:
        // Order -> memiliki banyak OrderDetail -> setiap OrderDetail terhubung ke satu Product.
        $order = Order::with('orderDetails.product')->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status perjalanan pesanan (misal: 'pending' -> 'paid' -> 'shipped').
     * 
     * @param  Request $request
     * @param  int|string $id  ID pesanan yang statusnya diubah
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        // Memastikan bahwa pesanan yang akan diubah statusnya valid dan ada di database
        $order = Order::findOrFail($id);

        // Memperbarui kolom 'status' dengan data (value dropdown) yang dikirimkan dari form Admin
        // Catatan: Pastikan inputan 'status' dari form HTML (Blade) nama atribut name-nya adalah 'status'.
        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status diperbarui');
    }
}