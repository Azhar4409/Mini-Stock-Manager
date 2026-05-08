<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Veritas Stock') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-900">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="mb-8">
            <a href="/" class="text-4xl font-black tracking-tighter uppercase">
                VERITAS<span class="text-blue-600">.</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-2xl shadow-slate-200/50 overflow-hidden sm:rounded-3xl border border-white">
            {{ $slot ?? '' }}
            
            @yield('content')
        </div>

        <p class="mt-8 text-sm text-slate-400">
            &copy; 2026 Veritas Creative Studio
        </p>
    </div>
</body>
</html>