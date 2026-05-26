<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB; // Catatan: Facade DB di-import namun saat ini belum digunakan di dalam metode.

/**
 * DashboardController
 * * Bertanggung jawab untuk menyajikan data statistik dan rekapitulasi pada halaman utama panel Admin.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin beserta kalkulasi datanya.
     * * @return \Illuminate\View\View
     */
    public function index()
{
    return view('admin.dashboard', [
        // feedback
        'unreadFeedback' => Feedback::where('status', 'unread')->count(),

        // statistik utama
        'totalProduk'  => Product::count(),
        'totalUser'    => User::where('role', 'user')->count(),
        'totalOrder'   => Order::count(),

        // pendapatan (INI YANG DIPERLUKAN)
        'pendapatan'   => Order::where('status', 'paid')->sum('total_price'),

        // status order
        'orderPending' => Order::where('status', 'pending')->count(),
        'orderPaid'    => Order::where('status', 'paid')->count(),
        'orderWaiting' => Order::where('status', 'waiting_confirmation')->count(),
    ]);
}
}