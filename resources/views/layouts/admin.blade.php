<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gado-Gado Bu Nurseha</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen">

    <div class="flex min-h-screen relative w-full">

        {{-- MAIN WRAPPER - SCROLLABLE RIGHT --}}
        <div class="flex-1 pl-64 flex flex-col min-w-0 w-full min-h-screen">
            
            <header class="bg-white border-b border-slate-100 h-16 flex items-center justify-between px-8 sticky top-0 z-10 shadow-xs">
                <div>
                    <h2 class="text-md font-bold text-slate-700">Panel Administrasi</h2>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-black text-slate-800 leading-tight">Bu Nurseha</p>
                        <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 shadow-sm shadow-emerald-100 flex items-center justify-center text-white font-black text-sm select-none">
                        A
                    </div>
                </div>
            </header>

            <main class="p-8 flex-1 w-full box-border">
                @yield('content')
            </main>

        </div>
        
        {{-- SIDEBAR - FIXED LEFT --}}
        <aside class="w-64 bg-[#1e4636] text-white flex flex-col justify-between shadow-xl fixed inset-y-0 left-0 z-20">
            <div>
                <div class="p-6 border-b border-[#2a5c48] flex items-center gap-3">
                    <span class="text-2xl select-none">🥗</span>
                    <h1 class="font-black text-lg tracking-wide text-white">Bu Nurseha</h1>
                </div>

                <nav class="mt-6 px-4 space-y-1.5">
                    <a href="/admin/dashboard" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ Request::is('admin/dashboard') ? 'bg-[#2a5c48] text-white font-bold' : 'text-emerald-100/70 hover:bg-[#2a5c48]/50 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-sm"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ Request::is('admin/products*') ? 'bg-[#2a5c48] text-white font-bold' : 'text-emerald-100/70 hover:bg-[#2a5c48]/50 hover:text-white' }}">
                        <i class="fa-solid fa-utensils w-5 text-center text-sm"></i>
                        <span>Produk</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ Request::is('admin/categories*') ? 'bg-[#2a5c48] text-white font-bold' : 'text-emerald-100/70 hover:bg-[#2a5c48]/50 hover:text-white' }}">
                        <i class="fa-solid fa-list w-5 text-center text-sm"></i>
                        <span>Kategori</span>
                    </a>

                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ Request::is('admin/orders*') ? 'bg-[#2a5c48] text-white font-bold' : 'text-emerald-100/70 hover:bg-[#2a5c48]/50 hover:text-white' }}">
                        <i class="fa-solid fa-cart-shopping w-5 text-center text-sm"></i>
                        <span>Order</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ Request::is('admin/users*') ? 'bg-[#2a5c48] text-white font-bold' : 'text-emerald-100/70 hover:bg-[#2a5c48]/50 hover:text-white' }}">
                        <i class="fa-solid fa-users w-5 text-center text-sm"></i>
                        <span>User</span>
                    </a>

                    <a href="{{ route('admin.feedback.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ Request::is('admin/users*') ? 'bg-[#2a5c48] text-white font-bold' : 'text-emerald-100/70 hover:bg-[#2a5c48]/50 hover:text-white' }}">
                        <i class="fa-solid fa-users w-5 text-center text-sm"></i>
                        <span>Feedback</span>

                            @if($unreadFeedback > 0)
                                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $unreadFeedback }}
                                </span>
                            @endif
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-[#2a5c48]">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-4 px-4 py-3 rounded-xl text-rose-300 hover:bg-rose-950/40 hover:text-rose-200 transition-all w-full text-left font-bold cursor-pointer">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center text-sm"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        
    </div>

</body>
</html>