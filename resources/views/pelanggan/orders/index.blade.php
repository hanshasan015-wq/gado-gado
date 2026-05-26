@extends('layouts.pelanggan')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-8">

    {{-- ======================================================= --}}
    {{-- 1. HEADER HALAMAN --}}
    {{-- ======================================================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                📜 <span>Riwayat Pesanan</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Pantau status dan lihat kembali pesanan yang pernah Anda buat.
            </p>
        </div>
    </div>

    {{-- ======================================================= --}}
    {{-- 2. PENGECEKAN DATA PESANAN --}}
    {{-- ======================================================= --}}
    @if($orders->count() == 0)
        
        <div class="bg-white border border-dashed border-slate-200 rounded-3xl p-12 text-center space-y-4 shadow-sm">
            <div class="text-5xl">📄</div>
            <div>
                <p class="text-lg font-semibold text-slate-700">Belum ada pesanan</p>
                <p class="text-sm text-slate-400">Anda belum pernah melakukan pemesanan apapun.</p>
            </div>
            <a href="/pelanggan/home" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-6 py-2.5 rounded-full transition">
                Mulai Belanja
            </a>
        </div>

    @else

        {{-- ======================================================= --}}
        {{-- 3. DAFTAR PESANAN --}}
        {{-- ======================================================= --}}
        <div class="grid grid-cols-1 gap-4">
            @foreach($orders as $order)
                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col md:flex-row md:items-center justify-between gap-6">
                    
                    <!-- Kiri: Info Utama -->
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                            🛍️
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-bold text-slate-800">#{{ $order->id }}</h4>
                                {{-- Badge Status --}}
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider 
                                    {{ $order->status == 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">
                                {{ $order->created_at->format('d M Y, H:i') }} • {{ $order->items_count ?? $order->orderDetails->count() }} Menu
                            </p>
                        </div>
                    </div>

                    <!-- Tengah: Total Harga -->
                    <div class="md:text-right">
                        <p class="text-xs text-slate-400 uppercase font-bold tracking-tighter">Total Bayar</p>
                        <p class="text-lg font-black text-slate-800">Rp {{ number_format($order->total_price) }}</p>
                    </div>

                    <!-- Kanan: Aksi (Detail & Hapus) -->
                    <div class="flex items-center gap-2 border-t md:border-t-0 pt-4 md:pt-0">
                        
                        <!-- Tombol Detail -->
                        <a href="{{ route('pelanggan.orders.show', $order->id) }}" 
                           class="flex-1 md:flex-none text-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                            Lihat Detail
                        </a>

                        {{-- ======================================================= --}}
                        {{-- TOMBOL HAPUS (RIWAYAT) --}}
                        {{-- ======================================================= --}}
                        <form action="{{ route('pelanggan.orders.destroy', $order->id) }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat pesanan ini dari daftar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition group"
                                    title="Hapus Riwayat">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>

                    </div>
                </div>
            @endforeach
        </div>

    @endif

</div>
@endsection