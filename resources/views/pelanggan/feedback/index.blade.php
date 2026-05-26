@extends('layouts.pelanggan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-amber-100 pb-5">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
                <span>💬</span> Ulasan & Saran Saya
            </h2>
            <p class="text-slate-500 text-sm mt-1">Terima kasih telah membantu Bu Nurseha meningkatkan kualitas rasa dan pelayanan.</p>
        </div>

        <div class="shrink-0">
            <a href="{{ route('pelanggan.feedback.create') }}" 
               class="inline-flex items-center gap-2 bg-emerald-600 text-white font-bold text-sm px-4 py-2.5 rounded-xl hover:bg-emerald-700 shadow-md shadow-emerald-100 transition duration-200">
                <span>✍️</span> Kirim Masukan Baru
            </a>
        </div>
    </div>

    @forelse($feedbacks as $fb)
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:border-amber-200 transition duration-200 space-y-4 relative overflow-hidden flex flex-col justify-between">
            
            <span class="absolute right-4 top-2 text-7xl text-slate-50 select-none pointer-events-none font-serif">“</span>

            <div class="space-y-4 flex-grow">
                <p class="text-slate-700 text-sm sm:text-base leading-relaxed relative z-10 whitespace-pre-line">
                    {{ $fb->message }}
                </p>

                @if($fb->reply)
                    <div class="bg-emerald-50/70 border border-emerald-100 rounded-2xl p-4 text-sm space-y-1 relative z-10">
                        <p class="font-bold text-emerald-800 flex items-center gap-1.5">
                            <span>👩‍🍳</span> Balasan Admin Bu Nurseha:
                        </p>
                        <p class="text-emerald-700 whitespace-pre-line leading-relaxed">
                            {{ $fb->reply }}
                        </p>
                        @if($fb->replied_at)
                            <p class="text-[11px] text-emerald-500 font-medium pt-1">
                                Dibalas {{ \Carbon\Carbon::parse($fb->replied_at)->diffForHumans() }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-50 text-xs">
                
                <div class="flex items-center gap-3 flex-wrap">
                    <div class="flex items-center gap-1.5">
                        <span class="text-slate-400 font-medium">Status:</span>

                        @php
                            $status = Str::lower($fb->status);
                            $doneStatuses = ['dibaca', 'approved', 'selesai', 'dibalas'];
                        @endphp

                        @if(in_array($status, $doneStatuses))
                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $fb->status }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 font-bold px-2.5 py-0.5 rounded-full border border-amber-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> {{ $fb->status }}
                            </span>
                        @endif
                    </div>

                    @if(isset($fb->created_at))
                        <span class="text-slate-400 font-medium bg-slate-50 px-2 py-0.5 rounded-md border border-slate-100">
                            ⏳ {{ $fb->created_at->diffForHumans() }}
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-end border-t border-dashed border-slate-100 pt-2 sm:pt-0 sm:border-0 shrink-0">
                    <form action="{{ route('pelanggan.feedback.destroy', $fb->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus feedback ini?')"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        
                        <button type="submit" class="inline-flex items-center gap-1 text-slate-400 hover:text-rose-600 font-bold px-2.5 py-1.5 rounded-lg hover:bg-rose-50 transition duration-150 group">
                            <span class="text-sm group-hover:scale-110 transition">🗑️</span>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    @empty
        <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center space-y-4 shadow-sm">
            <div class="text-6xl text-slate-300">✉️</div>
            <div class="space-y-1">
                <p class="text-lg font-bold text-slate-700">Belum ada feedback yang dikirim</p>
                <p class="text-sm text-slate-400">Punya kritik, saran, atau pujian untuk warung kami? Yuk tulis sekarang!</p>
            </div>
            {{-- <a href="{{ route('pelanggan.feedback.create') }}" class="inline-block px-5 py-2 bg-amber-100 text-amber-800 font-bold text-xs rounded-full hover:bg-amber-200 transition">
                Tulis Masukan Pertama
            </a> --}}
        </div>
    @endforelse

</div>
@endsection