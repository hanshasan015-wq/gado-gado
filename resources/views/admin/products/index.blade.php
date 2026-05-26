@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    {{-- 1. HEADER & ACTION --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Daftar Menu & Produk</h1>
            <p class="text-sm text-slate-500">Pantau stok gado-gado, minuman, dan inventaris bahan baku.</p>
        </div>
        
        <a href="{{ route('admin.products.create') }}" 
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl shadow-sm transition-all active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Produk Baru</span>
        </a>
    </div>

    {{-- 2. ALERT SUCCESS --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium rounded-xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- 3. TABLE CARD --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-widest">
                        <th class="py-4 px-6">Informasi Produk</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6 text-right">Harga Satuan</th>
                        <th class="py-4 px-6 text-center">Status Stok</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-sm divide-y divide-slate-50">
                    @forelse($products as $p)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        {{-- Nama & Thumbnail (Jika ada sistem upload) --}}
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-100 flex items-center justify-center border border-slate-200 group-hover:border-slate-300 transition-colors">
    
                                    @if($p->image)
                                        <img src="{{ asset('storage/' . $p->image) }}" 
                                            alt="{{ $p->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    @endif

                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800">{{ $p->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono uppercase tracking-tighter">ID: PRD-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 bg-slate-100 text-slate-600 text-[11px] font-bold rounded-md uppercase tracking-wide">
                                {{ $p->category->name }}
                            </span>
                        </td>
                        
                        <td class="py-4 px-6 text-right">
                            <span class="font-bold text-slate-700">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                        </td>
                        
                        <td class="py-4 px-6 text-center">
                            @if($p->stock <= 5)
                                <div class="inline-flex flex-col items-center">
                                    <span class="px-2.5 py-1 bg-rose-50 text-rose-600 text-xs font-black rounded-lg border border-rose-100">
                                        {{ $p->stock }}
                                    </span>
                                    <span class="text-[10px] text-rose-400 font-bold mt-1 animate-pulse">STOK KRITIS</span>
                                </div>
                            @else
                                <span class="font-bold text-slate-800 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100">
                                    {{ $p->stock }}
                                </span>
                            @endif
                        </td>
                        
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.products.edit', $p->id) }}" 
                                   class="p-2 text-amber-500 hover:bg-amber-50 hover:text-amber-600 rounded-lg transition-all" 
                                   title="Edit Produk">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-300 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Produk">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                                <h3 class="text-slate-800 font-bold">Gudang Kosong</h3>
                                <p class="text-slate-400 text-xs mt-1">Belum ada produk yang ditambahkan ke sistem.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 4. FOOTER NOTE --}}
    <p class="text-[11px] text-slate-400 italic text-center">
        Sistem otomatis menandai stok sebagai <span class="text-rose-500 font-bold">STOK KRITIS</span> jika jumlah item di bawah 6 unit.
    </p>
</div>
@endsection