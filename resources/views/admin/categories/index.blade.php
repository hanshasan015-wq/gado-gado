@extends('layouts.admin')

@section('content')
{{-- HEADER: Judul Halaman & Sub-deskripsi --}}
<div class="mb-6">
    <h3 class="text-2xl font-bold text-gray-800">Manajemen Kategori</h3>
    <p class="text-sm text-gray-500">Kelompokkan menu makanan dan minuman Gado-Gado Bu Nurseha.</p>
</div>

{{-- ALERT: Notifikasi Sukses dari Session --}}
@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg flex items-center gap-2 shadow-sm">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    {{-- SIDEBAR: Form Input Tambah Kategori --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
        <h4 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-plus-circle text-[#1e4636]"></i>
            Tambah Kategori Baru
        </h4>
        
        <form action="" method="POST" class="space-y-4">
            @csrf {{-- Proteksi CSRF Token Laravel --}}
            
            <div>
                <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Nama Kategori
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Contoh: Makanan Utama, Minuman, Ekstra" 
                    class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#1e4636] focus:bg-white transition-all"
                    required
                >
            </div>
            
            <button type="submit" class="w-full px-4 py-2.5 bg-[#1e4636] hover:bg-[#2a5c48] text-white text-sm font-medium rounded-lg shadow-sm transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-paper-plane text-xs"></i>
                <span>Simpan Kategori</span>
            </button>
        </form>
    </div>

    {{-- MAIN CONTENT: Tabel Daftar Kategori --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 lg:col-span-2">
        <h4 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-folder-open text-amber-600"></i>
            Daftar Kategori Terdaftar
        </h4>

        <div class="overflow-x-auto rounded-lg border border-gray-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4 font-medium w-16 text-center">No</th>
                        <th class="py-3 px-4 font-medium">Nama Kategori</th>
                        <th class="py-3 px-4 font-medium w-28 text-center">Aksi</th>
                    </tr>
                </thead>
                
                <tbody class="text-gray-600 text-sm divide-y divide-gray-100">
                    {{-- LOOPING: Menampilkan Kategori atau Empty State --}}
                    @forelse($categories as $index => $c)
                        <tr class="hover:bg-gray-50/50 transition-all">
                            <td class="py-3.5 px-4 text-center font-medium text-gray-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-gray-800">
                                {{ $c->name }}
                            </td>
                            {{-- Tambahan Tombol Aksi (Edit & Delete) --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.categories.edit', $c->id) }}" 
                                    class="w-8 h-8 flex items-center justify-center rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 transition-all shadow-sm" 
                                    title="Edit Kategori">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>

                                    {{-- Tombol Hapus dengan form --}}
                                    <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-8 h-8 flex items-center justify-center rounded-lg text-red-600 bg-red-50 hover:bg-red-100 transition-all shadow-sm" 
                                                title="Hapus Kategori">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- TAMPILAN JIKA DATA KOSONG --}}
                        <tr>
                            <td colspan="2" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-folder-open text-3xl mb-2 block"></i>
                                Belum ada kategori yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection