@extends('layouts.pelanggan')

@section('content')
<div class="space-y-8">
    
    {{-- ======================================================= --}}
    {{-- 1. HEADER KATEGORI & NAVIGASI --}}
    {{-- Menampilkan tombol kembali dan judul kategori yang sedang aktif --}}
    {{-- ======================================================= --}}
    <div class="border-b border-amber-100 pb-5">
        
        <!-- Tombol Kembali ke Semua Menu -->
        <a href="/pelanggan/home" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-emerald-600 uppercase tracking-wider transition mb-3 group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 group-hover:-translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Semua Menu
        </a>
        
        <!-- Judul Kategori Dinamis -->
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 flex items-center gap-2">
            <span>📂</span> Kategori: <span class="text-emerald-600">{{ $category->name }}</span>
        </h1>
        <p class="text-slate-500 text-xs sm:text-sm mt-1">
            Menampilkan semua racikan hidangan terbaik di kategori {{ $category->name }}.
        </p>

    </div>

    {{-- ======================================================= --}}
    {{-- 2. PENGECEKAN DATA PRODUK DALAM KATEGORI --}}
    {{-- ======================================================= --}}
    @if($products->count() == 0)
        
        {{-- A. TAMPILAN JIKA KATEGORI BELUM MEMILIKI PRODUK --}}
        <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center space-y-4 shadow-sm">
            <div class="text-6xl text-slate-300">🍽️</div>
            <div class="space-y-1">
                <p class="text-lg font-bold text-slate-700">Wah, menunya belum tersedia</p>
                <p class="text-sm text-slate-400">Kategori ini belum memiliki daftar masakan. Coba cek kategori lainnya ya!</p>
            </div>
            <a href="/pelanggan/home" class="inline-block px-5 py-2 bg-slate-100 text-slate-600 font-bold text-xs rounded-full hover:bg-slate-200 transition">
                Kembali ke Beranda
            </a>
        </div>

    @else
        
        {{-- B. TAMPILAN GRID PRODUK --}}
        {{-- Menggunakan grid responsif: 1 kolom (HP), 2 (Tablet kecil), 3 (Tablet besar), 4 (Desktop) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            
            {{-- Looping semua produk yang berelasi dengan kategori ini --}}
            @foreach($products as $product)
                
                <!-- KARTU PRODUK -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-amber-200 transition duration-300 overflow-hidden flex flex-col group">
                    
                    {{-- Bagian Visual / Placeholder Gambar Produk --}}
                    <div class="h-44 bg-amber-50/60 flex items-center justify-center relative overflow-hidden group">
    
                        @if($product->image)
                            <img 
                                src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            >
                        @else
                            <div class="text-5xl select-none">🥗</div>
                        @endif

                    </div>
                    
                    {{-- Bagian Informasi Produk --}}
                    <div class="p-5 flex flex-col flex-grow justify-between space-y-4">
                        
                        <!-- Nama & Info -->
                        <div class="space-y-1">
                            {{-- Class 'truncate' akan memotong teks dengan '...' jika nama produk terlalu panjang --}}
                            <h3 class="font-bold text-base sm:text-lg text-slate-800 group-hover:text-emerald-600 transition truncate">
                                {{ $product->name }}
                            </h3>
                            <p class="text-xs text-slate-400 font-medium">Bu Nurseha Recipe</p>
                        </div>

                        <!-- Harga & Tombol Aksi -->
                        <div class="space-y-3">
                            
                            {{-- Format harga dengan pemisah ribuan standar Indonesia --}}
                            <div class="text-lg font-black text-emerald-600">
                                Rp {{ number_format($product->price) }}
                            </div>

                            {{-- Tombol Detail Menu mengarah ke endpoint spesifik berdasarkan ID produk --}}
                            <a href="/pelanggan/product/{{ $product->id }}" 
                               class="block text-center w-full text-xs font-bold py-2.5 px-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 shadow-sm transition duration-200">
                                Lihat Detail Menu
                            </a>
                            
                        </div>
                    </div>

                </div>
                <!-- END KARTU PRODUK -->

            @endforeach

        </div>
    @endif

</div>
@endsection