@extends('layouts.pelanggan')

@section('content')
<div class="max-w-4xl mx-auto">
    
    {{-- ======================================================= --}}
    {{-- 1. TOMBOL KEMBALI --}}
    {{-- Navigasi untuk kembali ke halaman daftar menu (home). --}}
    {{-- ======================================================= --}}
    <a href="/pelanggan/home" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-emerald-600 transition mb-6 group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Menu
    </a>

    {{-- ======================================================= --}}
    {{-- 2. KARTU DETAIL PRODUK --}}
    {{-- Menggunakan Grid: 1 kolom di HP, 2 kolom di layar Medium --}}
    {{-- ======================================================= --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2 gap-8 p-6 sm:p-8">
        
        <!-- A. BAGIAN GAMBAR -->
        <div class="bg-amber-50 rounded-2xl aspect-square flex items-center justify-center shadow-inner relative group overflow-hidden">
            
            {{-- Cek ketersediaan file gambar di storage --}}
            @if($product->image)
                <img 
                    src="{{ asset('storage/' . $product->image) }}" 
                    class="w-full h-full object-cover"
                    alt="{{ $product->name }}"
                >
            @else
                {{-- Fallback: Ditampilkan jika produk belum memiliki gambar --}}
                <span class="text-8xl group-hover:scale-110 transition duration-300 select-none">
                    🥗
                </span>
            @endif

            {{-- Label / Badge Kategori Produk --}}
            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-amber-800 text-xs font-extrabold px-3 py-1.5 rounded-full shadow-sm border border-amber-100">
                🏷️ {{ $product->category->name ?? 'Tanpa Kategori' }}
            </span>
        </div>

        <!-- B. BAGIAN KONTEN & INFORMASI -->
        <div class="flex flex-col justify-between space-y-6">
            
            <div class="space-y-4">
                
                <!-- Nama Produk -->
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">
                    {{ $product->name }}
                </h1>
                
                <!-- Harga Produk -->
                <div class="inline-block bg-emerald-50 text-emerald-700 rounded-2xl px-4 py-2">
                    <span class="text-xs font-bold uppercase tracking-wider block opacity-75">
                        Harga Porsi
                    </span>
                    {{-- number_format digunakan untuk membuat format ribuan standar Indonesia --}}
                    <span class="text-2xl font-black">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>

                <hr class="border-slate-100">

                <!-- Deskripsi Produk -->
                <div class="space-y-2">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                        Deskripsi Menu
                    </h3>
                    {{-- class 'whitespace-pre-line' berguna agar enter/baris baru dari database tetap terbaca di HTML --}}
                    <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">
                        {{ $product->description ?? 'Deskripsi produk belum tersedia.' }}
                    </p>
                </div>

            </div>

            {{-- ======================================================= --}}
            {{-- 3. BAGIAN AKSI (TOMBOL KERANJANG / LOGIN) --}}
            {{-- ======================================================= --}}
            <div class="pt-4 border-t border-slate-100">
                
                {{-- Hanya tampil jika user SUDAH LOGIN --}}
                @auth
                    <a href="/pelanggan/cart/add/{{ $product->id }}" 
                       class="flex items-center justify-center gap-2 w-full bg-emerald-600 text-white font-bold py-3.5 px-6 rounded-xl hover:bg-emerald-700 shadow-md shadow-emerald-100 hover:shadow-lg transition duration-200 text-center">
                        <span>🛒</span> Tambah ke Keranjang Belanja
                    </a>
                @endauth

                {{-- Hanya tampil jika user BELUM LOGIN (Sebagai Guest) --}}
                @guest
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-center space-y-3">
                        <p class="text-xs font-medium text-amber-800">
                            Mau pesan menu lezat ini? Silakan masuk ke akun Anda terlebih dahulu.
                        </p>
                        <a href="/login" 
                           class="block w-full bg-amber-500 text-white font-bold py-2.5 px-4 rounded-lg hover:bg-amber-600 shadow-sm transition text-sm text-center">
                            Login untuk Membeli
                        </a>
                    </div>
                @endguest

            </div>

        </div>
        <!-- END KONTEN & INFORMASI -->

    </div>

</div>
@endsection