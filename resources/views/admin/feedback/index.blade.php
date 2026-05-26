@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div class="border-b border-slate-100 pb-5">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight flex items-center gap-2">
            <span>📩</span> Data Masukan & Feedback
        </h1>
        <p class="text-slate-500 text-xs sm:text-sm mt-1">Daftar ulasan, rating bintang, dan saran yang dikirimkan oleh pelanggan Warung Bu Nurseha.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Pesan Masukan</th>
                        <th class="px-6 py-4 text-center">Rating</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($feedbacks as $f)
                        <tr class="hover:bg-slate-50/40 transition">
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-0.5">
                                    <p class="font-bold text-slate-800">{{ $f->user->name }}</p>
                                    <p class="text-xs text-slate-400 font-normal font-mono">{{ $f->user->email }}</p>
                                </div>
                            </td>

                            <td class="px-6 py-4 max-w-xs md:max-w-md">
                                <div class="space-y-1">
                                    <p class="text-slate-600 text-sm leading-relaxed block break-words">
                                        {{ $f->message }}
                                    </p>
                                    
                                    @if($f->reply)
                                        <div class="text-xs bg-emerald-50 text-emerald-700 px-2 py-1 rounded-lg inline-block mt-1 font-normal">
                                            💬 <span class="font-bold">Sudah dibalas:</span> "{{ Str::limit($f->reply, 40) }}"
                                        </div>
                                    @endif

                                    <span class="text-[10px] text-slate-400 font-normal block pt-0.5">
                                        🗓️ {{ $f->created_at->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="bg-amber-50 text-amber-600 border border-amber-100 px-2.5 py-1 rounded-xl text-xs font-mono font-bold select-none">
                                    {{ str_repeat('⭐', $f->rating) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($f->status == 'unread')
                                    <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-700 text-xs font-bold px-2.5 py-1 rounded-full border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span> Belum Dibaca
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sudah Dibaca
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2.5">
                                    
                                    @if($f->status == 'unread')
                                        <form action="{{ route('admin.feedback.read', $f->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center gap-1 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold py-1.5 px-3 rounded-xl transition shadow-sm">
                                                <span>✓</span> Baca
                                            </button>
                                        </form>

                                        <a href="{{ route('admin.feedback.reply', $f->id) }}"
                                           class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold py-1.5 px-3 rounded-xl border border-blue-200 transition">
                                            <span>💬</span> Balas
                                        </a>
                                    @else
                                        <a href="{{ route('admin.feedback.reply', $f->id) }}"
                                           class="text-xs font-bold text-slate-400 hover:text-blue-600 px-2 py-1 rounded-lg hover:bg-slate-50 transition">
                                            {{ $f->reply ? 'Edit Balasan' : '📝 Balas' }}
                                        </a>
                                    @endif

                                    <span class="w-px h-4 bg-slate-200 block"></span>

                                    <form action="{{ route('admin.feedback.destroy', $f->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus feedback ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" 
                                                class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition duration-150 group" 
                                                title="Hapus Feedback">
                                            <span class="text-sm block group-hover:scale-110 transition">🗑️</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center space-y-2">
                                <div class="text-4xl text-slate-300">📭</div>
                                <p class="text-sm font-bold text-slate-500">Belum ada feedback dari pelanggan masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection