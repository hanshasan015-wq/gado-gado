@extends('layouts.pelanggan')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-8">

    {{-- ======================================================= --}}
    {{-- 1. HEADER HALAMAN KERANJANG --}}
    {{-- ======================================================= --}}
    <div>
        <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
            🛒 <span>Keranjang Saya</span>
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Periksa kembali pesanan Anda sebelum checkout.
        </p>
    </div>

    {{-- ======================================================= --}}
    {{-- 2. PENGECEKAN DATA KERANJANG --}}
    {{-- ======================================================= --}}
    @if($carts->count() == 0)

        {{-- A. TAMPILAN JIKA KERANJANG KOSONG --}}
        <div class="bg-white border border-dashed border-slate-200 rounded-3xl p-12 text-center space-y-4 shadow-sm">
            <div class="text-5xl">🍲</div>

            <div>
                <p class="text-lg font-semibold text-slate-700">
                    Keranjang masih kosong
                </p>
                <p class="text-sm text-slate-400">
                    Yuk tambahkan menu Gado-Gado favoritmu
                </p>
            </div>

            <!-- Tombol kembali melihat menu -->
            <a href="/pelanggan/home"
               class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-6 py-2.5 rounded-full transition">
                Lihat Menu
            </a>
        </div>

    @else

        {{-- B. TAMPILAN JIKA KERANJANG TERISI --}}
        {{-- Layout Grid: 1 kolom (Mobile), 3 kolom (Desktop -> 2 kolom item, 1 kolom ringkasan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ======================================================= --}}
            {{-- 3. DAFTAR ITEM KERANJANG (KOLOM KIRI) --}}
            {{-- ======================================================= --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Inisialisasi variabel total harga --}}
                @php $total = 0; @endphp

                {{-- Looping data keranjang --}}
                @foreach($carts as $c)
                    @php
                        // Menghitung subtotal per item (harga * kuantitas)
                        $subtotal = $c->product->price * $c->quantity;
                        // Menambahkan subtotal ke variabel total keseluruhan
                        $total += $subtotal;
                    @endphp

                    <!-- KARTU ITEM -->
                    <div class="flex items-center gap-4 bg-white border border-slate-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition">

                        {{-- Ikon/Gambar Dummy Produk --}}
                        <div class="w-14 h-14 bg-amber-50 rounded-xl overflow-hidden flex items-center justify-center shrink-0">

                            @if($c->product->image)
                                <img 
                                    src="{{ asset('storage/' . $c->product->image) }}" 
                                    alt="{{ $c->product->name }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <span class="text-2xl">🥗</span>
                            @endif

                        </div>

                        {{-- Detail Informasi Produk --}}
                        <div class="flex-1 min-w-0">

                            <!-- Baris Atas: Nama Produk & Subtotal -->
                            <div class="flex justify-between gap-3">
                                <h4 class="font-semibold text-slate-800 truncate">
                                    {{ $c->product->name }}
                                </h4>

                                <span class="font-bold text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($subtotal) }}
                                </span>
                            </div>

                            <!-- Baris Tengah: Harga Satuan -->
                            <p class="text-xs text-slate-400 mt-1">
                                Rp {{ number_format($c->product->price) }} / item
                            </p>

                            <!-- Baris Bawah: Aksi (Kuantitas & Hapus) -->
                            <div class="flex items-center justify-between mt-3">

                                {{-- Kontrol Kuantitas --}}
                                <div class="flex items-center gap-2">
                                    <!-- Tombol Kurang -->
                                    <a href="/pelanggan/cart/decrease/{{ $c->product_id }}"
                                       class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center font-bold">
                                        -
                                    </a>

                                    <!-- Angka Kuantitas -->
                                    <span class="w-6 text-center font-semibold text-sm">
                                        {{ $c->quantity }}
                                    </span>

                                    <!-- Tombol Tambah -->
                                    <a href="/pelanggan/cart/increase/{{ $c->product_id }}"
                                       class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center font-bold">
                                        +
                                    </a>
                                </div>

                                {{-- Tombol Hapus Produk dari Keranjang --}}
                                <a href="/pelanggan/cart/remove/{{ $c->product_id }}"
                                   class="text-red-500 hover:text-red-600 text-sm font-medium">
                                    Hapus
                                </a>

                            </div>
                        </div>

                    </div>
                    <!-- END KARTU ITEM -->
                @endforeach

            </div>

            {{-- ======================================================= --}}
            {{-- 4. RINGKASAN PESANAN (KOLOM KANAN / SIDEBAR) --}}
            {{-- ======================================================= --}}
            {{-- Class 'lg:sticky lg:top-20' membuat box ini melayang/mengikuti saat di-scroll ke bawah --}}
            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm space-y-6 lg:sticky lg:top-20">

                <h3 class="text-lg font-bold text-slate-800 border-b pb-3">
                    Ringkasan
                </h3>

                <div class="space-y-3 text-sm">

                    <!-- Total Item (Menjumlahkan kolom quantity dari koleksi keranjang) -->
                    <div class="flex justify-between text-slate-600">
                        <span>Total Item</span>
                        <span class="font-semibold text-slate-800">
                            {{ $carts->sum('quantity') }}
                        </span>
                    </div>

                    <!-- Informasi Ongkos Kirim -->
                    <div class="flex justify-between text-slate-600">
                        <span>Ongkir</span>
                        <span class="text-xs bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full">
                            dihitung saat checkout
                        </span>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Total Harga Keseluruhan -->
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-slate-700">Total</span>
                        <span class="text-xl font-bold text-amber-600">
                            Rp {{ number_format($total) }}
                        </span>
                    </div>

                </div>
                
                <form action="/pelanggan/checkout" method="POST">
                    @csrf

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-slate-600">
                            Pesan untuk penjual (opsional)
                        </label>

                        <textarea 
                            name="note"
                            rows="3"
                            class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-green-200"
                            placeholder="Contoh: jangan pakai pedas"
                        ></textarea>
                    </div>

                    <button type="submit"
                        class="block w-full mt-4 text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition">
                        Checkout
                    </button>
                </form>

            </div>

        </div>

    @endif

</div>
@endsection