@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    {{-- HEADER: Judul dan Deskripsi Singkat Dashboard --}}
    <div class="border-b border-slate-100 pb-5">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight flex items-center gap-2">
            <span>📊</span> Dashboard Penjualan
        </h1>
        <p class="text-slate-500 text-xs sm:text-sm mt-1">
            Ringkasan data pendapatan dan status pemesanan Gado-Gado Bu Nurseha terkini.
        </p>
    </div>

    {{-- STATS CARDS: Ringkasan Angka Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        {{-- Card: Total Pendapatan (Format Rupiah) --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center justify-between group hover:border-emerald-200 transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Pendapatan</span>
                <span class="text-xl sm:text-2xl font-black text-emerald-600 tracking-tight block">
                    Rp {{ number_format($pendapatan) }}
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 text-xl flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition">
                💰
            </div>
        </div>

        {{-- Card: Total Seluruh Order --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center justify-between group hover:border-sky-200 transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Order</span>
                <span class="text-xl sm:text-2xl font-black text-sky-600 tracking-tight block">
                    {{ $totalOrder }} <span class="text-xs font-medium text-slate-400">nota</span>
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 text-xl flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition">
                📦
            </div>
        </div>

        {{-- Card: Jumlah Order Status Pending --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center justify-between group hover:border-amber-200 transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Pending</span>
                <span class="text-xl sm:text-2xl font-black text-amber-600 tracking-tight block">
                    {{ $orderPending }} <span class="text-xs font-medium text-slate-400">nota</span>
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 text-xl flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition">
                ⏳
            </div>
        </div>

        {{-- Card: Jumlah Order Status Paid/Lunas --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center justify-between group hover:border-indigo-200 transition">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Paid</span>
                <span class="text-xl sm:text-2xl font-black text-indigo-600 tracking-tight block">
                    {{ $orderPaid }} <span class="text-xs font-medium text-slate-400">nota</span>
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 text-xl flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition">
                ✅
            </div>
        </div>

    </div>

    {{-- SECTION: Visualisasi Alur Status Order --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
            <span>📌</span> Alur Status Order Saat Ini
        </h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
            
            {{-- Status: Belum Bayar --}}
            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 px-4 py-3 rounded-xl">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                <div class="text-sm">
                    <span class="text-slate-400 block text-xs">Belum Bayar (Pending)</span>
                    <span class="font-bold text-slate-700 text-base">{{ $orderPending }} Pesanan</span>
                </div>
            </div>

            {{-- Status: Menunggu Konfirmasi (Dengan Animasi Pulse) --}}
            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 px-4 py-3 rounded-xl">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0 animate-pulse"></span>
                <div class="text-sm">
                    <span class="text-slate-400 block text-xs">Menunggu Konfirmasi</span>
                    <span class="font-bold text-slate-700 text-base">{{ $orderWaiting }} Pesanan</span>
                </div>
            </div>

            {{-- Status: Lunas --}}
            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 px-4 py-3 rounded-xl">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                <div class="text-sm">
                    <span class="text-slate-400 block text-xs">Lunas (Paid)</span>
                    <span class="font-bold text-slate-700 text-base">{{ $orderPaid }} Pesanan</span>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection