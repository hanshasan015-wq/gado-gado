@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#1e4636] transition-colors mb-3">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Manajemen Kategori
    </a>
    <h3 class="text-2xl font-bold text-gray-800">Edit Kategori</h3>
    <p class="text-sm text-gray-500">Ubah nama kategori yang sudah ada.</p>
</div>

<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-xl">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT') {{-- Wajib untuk proses Update di Laravel --}}
        
        <div>
            <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Nama Kategori
            </label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name', $category->name) }}"
                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:border-[#1e4636] focus:bg-white transition-all"
                required
            >
        </div>
        
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 bg-[#1e4636] hover:bg-[#2a5c48] text-white text-sm font-medium rounded-lg shadow-sm transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Perubahan</span>
            </button>
            
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-all">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection