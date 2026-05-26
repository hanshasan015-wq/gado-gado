@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
{{-- <div class="space-y-6"> --}}
    
    {{-- 1. HEADER --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.products.index') }}" 
           class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-800 hover:border-slate-300 transition-all shadow-sm group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Tambah Produk Baru</h1>
            <p class="text-sm text-slate-500">Daftarkan menu atau barang baru ke dalam sistem inventaris.</p>
        </div>
    </div>

    {{-- 2. FORM CARD --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
            @csrf

            {{-- Input: Nama Produk --}}
            <div class="space-y-2">
                <label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Produk / Menu</label>
                <input 
                    type="text" id="name" name="name" 
                    value="{{ old('name') }}"
                    placeholder="Misal: Es Kopi Susu Gula Aren" 
                    class="w-full px-4 py-3 bg-slate-50 border @error('name') border-rose-400 focus:ring-rose-100 @else border-slate-200 focus:ring-emerald-100 focus:border-emerald-500 @enderror rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-4 transition-all"
                    required
                >
                @error('name')
                    <p class="text-xs text-rose-500 font-bold flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Input: Deskripsi --}}
            <div class="space-y-2">
                <label for="description" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Deskripsi Singkat</label>
                <textarea 
                    id="description" name="description" rows="3"
                    placeholder="Ceritakan sedikit tentang keunikan produk ini..."
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all"
                >{{ old('description') }}</textarea>
            </div>

            {{-- Row: Kategori & Harga --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="category_id" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori</label>
                    <div class="relative">
                        <select 
                            id="category_id" name="category_id" 
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 appearance-none cursor-pointer"
                            required
                        >
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="price" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Harga Jual (Rp)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-sm font-black text-slate-300">Rp</span>
                        <input 
                            type="number" id="price" name="price" 
                            value="{{ old('price') }}"
                            placeholder="0"
                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500"
                            required
                        >
                    </div>
                </div>
            </div>

            {{-- Row: Stok & Gambar --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="space-y-2">
                    <label for="stock" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Stok Awal</label>
                    <input 
                        type="number" id="stock" name="stock" 
                        value="{{ old('stock', 0) }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500"
                        required
                    >
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Foto Produk</label>
                    <label class="group flex items-center gap-3 px-4 py-3 bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100 hover:border-slate-300 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-xs font-bold text-slate-500 truncate" id="file-label">Pilih Berkas...</span>
                        <input type="file" name="image" class="hidden" accept="image/*" onchange="document.getElementById('file-label').innerText = this.files[0].name">
                    </label>
                </div>
            </div>

            {{-- 3. FOOTER ACTIONS --}}
            <div class="pt-8 border-t border-slate-50 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" 
                   class="px-6 py-3 text-slate-400 hover:text-slate-600 text-sm font-bold transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl shadow-lg shadow-slate-200 transition-all active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>Simpan Produk</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 