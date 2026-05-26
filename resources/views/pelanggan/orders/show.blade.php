@extends('layouts.pelanggan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
            <span>💳</span> Detail Pembayaran
        </h2>
        <p class="text-slate-500 text-sm mt-1">Selesaikan pembayaran Anda agar pesanan gado-gado bisa segera diproses.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 items-start">
        
        <div class="md:col-span-3 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Nota Pesanan</span>
                        <span class="font-mono font-bold text-slate-800 bg-slate-50 border border-slate-100 px-2 py-0.5 rounded-lg text-sm inline-block mt-0.5">
                            {{ $order->order_code }}
                        </span>
                    </div>
                    
                    <div>
                        @if($order->status == 'pending')
                            <span class="bg-amber-50 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full border border-amber-200">
                                {{ $order->status }}
                            </span>
                        @elseif($order->status == 'paid')
                            <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full border border-emerald-200">
                                {{ $order->status }}
                            </span>
                        @else
                            <span class="bg-slate-50 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-full border border-slate-200">
                                {{ $order->status }}
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total yang Harus Dibayar</p>
                    <h3 class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($order->total_price) }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h4 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <span>📌</span> Instruksi Pembayaran
                </h4>
                
                <div class="space-y-3">
                    <div class="p-4 bg-amber-50/50 border border-amber-100 rounded-xl flex items-center justify-between">
                        <div class="space-y-0.5">
                            <span class="text-xs text-slate-400 font-bold tracking-wider block">REKENING TRANSFER</span>
                            <span class="font-black text-slate-800 text-base block tracking-wide">BRI 123-456-789</span>
                            <span class="text-xs text-slate-500 font-medium block">a.n Bu Nurseha</span>
                        </div>
                        <span class="text-2xl opacity-40 select-none">🏦</span>
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 font-bold tracking-wider block">METODE LAIN</span>
                            <span class="font-bold text-slate-700 text-sm block mt-0.5">Bayar langsung di tempat (Cash/COD)</span>
                        </div>
                        <span class="text-2xl opacity-40 select-none">💵</span>
                    </div>
                </div>

                <p class="text-xs text-slate-400 italic pt-1">💡 Catatan: Setelah melakukan pengiriman dana, harap segera mengunggah lembar foto bukti transfer di bawah.</p>
            </div>

            {{-- Mengizinkan upload pada status pending dan waiting_confirmation --}}
            @if(in_array($order->status, ['pending', 'waiting_confirmation']))
                <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                    <h4 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                        <span>📤</span> Upload Bukti Transfer
                    </h4>
                    
                    <form action="/pelanggan/payment/upload/{{ $order->id }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="relative">
                            <input type="file" name="payment_proof" required
                                   class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-xl p-2 bg-slate-50/50 transition focus:outline-none">
                        </div>
                        <button type="submit" class="w-full bg-emerald-600 text-white font-bold text-sm py-2.5 px-4 rounded-xl hover:bg-emerald-700 shadow-sm shadow-emerald-100 transition duration-200">
                            Konfirmasi & Kirim Bukti 🚀
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="md:col-span-2 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-5">
                <h4 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <span>📊</span> Status Pesanan
                </h4>
                
                <div class="relative pl-6 border-l-2 border-slate-100 space-y-6 text-sm">
                    
                    <div class="relative">
                        <span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white shadow-sm {{ $order->status == 'pending' ? 'bg-amber-500 ring-4 ring-amber-100 animate-pulse' : 'bg-slate-300' }}"></span>
                        <p class="font-bold {{ $order->status == 'pending' ? 'text-amber-600' : 'text-slate-500' }}">🕒 Menunggu Checkout</p>
                    </div>

                    <div class="relative">
                        <span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white shadow-sm {{ $order->status == 'waiting_confirmation' ? 'bg-blue-500 ring-4 ring-blue-100 animate-pulse' : 'bg-slate-300' }}"></span>
                        <p class="font-bold {{ $order->status == 'waiting_confirmation' ? 'text-blue-600' : 'text-slate-500' }}">📤 Menunggu Konfirmasi</p>
                    </div>

                    <div class="relative">
                        <span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white shadow-sm {{ $order->status == 'paid' ? 'bg-emerald-500 ring-4 ring-emerald-100' : 'bg-slate-300' }}"></span>
                        <p class="font-bold {{ $order->status == 'paid' ? 'text-emerald-600' : 'text-slate-500' }}">✅ Pembayaran Diterima</p>
                    </div>

                    <div class="relative">
                        <span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white shadow-sm {{ $order->status == 'rejected' ? 'bg-rose-500 ring-4 ring-rose-100' : 'bg-slate-300' }}"></span>
                        <p class="font-bold {{ $order->status == 'rejected' ? 'text-rose-600' : 'text-slate-500' }}">❌ Pembayaran Ditolak</p>
                    </div>
                </div>
            </div>

            @if($order->payment_proof)
                <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm space-y-3">
                    <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider">File Bukti Terkirim</h5>
                    <div class="rounded-xl overflow-hidden border border-slate-100 bg-slate-50 aspect-[3/4] flex items-center justify-center p-2">
                        <img src="{{ asset('payment_proofs/' . $order->payment_proof) }}" class="w-full h-full object-contain rounded-lg shadow-sm" alt="Bukti Transfer">
                    </div>
                </div>
            @endif

        </div>

    </div>
</div>
@endsection