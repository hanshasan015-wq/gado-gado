@extends('layouts.pelanggan')

@section('content')
<div class="space-y-8">
    
    {{-- ======================================================= --}}
    {{-- 1. HEADER HALAMAN --}}
    {{-- Menampilkan judul dan deskripsi singkat halaman kategori --}}
    {{-- ======================================================= --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 flex items-center gap-2">
            <span>🗂️</span> Jelajahi Kategori Menu
        </h1>
        <p class="text-slate-500 text-sm mt-1">
            Pilih kategori hidangan favorit Anda untuk melihat daftar menu lengkapnya.
        </p>
    </div>

    {{-- ======================================================= --}}
    {{-- 2. PENGECEKAN DATA KATEGORI --}}
    {{-- ======================================================= --}}
    @if($categories->count() == 0)
        
        {{-- A. TAMPILAN JIKA KATEGORI KOSONG --}}
        <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center space-y-4 shadow-sm">
            <div class="text-6xl text-slate-300">📦</div>
            <p class="text-base font-bold text-slate-600">
                Belum ada kategori menu yang ditambahkan.
            </p>
        </div>

    @else
        
        {{-- B. TAMPILAN GRID KATEGORI --}}
        {{-- Responsif: 2 kolom (HP), 3 kolom (Tablet), 4 kolom (Desktop) --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 sm:gap-6">
            
            {{-- Looping seluruh data kategori dari database --}}
            @foreach($categories as $category)
                
                <!-- KARTU KATEGORI -->
                {{-- Mengarahkan ke route show kategori berdasarkan "slug" --}}
                <a href="{{ route('pelanggan.categories.show', $category->slug) }}"
                   class="group bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md hover:border-amber-300 transition duration-300 flex flex-col items-center justify-center text-center space-y-3 relative overflow-hidden">
                    
                    {{-- Efek background hover gradient (hanya muncul saat card disorot mouse) --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-50/0 to-amber-50/0 group-hover:from-amber-50/40 group-hover:to-orange-50/20 transition duration-300"></div>
                    
                    {{-- ======================================================= --}}
                    {{-- 3. LOGIKA IKON DINAMIS --}}
                    {{-- Menentukan ikon secara otomatis berdasarkan nama kategori --}}
                    {{-- ======================================================= --}}
                    <div class="w-14 h-14 bg-amber-50 text-2xl rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-amber-100 transition duration-300 z-10 select-none">
                        
                        {{-- Jika nama kategori mengandung kata: minum, jus, atau es --}}
                        @if(Str::contains(Str::lower($category->name), ['minum', 'jus', 'es']))
                            🍹
                        
                        {{-- Jika nama kategori mengandung kata: cemilan, snack, atau kerupuk --}}
                        @elseif(Str::contains(Str::lower($category->name), ['cemilan', 'tambahan', 'kerupuk']))
                            🍿
                        
                        {{-- Default ikon jika tidak memenuhi kondisi di atas --}}
                        @else
                            🥗
                        @endif

                    </div>
                    
                    {{-- ======================================================= --}}
                    {{-- 4. INFORMASI NAMA KATEGORI --}}
                    {{-- ======================================================= --}}
                    <div class="z-10">
                        <p class="font-extrabold text-slate-700 group-hover:text-emerald-600 transition text-sm sm:text-base">
                            {{ $category->name }}
                        </p>
                        <span class="text-[11px] font-semibold text-slate-400 group-hover:text-emerald-500/80 transition uppercase tracking-wider block mt-0.5">
                            Lihat Menu →
                        </span>
                    </div>

                </a>
                <!-- END KARTU KATEGORI -->

            @endforeach

        </div>
    @endif

</div>
@endsection