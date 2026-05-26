@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- 1. HEADER: Tombol Kembali, Judul, dan Status Utama --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <a href="/admin/orders"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-slate-600 uppercase tracking-wider transition mb-2 group">
                {{-- Icon Arrow Left --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 group-hover:-translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Pesanan
            </a>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Detail Transaksi</h1>
        </div>

        {{-- Logika Badge Status Teratas --}}
        <div class="space-y-3">
            @if($order->status == 'pending')
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Menunggu Pembayaran
                </span>
            @elseif($order->status == 'waiting_confirmation')
                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-800 text-xs font-bold px-3 py-1.5 rounded-full border border-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                    Menunggu Konfirmasi
                </span>
            @elseif($order->status == 'paid')
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-full border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Pembayaran Berhasil
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-800 text-xs font-bold px-3 py-1.5 rounded-full border border-rose-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Pesanan Dibatalkan
                </span>
            @endif
        </div>
    </div>

    {{-- 2. MAIN GRID: Pembagian Info Nota & Daftar Produk --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- SISI KIRI (Col 1): Info Ringkas & Form Update Status --}}
        <div class="space-y-6">

            {{-- Card: Informasi Dasar Nota --}}
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider border-b border-slate-50 pb-2">Informasi Nota</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-slate-400 block text-xs">Kode Pesanan</span>
                        <span class="font-mono font-bold text-slate-800 bg-slate-50 px-2 py-0.5 rounded border border-slate-200 inline-block mt-0.5">
                            {{ $order->order_code }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-xs">Nama Pelanggan</span>
                        <span class="font-semibold text-slate-700">{{ $order->user->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-xs">Total Tagihan</span>
                        <span class="font-extrabold text-base text-emerald-600">
                            Rp {{ number_format($order->total_price) }}
                        </span>
                    </div>
                    <div class="mt-4 p-4 bg-gray-50 rounded">
                        <h4 class="font-semibold text-gray-700">Pesan dari Pembeli</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $order->note ?? 'Tidak ada pesan' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Card: Aksi Update Status Manual --}}
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider">Aksi Kelola Status</h3>
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="space-y-3">
                    @csrf
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Pending (Belum Bayar)</option>
                        <option value="waiting_confirmation" {{ $order->status == 'waiting_confirmation' ? 'selected' : '' }}>🔍 Menunggu Konfirmasi</option>
                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>✅ Paid (Sudah Bayar)</option>
                        <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>❌ Canceled (Batal)</option>
                    </select>
                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm py-2.5 px-4 rounded-xl transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- SISI KANAN (Col 2): Daftar Produk & Bukti Bayar --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            
            {{-- Bagian Tabel Produk --}}
            <div class="p-5 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                    <span>📋</span> Menu yang Dipesan
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-right">Harga Satuan</th>
                            <th class="px-6 py-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($order->orderDetails as $d)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 font-bold text-slate-800">{{ $d->product->name }}</td>
                                <td class="px-6 py-4 text-center text-slate-500 font-mono">{{ $d->quantity }}</td>
                                <td class="px-6 py-4 text-right text-slate-500">Rp {{ number_format($d->price) }}</td>
                                <td class="px-6 py-4 text-right font-bold text-slate-700">Rp {{ number_format($d->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan Total Dibawah Tabel --}}
            <div class="bg-slate-50/50 p-5 border-t border-slate-100 flex justify-between items-center px-6">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ringkasan Nilai Akhir</span>
                <span class="text-lg font-black text-slate-800">Total: Rp {{ number_format($order->total_price) }}</span>
            </div>

            {{-- Section: Verifikasi Bukti Transfer (Hanya Muncul Jika File Ada) --}}
            @if($order->payment_proof)
                <div class="p-6 border-t border-slate-100 bg-slate-50/30 space-y-4">
                    <h5 class="font-bold text-slate-800 flex items-center gap-2">
                        <span>📎</span> Bukti Transfer Pelanggan
                    </h5>
                    
                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <img src="{{ asset('payment_proofs/' . $order->payment_proof) }}" alt="Bukti Bayar" class="w-full h-auto rounded-lg shadow-sm">
                            alt="Bukti Bayar" 
                            class="w-full h-auto rounded-lg shadow-sm">
                        
                        {{-- Tombol Aksi Verifikasi Cepat --}}
                        <div class="space-y-3">
                            <p class="text-xs text-slate-500 italic">* Pastikan nominal pada gambar sesuai dengan total tagihan sebelum konfirmasi.</p>
                            <form method="POST" action="/admin/orders/{{ $order->id }}/update-status" class="flex gap-2">
                                @csrf
                                <button name="status" value="paid" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                    ✔ Verifikasi Lunas
                                </button>
                                <button name="status" value="rejected" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                    ❌ Tolak Pembayaran
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection