<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Gandeng Tangan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="w-64 min-h-screen bg-gray-900 text-white p-6 hidden md:block">
            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-8">
                <span class="text-xl">🤝</span>
                <span class="font-bold text-teal-400">Gandeng Tangan</span>
            </a>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-teal-400' : 'text-gray-300' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.products.*') ? 'bg-gray-800 text-teal-400' : 'text-gray-300' }}">
                    🖼 Produk
                </a>
                <a href="{{ route('admin.artists.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.artists.*') ? 'bg-gray-800 text-teal-400' : 'text-gray-300' }}">
                    🎨 Seniman
                </a>
            </nav>
            <div class="mt-auto pt-8 border-t border-gray-700 mt-8">
                <div class="text-xs text-gray-500">Login sebagai</div>
                <div class="text-sm font-medium text-gray-300">{{ auth()->user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300">Logout</button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <main class="flex-1 p-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-6">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
