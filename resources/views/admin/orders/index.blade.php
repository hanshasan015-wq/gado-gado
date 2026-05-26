@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    
    {{-- HEADER: Judul Halaman dan Deskripsi --}}
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Daftar Pesanan Masuk</h3>
        <p class="text-sm text-gray-500">Pantau, proses, dan kelola semua transaksi pembelian pelanggan di sini.</p>
    </div>

    {{-- ALERT: Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- TABLE: Daftar Pesanan --}}
    <div class="overflow-x-auto rounded-lg border border-gray-100">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-4 font-medium">Kode Pesanan</th>
                    <th class="py-3.5 px-4 font-medium">Pelanggan</th>
                    <th class="py-3.5 px-4 font-medium">Total Bayar</th>
                    <th class="py-3.5 px-4 font-medium text-center">Status Pembayaran</th>
                    <th class="py-3.5 px-4 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            
            <tbody class="text-gray-600 text-sm divide-y divide-gray-100">
                @forelse($orders as $o)
                <tr class="hover:bg-gray-50/50 transition-all">
                    {{-- Kolom: Kode Pesanan (Format Badge Mono) --}}
                    <td class="py-4 px-4">
                        <span class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded text-xs tracking-wider">
                            {{ $o->order_code }}
                        </span>
                    </td>
                    
                    {{-- Kolom: Nama Pelanggan --}}
                    <td class="py-4 px-4 font-medium text-gray-900">
                        {{ $o->user->name }}
                    </td>
                    
                    {{-- Kolom: Harga (Format Rupiah) --}}
                    <td class="py-4 px-4 font-semibold text-[#1e4636]">
                        Rp {{ number_format($o->total_price, 0, ',', '.') }}
                    </td>
                    
                    {{-- Kolom: Status Pembayaran (Logika Pewarnaan Berdasarkan String Status) --}}
                    <td class="py-4 px-4 text-center">
                        @if(str_contains(strtolower($o->status), 'pending'))
                            {{-- Status: Menunggu Pembayaran --}}
                            <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold rounded-full">
                                {{ $o->status }}
                            </span>
                        @elseif(str_contains(strtolower($o->status), 'proses') || str_contains(strtolower($o->status), 'settlement'))
                            {{-- Status: Sedang Diproses / Midtrans Settlement --}}
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold rounded-full">
                                {{ $o->status }}
                            </span>
                        @elseif(str_contains(strtolower($o->status), 'selesai') || str_contains(strtolower($o->status), 'success'))
                            {{-- Status: Berhasil / Lunas --}}
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-full">
                                {{ $o->status }}
                            </span>
                        @else
                            {{-- Status: Batal / Gagal / Expired --}}
                            <span class="px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-full">
                                {{ $o->status }}
                            </span>
                        @endif
                    </td>
                    
                    {{-- Kolom: Tombol Navigasi Detail --}}
                    <td class="py-4 px-4 text-center">
                        <a href="{{ route('admin.orders.show', $o->id) }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 text-gray-700 hover:bg-gray-100 border border-gray-200 text-xs font-medium rounded-lg transition-all shadow-sm" 
                           title="Lihat Detail Pesanan">
                            <i class="fa-solid fa-eye text-xs text-gray-400"></i>
                            <span>Detail</span>
                        </a>
                    </td>
                </tr>
                @empty
                {{-- TAMPILAN JIKA TIDAK ADA DATA PESANAN --}}
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-400">
                        <i class="fa-solid fa-receipt text-3xl mb-2 block"></i>
                        Belum ada riwayat transaksi masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection