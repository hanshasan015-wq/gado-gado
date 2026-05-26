@extends('layouts.pelanggan')

@section('content')
<div class="space-y-10">

    {{-- ======================================================= --}}
    {{-- 1. HERO SECTION (BANNER UTAMA) --}}
    {{-- Menampilkan ucapan selamat datang dan visual menarik. --}}
    {{-- ======================================================= --}}
    <div class="bg-gradient-to-r from-emerald-500 to-green-600 rounded-3xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        
        <!-- Ikon dekoratif yang transparan di pojok kanan bawah -->
        <div class="absolute right-0 bottom-0 text-8xl opacity-10 translate-x-4 translate-y-4">🥗</div>

        <h1 class="text-2xl sm:text-3xl font-bold mb-2">
            Selamat Datang Kembali! 👋
        </h1>

        <p class="text-emerald-100 text-sm sm:text-base max-w-md">
            Pengen Gado-Gado? Yuk pilih menu nya!
        </p>
    </div>

    {{-- ======================================================= --}}
    {{-- 2. HEADER DAFTAR MENU --}}
    {{-- ======================================================= --}}
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
            <span>✨</span> Menu Gado-Gado Terbaru
        </h2>
        
        <!-- Ruang opsional untuk deskripsi sub-judul -->
        <p class="text-slate-500 text-sm mt-1"></p>
    </div>

    {{-- ======================================================= --}}
    {{-- 3. GRID PRODUK / MENU --}}
    {{-- Menampilkan daftar produk menggunakan grid responsif: --}}
    {{-- 1 kolom di HP, 2 di Tablet, 3 di Desktop. --}}
    {{-- ======================================================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Looping data $products dari controller --}}
        {{-- Menggunakan @forelse agar otomatis menangani jika data kosong --}}
        @forelse ($products as $product)

            <!-- PRODUCT CARD -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-lg transition overflow-hidden flex flex-col group">

                {{-- A. BAGIAN GAMBAR PRODUK --}}
                <div class="h-48 bg-emerald-50 relative overflow-hidden flex items-center justify-center">

                    {{-- Cek apakah produk ini memiliki gambar yang diunggah --}}
                    @if($product->image)
                        <img 
                            src="{{ asset('storage/' . $product->image) }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            alt="{{ $product->name }}"
                        >
                    @else
                        {{-- Fallback: Jika tidak ada gambar, tampilkan ikon default --}}
                        <span class="text-5xl group-hover:scale-110 transition">🥗</span>
                    @endif

                    {{-- Label Kategori Produk di pojok kiri atas gambar --}}
                    {{-- Menggunakan null coalescing (??) jika relasi category kosong --}}
                    <span class="absolute top-3 left-3 bg-white/90 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                        {{ $product->category->name ?? 'Menu' }}
                    </span>

                </div>

                {{-- B. BAGIAN INFORMASI & TOMBOL AKSI --}}
                <div class="p-5 flex flex-col justify-between flex-grow space-y-4">

                    <!-- Nama dan Deskripsi -->
                    <div>
                        <h3 class="font-bold text-lg text-slate-800 group-hover:text-emerald-600 transition">
                            {{ $product->name }}
                        </h3>

                        {{-- Deskripsi dibatasi maksimal 2 baris (line-clamp-2) --}}
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                            {{ $product->description ?? 'Menu segar khas Gado-Gado dengan bumbu kacang spesial.' }}
                        </p>
                    </div>

                    <!-- Harga & Grup Tombol -->
                    <div class="space-y-3">
                        
                        {{-- Format harga ke dalam format Rupiah (Contoh: Rp 15.000) --}}
                        <div class="text-xl font-extrabold text-emerald-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <!-- Grup Tombol Aksi (Grid 2 Kolom) -->
                        <div class="grid grid-cols-2 gap-2">

                            {{-- Tombol 1: Detail Produk (Bisa diklik siapapun, login maupun tidak) --}}
                            <a href="{{ route('product.show', $product->id) }}"
                               class="text-center text-xs font-semibold py-2 px-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
                                Detail
                            </a>

                            {{-- Tombol 2: Manajemen Sesi --}}
                            {{-- @auth: Hanya dirender jika user SUDAH LOGIN --}}
                            @auth
                            <a href="/pelanggan/cart/add/{{ $product->id }}"
                               class="text-center text-xs font-bold py-2 px-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition flex items-center justify-center gap-1">
                                + Cart
                            </a>
                            @endauth

                            {{-- @guest: Hanya dirender jika user BELUM LOGIN --}}
                            @guest
                            <a href="/login"
                               class="text-center text-xs font-bold py-2 px-3 rounded-xl bg-amber-500 text-white hover:bg-amber-600 shadow-sm transition">
                                Login
                            </a>
                            @endguest

                        </div>
                    </div>
                </div>

            </div>
            <!-- END PRODUCT CARD -->

        {{-- Kondisi jika array $products dari database tidak memiliki data --}}
        @empty
            <div class="col-span-full text-center py-12 text-slate-500">
                😔 Tidak ada produk baru, kamu bisa cek produk pada bagian kategori
            </div>
        @endforelse

    </div>

</div>
@endsection