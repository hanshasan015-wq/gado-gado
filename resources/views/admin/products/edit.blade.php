@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    
    {{-- 1. HEADER --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.products.index') }}" 
           class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-800 hover:border-slate-300 transition-all shadow-sm group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Ubah Data Produk</h1>
            <p class="text-sm text-slate-500">Sesuaikan detail menu atau update stok operasional Anda.</p>
        </div>
    </div>

    {{-- 2. FORM CARD --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
            @csrf 
            @method('PUT')

            {{-- Input: Nama Produk --}}
            <div class="space-y-2">
                <label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Produk / Menu</label>
                <input 
                    type="text" id="name" name="name" 
                    value="{{ old('name', $product->name) }}"
                    placeholder="Misal: Gado-Gado Spesial" 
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
                    placeholder="Jelaskan komposisi atau keunggulan menu..."
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Row: Kategori & Harga --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="category_id" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori</label>
                    <div class="relative">
                        <select 
                            id="category_id" name="category_id" 
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500 appearance-none cursor-pointer"
                        >
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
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
                    <label for="price" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Harga (Rp)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-sm font-black text-slate-300">Rp</span>
                        <input 
                            type="number" id="price" name="price" 
                            value="{{ old('price', $product->price) }}"
                            class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500"
                            required
                        >
                    </div>
                </div>
            </div>

            {{-- Row: Stok & Gambar --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="space-y-2">
                    <label for="stock" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Jumlah Stok</label>
                    <input 
                        type="number" id="stock" name="stock" 
                        value="{{ old('stock', $product->stock) }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-emerald-500"
                        required
                    >
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Foto Produk</label>
                    <div class="flex items-center gap-4">
                        @if($product->image)
                            <div class="relative group">
                                <img src="{{ asset('storage/'.$product->image) }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shadow-sm">
                                <div class="absolute -top-2 -right-2 bg-emerald-500 text-white p-0.5 rounded-full shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        @endif
                        <label class="flex-1 cursor-pointer">
                            <input type="file" name="image" class="hidden" accept="image/*" onchange="this.nextElementSibling.innerText = this.files[0].name">
                            <span class="block w-full text-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all truncate">
                                Ganti Gambar...
                            </span>
                        </label>
                    </div>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>