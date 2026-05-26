<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Cart;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/**
 * CheckoutController
 * * Mengelola proses transformasi data dari keranjang belanja (Cart) menjadi transaksi (Order & OrderDetail).
 */
class CheckoutController extends Controller
{
    /**
     * Memproses checkout belanjaan pelanggan.
     * * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function checkout(Request $request)
    {
        // 1. Mengambil data user yang sedang login
        $user = Auth::user();

        // 2. Mengambil semua item di keranjang user beserta relasi produknya (Eager Loading)
        $carts = $user->carts()->with('product')->get();

        // 3. Validasi Keamanan: Jika keranjang kosong, gagalkan proses dan kembali
        if ($carts->count() == 0) {
            return back()->with('error', 'Keranjang kosong');
        }

        // 4. Menghitung total harga seluruh item di keranjang menggunakan closure function
        $total = $carts->sum(function ($c) {
            return $c->product->price * $c->quantity;
        });

        // 5. Membuat data induk pesanan (Order)
        $order = Order::create([
            'user_id'     => $user->id,
            'order_code'  => 'ORD-' . strtoupper(Str::random(8)), // Menghasilkan kode unik acak, misal: ORD-A1B2C3D4
            'total_price' => $total,
            'status'      => 'pending', // Status awal pesanan sebelum dibayar
            'order_date'  => now(),     // Mengambil timestamp waktu saat ini
            'note'        => $request->note
        ]);

        // 6. Memindahkan setiap item dari keranjang ke dalam tabel detail pesanan (OrderDetail)
        foreach ($carts as $c) {
            OrderDetail::create([
                'order_id'   => $order->id,
                'product_id' => $c->product_id,
                'quantity'   => $c->quantity,
                'price'      => $c->product->price, // Mengunci harga produk saat ini (snapshot) agar tidak terpengaruh jika kelak harga produk berubah
                'subtotal'   => $c->product->price * $c->quantity
            ]);
        }

        // 7. Mengosongkan keranjang belanja user setelah sukses membuat pesanan
        Cart::where('user_id', $user->id)->delete();

        // 8. Mengarahkan pelanggan ke halaman riwayat pesanan dengan pesan sukses
        return redirect('/pelanggan/orders')
            ->with('success', 'Checkout berhasil');
    }
}