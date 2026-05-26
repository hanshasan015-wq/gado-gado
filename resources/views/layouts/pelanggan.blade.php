<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gado-Gado Bu Nurseha</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-amber-50/40 text-slate-800 min-h-screen flex flex-col">
@php
    $cartCount = auth()->check()
        ? \App\Models\Cart::where('user_id', auth()->id())->sum('quantity')
        : 0;
@endphp
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-amber-100 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-2">
                <span class="text-2xl">🥗</span>
                <span class="font-extrabold text-xl tracking-tight bg-gradient-to-r from-emerald-600 to-amber-600 bg-clip-text text-transparent">
                    Gado Gado Bu Nurseha
                </span>
            </div>

            <div class="flex items-center gap-1 sm:gap-4">
                <a href="{{ route('pelanggan.home') }}" class="px-3 py-2 rounded-full text-sm font-semibold text-emerald-700 bg-emerald-50 transition">
                    🏠 Home
                </a>
                <a href="{{ route('pelanggan.feedback.create') }}" class="px-3 py-2 rounded-full text-sm font-semibold text-emerald-700 bg-emerald-50 transition">
                    💬 Feedback
                </a>
                <a href="{{ route('pelanggan.categories') }}"
                class="px-3 py-2 rounded-full text-sm font-semibold text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 transition">
                    📂 Kategori
                </a>
                <a href="{{ route('pelanggan.cart') }}" class="px-3 py-2 rounded-full text-sm font-semibold text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 transition relative">
                    🛒 Cart

                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('pelanggan.orders') }}" class="px-3 py-2 rounded-full text-sm font-semibold text-slate-600 hover:text-emerald-600 hover:bg-emerald-50/50 transition">
                    📦 Orders
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-3 py-2 rounded-full text-sm font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 transition">
                        🚪 Logout
                    </button>
                </form>

                @if(Auth::check())
                    @php
                        // Mengambil nama user log in
                        $fullName = Auth::user()->name; 
                        $words = explode(' ', $fullName);
                        
                        // Mengambil huruf pertama dari kata pertama dan kedua (jika ada)
                        $initials = strtoupper(substr($words[0], 0, 1) . (count($words) > 1 ? substr($words[1], 0, 1) : ''));
                    @endphp
                    
                    <div class="flex items-center gap-2 pl-2 sm:pl-4 border-l border-slate-200">
                        <span class="text-sm font-semibold text-slate-700 hidden sm:inline max-w-[120px] truncate">
                            {{ $fullName }}
                        </span>
                        
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-emerald-600 to-amber-500 text-white flex items-center justify-center text-xs font-bold uppercase shadow-sm select-none" title="{{ $fullName }}">
                            {{ $initials }}
                        </div>
                    </div>
                @endif
                </div>
        </div>
    </div>
</nav>

    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-amber-100 py-6 mt-12">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm text-slate-500">
            <p>© 2026 Gado-Gado Bu Nurseha. Dibuat dengan ❤️ untuk Rasa Terbaik.</p>
        </div>
    </footer>

</body>
</html>