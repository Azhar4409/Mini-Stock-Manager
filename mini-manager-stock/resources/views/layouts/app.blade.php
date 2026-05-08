<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: true }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Mini Stock') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-slate-900 text-white transition-all duration-300 flex flex-col shadow-2xl z-20">
            <div class="h-16 flex items-center justify-center bg-slate-950">
                <a href="{{ url('/') }}" class="hover:opacity-80 transition-opacity">
                    <span x-show="sidebarOpen" class="text-xl font-bold tracking-tighter text-blue-400">
                        VERITAS<span class="text-white">STOCK</span>
                    </span>
                    <span x-show="!sidebarOpen" class="text-xl font-black text-blue-400">V</span>
                </a>
            </div>
            <nav class="mt-6 flex-1 px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                    <i class="fa fa-home w-6"></i>
                    <span x-show="sidebarOpen" class="ml-3 font-medium">Dashboard</span>
                </a>
                <a href="{{ route('items.index') }}" class="flex items-center p-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('items.*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                    <i class="fa fa-box w-6"></i>
                    <span x-show="sidebarOpen" class="ml-3 font-medium">Inventory</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 text-red-400 hover:bg-red-500/10 rounded-lg transition">
                        <i class="fa fa-sign-out-alt w-6"></i>
                        <span x-show="sidebarOpen" class="ml-3 font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b flex items-center justify-between px-8">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-blue-600">
                    <i class="fa fa-bars-staggered text-xl"></i>
                </button>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-600">{{ Auth::user()->name }}</span>
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>