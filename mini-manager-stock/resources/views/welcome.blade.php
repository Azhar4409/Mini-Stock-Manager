<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Veritas Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800,900&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
        /* Efek garis grid halus di background */
        .grid-bg {
            background-image: 
                linear-gradient(to right, rgba(148, 163, 184, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between relative overflow-hidden">

    <div class="absolute inset-0 grid-bg z-0"></div>
    
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-blue-500/10 rounded-full blur-[120px] pointer-events-none z-0"></div>
    
    <div class="absolute inset-0 pointer-events-none z-0 opacity-20">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <line x1="-10%" y1="10%" x2="110%" y2="90%" stroke="url(#line-gradient)" stroke-width="2" stroke-dasharray="10 15" />
            <line x1="-20%" y1="30%" x2="100%" y2="110%" stroke="url(#line-gradient)" stroke-width="1.5" />
            
            <defs>
                <linearGradient id="line-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#3b82f6" stop-opacity="0" />
                    <stop offset="50%" stop-color="#3b82f6" stop-opacity="1" />
                    <stop offset="100%" stop-color="#3b82f6" stop-opacity="0" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center relative z-10">
        <div class="text-2xl font-black tracking-tighter italic">
            VERITAS<span class="text-blue-500">.</span>
        </div>
        
        <div>
            @if (Route::has('login'))
                <div class="space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold transition shadow-lg shadow-blue-500/20 text-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-400 hover:text-white font-bold text-sm transition">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-white text-slate-950 hover:bg-slate-200 font-bold transition text-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </header>

    <main class="w-full max-w-4xl mx-auto px-6 text-center my-auto py-12 relative z-10">
        <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 px-4 py-1.5 rounded-full text-blue-400 text-xs font-bold uppercase tracking-widest mb-6 animate-pulse">
            <span class="w-2 h-2 rounded-full bg-blue-500"></span> Veritas Stock Management
        </div>

        <h1 class="text-5xl md:text-7xl font-black tracking-tight text-white leading-none">
            CREATIVE ASSETS<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-blue-500">
                UNDER CONTROL
            </span>
        </h1>
        
        <p class="mt-6 text-lg text-slate-400 max-w-xl mx-auto font-medium">
            Sistem inventaris internal untuk mengelola semua perangkat, kamera, lisensi, dan aset digital Veritas Creative Studio.
        </p>

        <div class="mt-10 flex flex-wrap justify-center gap-4">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-8 py-4 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition-all shadow-xl shadow-blue-500/20 hover:scale-105">
                    BUKA DASHBOARD
                </a>
            @else
                <a href="{{ route('login') }}" class="px-8 py-4 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition-all shadow-xl shadow-blue-500/20 hover:scale-105">
                    MULAI KELOLA STOK
                </a>
                <a href="#features" class="px-8 py-4 rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:bg-slate-800 font-bold transition">
                    Pelajari Fitur
                </a>
            @endif
        </div>
    </main>

    <footer class="w-full text-center py-8 border-t border-slate-900 text-slate-500 text-sm relative z-10 bg-slate-950/80 backdrop-blur-md">
        <p>&copy; 2026 Veritas Creative Studio. All rights reserved.</p>
    </footer>

</body>
</html>