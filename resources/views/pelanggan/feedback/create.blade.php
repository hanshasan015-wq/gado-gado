@extends('layouts.pelanggan')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    
    {{-- <a href="{{ route('pelanggan.feedback.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-emerald-600 uppercase tracking-wider transition group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 group-hover:-translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Masukan
    </a> --}}

    <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-8 shadow-sm space-y-6">
        
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
                <span>💬</span> Beri Masukan
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Bagikan pengalaman Anda menikmati racikan menu Gado-Gado Bu Nurseha.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-medium flex items-center gap-2 shadow-inner">
                <span>🎉</span> {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pelanggan.feedback.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nama Anda</label>
                    <input type="text" value="{{ auth()->user()->name }}" 
                           class="w-full bg-slate-50 border border-slate-100 p-3 rounded-xl text-sm font-semibold text-slate-500 cursor-not-allowed" readonly>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <input type="email" value="{{ auth()->user()->email }}" 
                           class="w-full bg-slate-50 border border-slate-100 p-3 rounded-xl text-sm font-semibold text-slate-500 cursor-not-allowed" readonly>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Rating Kepuasan</label>
                <div class="relative">
                    <select name="rating" required 
                            class="w-full bg-slate-50 border border-slate-200 p-3 rounded-xl text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition appearance-none">
                        <option value="">-- Berikan Rating Anda --</option>
                        <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                        <option value="4">⭐⭐⭐⭐ (Puas)</option>
                        <option value="3">⭐⭐⭐ (Cukup)</option>
                        <option value="2">⭐⭐ (Kurang)</option>
                        <option value="1">⭐ (Buruk)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Pesan, Kritik atau Saran</label>
                <textarea name="message" required rows="4" placeholder="Tuliskan ulasan jujur atau masukan Anda di sini..."
                          class="w-full bg-slate-50 border border-slate-200 p-3 rounded-xl text-sm font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition resize-none"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 pt-2">
                <button type="submit" 
                        class="w-full sm:w-auto flex-grow bg-emerald-600 text-white font-bold text-sm py-3 px-6 rounded-xl hover:bg-emerald-700 shadow-md shadow-emerald-100 transition duration-200">
                    Kirim Feedback Ke Bu Nurseha 🚀
                </button>

                <a href="{{ route('pelanggan.feedback.index') }}" 
                   class="w-full sm:w-auto text-center bg-slate-50 border border-slate-200 text-slate-600 font-bold text-sm py-3 px-5 rounded-xl hover:bg-slate-100 transition duration-200">
                    Lihat Riwayat Saya
                </a>
            </div>
        </form>
    </div>

</div>
@endsection