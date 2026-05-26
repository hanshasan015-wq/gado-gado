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
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Tambah User Baru</h1>
            <p class="text-sm text-slate-500">Daarkan akun pelanggan baru secara manual ke dalam sistem.</p>
        </div>
    </div>

    {{-- 2. NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 text-sm font-bold rounded-xl flex items-center gap-3 animate-shake">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- 3. FORM CARD --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
            @csrf

            {{-- AUTO ROLE USER (HIDDEN) --}}
            <input type="hidden" name="role" value="user">

            {{-- Input: Nama --}}
            <div class="space-y-2">
                <label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap</label>
                <input 
                    type="text" id="name" name="name" 
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap user" 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 rounded-xl text-sm font-medium text-slate-700 focus:outline-none transition-all"
                    required
                >
            </div>

            {{-- Input: Email --}}
            <div class="space-y-2">
                <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat Email</label>
                <input 
                    type="email" id="email" name="email" 
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com" 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 rounded-xl text-sm font-medium text-slate-700 focus:outline-none transition-all"
                    required
                >
            </div>

            {{-- Input: No Telepon --}}
            <div class="space-y-2">
                <label for="phone" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">No Telepon</label>
                <input 
                    type="text" id="phone" name="phone" 
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx" 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 rounded-xl text-sm font-medium text-slate-700 focus:outline-none transition-all"
                >
            </div>

            {{-- Input: Alamat --}}
            <div class="space-y-2">
                <label for="address" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat</label>
                <textarea 
                    id="address" name="address"
                    placeholder="Masukkan alamat lengkap"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 rounded-xl text-sm font-medium text-slate-700 focus:outline-none transition-all"
                >{{ old('address') }}</textarea>
            </div>

            {{-- Input: Password --}}
            <div class="space-y-2">
                <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Password Akun</label>
                <div class="relative">
                    <input 
                        type="password" id="password" name="password" 
                        placeholder="••••••••" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 rounded-xl text-sm font-medium text-slate-700 focus:outline-none transition-all"
                        required
                    >
                    <div class="absolute inset-y-0 right-4 flex items-center text-slate-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
                <p class="text-[10px] text-slate-400 font-medium italic">*Pastikan password memiliki minimal 8 karakter demi keamanan.</p>
            </div>

            {{-- 4. FOOTER ACTIONS --}}
            <div class="pt-8 border-t border-slate-50 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" 
                   class="px-6 py-3 text-slate-400 hover:text-slate-600 text-sm font-bold transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl shadow-lg shadow-slate-200 transition-all active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan User</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection