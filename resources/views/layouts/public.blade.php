<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hotel Twin Star - Surakarta')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navigation -->
    <nav x-data="{ open: false }" class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18l7 3.5v7.64l-7 3.5-7-3.5V7.68l7-3.5z"/>
                            <path d="M12 6L6 9v6l6 3 6-3V9l-6-3zm0 2l3 1.5V13l-3 1.5L9 13V9.5L12 8z"/>
                        </svg>
                        <span class="text-xl font-bold text-gray-800">Twin<span class="text-amber-600">Star</span></span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-amber-600 font-medium transition {{ request()->routeIs('home') ? 'text-amber-600' : '' }}">Beranda</a>
                    <a href="{{ route('rooms.index') }}" class="text-gray-700 hover:text-amber-600 font-medium transition {{ request()->routeIs('rooms.*') ? 'text-amber-600' : '' }}">Kamar</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-amber-600 font-medium transition {{ request()->routeIs('about') ? 'text-amber-600' : '' }}">Tentang</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-amber-600 font-medium transition {{ request()->routeIs('contact') ? 'text-amber-600' : '' }}">Kontak</a>

                    @auth
                        <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-amber-600 font-medium transition {{ request()->routeIs('reservations.*') ? 'text-amber-600' : '' }}">Reservasi Saya</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-amber-600 hover:text-amber-700 font-medium transition">Admin Panel</a>
                        @endif
                        <div x-data="{ openMenu: false }" class="relative">
                            <button @click="openMenu = !openMenu" class="flex items-center text-gray-700 hover:text-amber-600 font-medium transition">
                                {{ Auth::user()->name }}
                                <svg class="ml-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            </button>
                            <div x-show="openMenu" @click.away="openMenu = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-amber-600 font-medium transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 font-medium transition">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="open = !open" class="text-gray-700 hover:text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="open" x-cloak class="md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block text-gray-700 hover:text-amber-600 py-2">Beranda</a>
                <a href="{{ route('rooms.index') }}" class="block text-gray-700 hover:text-amber-600 py-2">Kamar</a>
                <a href="{{ route('about') }}" class="block text-gray-700 hover:text-amber-600 py-2">Tentang</a>
                <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-amber-600 py-2">Kontak</a>
                @auth
                    <a href="{{ route('reservations.index') }}" class="block text-gray-700 hover:text-amber-600 py-2">Reservasi Saya</a>
                    <a href="{{ route('profile.edit') }}" class="block text-gray-700 hover:text-amber-600 py-2">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block text-gray-700 hover:text-amber-600 py-2">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-gray-700 hover:text-amber-600 py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="block bg-amber-600 text-white text-center py-2 rounded-lg hover:bg-amber-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('success') }}
            <button @click="show = false" class="ml-3 font-bold">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div x-data="{ show: true }" x-show="show" class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg max-w-md">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button @click="show = false" class="ml-3 font-bold absolute top-2 right-2">&times;</button>
        </div>
    @endif

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-8 h-8 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10l10 5 10-5V7L12 2zm0 2.18l7 3.5v7.64l-7 3.5-7-3.5V7.68l7-3.5z"/>
                            <path d="M12 6L6 9v6l6 3 6-3V9l-6-3zm0 2l3 1.5V13l-3 1.5L9 13V9.5L12 8z"/>
                        </svg>
                        <span class="text-xl font-bold">Twin<span class="text-amber-500">Star</span> Hotel</span>
                    </div>
                    <p class="text-gray-400 mb-4">Jl. Natuna No. 4, Kestalan, Pasar Legi<br>Surakarta (Solo) 57133<br>Jawa Tengah, Indonesia</p>
                    <p class="text-gray-400">Dekat Luwes Mall &amp; Stasiun Solo Balapan</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Menu</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-amber-500 transition">Beranda</a></li>
                        <li><a href="{{ route('rooms.index') }}" class="hover:text-amber-500 transition">Kamar</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-amber-500 transition">Tentang</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-amber-500 transition">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li>+62 271 123 456</li>
                        <li>info@twinstarhotel.com</li>
                        <li>Check-in: 14:00</li>
                        <li>Check-out: 12:00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Hotel Twin Star Surakarta. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>
