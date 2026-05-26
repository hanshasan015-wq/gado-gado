<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * PaymentController
 * * Mengelola proses konfirmasi pembayaran dan unggah bukti transfer dari sisi pelanggan.
 */
class PaymentController extends Controller
{
    /**
     * Mengonfirmasi pesanan tanpa unggah bukti (misal: metode pembayaran otomatis/tunai).
     * * @param  int|string $id  ID dari pesanan (Order)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function confirm($id)
    {
        // Mencari pesanan berdasarkan ID DAN harus milik user yang sedang login.
        // Ini adalah proteksi penting (anti-IDOR) agar user tidak bisa mengubah pesanan orang lain lewat URL.
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Memperbarui status pesanan menjadi menunggu konfirmasi dari admin
        $order->update([
            'status' => 'waiting_confirmation'
        ]);

        // Kembali ke halaman sebelumnya dengan membawa pesan sukses
        return back()->with('success', 'Menunggu verifikasi admin');
    }

    /**
     * Memproses unggah bukti pembayaran (transfer manual).
     * * @param  Request $request
     * @param  int|string $id  ID dari pesanan (Order)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function upload(Request $request, $id)
    {
        // Memastikan pesanan yang akan diunggah buktinya adalah benar milik user yang tersertifikasi
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Validasi file kiriman: Wajib diisi, berupa gambar, format spesifik, dan ukuran maksimal 2MB (2048 KB)
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Mengambil file dari request form
        $file = $request->file('payment_proof');
        
        // Membuat nama file unik menggunakan timestamp waktu untuk menghindari duplikasi nama file di storage
        $filename = time() . '_' . $file->getClientOriginalName();
        
        // Pindahkan file langsung ke folder public/payment_proofs
        $file->move(public_path('payment_proofs'), $filename);

        // Memperbarui data pesanan di database dengan nama file baru dan mengubah statusnya
        $order->update([
            'payment_proof' => $filename,
            'status'        => 'waiting_confirmation'
        ]);

        // Kembali ke halaman detail/riwayat pesanan dengan notifikasi flash
        return back()->with('success', 'Bukti pembayaran berhasil diupload');
    }
}