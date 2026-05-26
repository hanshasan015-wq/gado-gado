@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    
    {{-- 1. HEADER --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" 
           class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-800 hover:border-slate-300 transition-all shadow-sm group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Ubah Profil Pengguna</h1>
            <p class="text-sm text-slate-500">Perbarui nama lengkap atau alamat email akun pengguna/pelanggan secara berkala.</p>
        </div>
    </div>

    {{-- 2. FORM CARD --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-6 md:p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- Input: Nama Lengkap --}}
            <div class="space-y-2">
                <label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap</label>
                <input 
                    type="text" id="name" name="name" 
                    value="{{ old('name', $user->name) }}"
                    placeholder="Misal: Ahmad Subarjo" 
                    class="w-full px-4 py-3 bg-slate-50 border @error('name') border-rose-400 focus:ring-rose-100 @else border-slate-200 focus:ring-emerald-100 focus:border-emerald-500 @enderror rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-4 transition-all"
                    required
                >
                @error('name')
                    <p class="text-xs text-rose-500 font-bold flex items-center gap-1 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Input: Email --}}
            <div class="space-y-2">
                <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat Email</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <input 
                        type="email" id="email" name="email" 
                        value="{{ old('email', $user->email) }}"
                        placeholder="contoh@email.com" 
                        class="w-full pl-12 pr-4 py-3 bg-slate-50 border @error('email') border-rose-400 focus:ring-rose-100 @else border-slate-200 focus:ring-emerald-100 focus:border-emerald-500 @enderror rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-4 transition-all"
                        required
                    >
                </div>
                @error('email')
                    <p class="text-xs text-rose-500 font-bold flex items-center gap-1 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Input: No Telepon --}}
            <div class="space-y-2">
                <label for="phone" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">No Telepon</label>
                <input 
                    type="text" id="phone" name="phone" 
                    value="{{ old('phone', $user->phone) }}"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm"
                >
            </div>

            {{-- Input: Alamat --}}
            <div class="space-y-2">
                <label for="address" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat</label>
                <textarea 
                    id="address" name="address"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm"
                >{{ old('address', $user->address) }}</textarea>
            </div>

            {{-- 3. FOOTER ACTIONS --}}
            <div class="pt-8 border-t border-slate-50 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" 
                   class="px-6 py-3 text-slate-400 hover:text-slate-600 text-sm font-bold transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl shadow-lg shadow-slate-200 transition-all active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Perbarui Pengguna</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection