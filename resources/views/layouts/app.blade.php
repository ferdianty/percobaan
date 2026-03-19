<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gandeng Tangan — Marketplace karya seni anak disabilitas Indonesia">
    <title>@yield('title', 'Gandeng Tangan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
    <style>
        :root {
            --color-primary: #0d9488;
            --color-primary-dark: #0f766e;
            --color-accent: #f59e0b;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex flex-col">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="text-2xl">🤝</span>
                    <span class="text-xl font-bold" style="color: var(--color-primary)">Gandeng Tangan</span>
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-teal-600 transition {{ request()->routeIs('home') ? 'text-teal-600' : 'text-gray-600' }}">Beranda</a>
                    <a href="{{ route('gallery') }}" class="hover:text-teal-600 transition {{ request()->routeIs('gallery') ? 'text-teal-600' : 'text-gray-600' }}">Galeri</a>
                    <a href="{{ route('about') }}" class="hover:text-teal-600 transition {{ request()->routeIs('about') ? 'text-teal-600' : 'text-gray-600' }}">Tentang Kami</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-full text-white text-sm" style="background: var(--color-primary)">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-white text-sm" style="background: var(--color-primary)">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">🤝</span>
                        <span class="text-xl font-bold text-teal-400">Gandeng Tangan</span>
                    </div>
                    <p class="text-gray-400 text-sm">Marketplace karya seni autentik dari teman-teman disabilitas Indonesia.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-white">Galeri</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">Tentang Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>📧 info@gandengtangan.id</li>
                        <li>📱 +62 812 3456 7890</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} Gandeng Tangan. Semua hak dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>
