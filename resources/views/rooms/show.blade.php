@extends('layouts.public')
@section('title', $room->name . ' - Hotel Twin Star')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="mb-8">
            <a href="{{ route('rooms.index') }}" class="text-amber-600 hover:text-amber-700">&larr; Kembali ke Daftar Kamar</a>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="h-64 md:h-96 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                        @if($room->image)
                            <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-32 h-32 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        @endif
                    </div>
                    <div class="p-8">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h1 class="text-3xl font-bold text-gray-800">{{ $room->name }}</h1>
                                <span class="inline-block bg-amber-100 text-amber-800 text-sm font-semibold px-3 py-1 rounded-full mt-2">{{ $room->type }}</span>
                            </div>
                        </div>

                        <p class="text-gray-600 mb-6 leading-relaxed">{{ $room->description }}</p>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <svg class="w-6 h-6 text-amber-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <p class="text-sm text-gray-500">Kapasitas</p>
                                <p class="font-semibold text-gray-800">{{ $room->capacity }} Orang</p>
                            </div>
                            @if($room->size)
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <svg class="w-6 h-6 text-amber-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                <p class="text-sm text-gray-500">Ukuran</p>
                                <p class="font-semibold text-gray-800">{{ $room->size }} m&sup2;</p>
                            </div>
                            @endif
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <svg class="w-6 h-6 text-amber-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-sm text-gray-500">Status</p>
                                <p class="font-semibold text-green-600">Tersedia</p>
                            </div>
                        </div>

                        @if($room->facilities && count($room->facilities) > 0)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Fasilitas Kamar</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($room->facilities as $facility)
                                <span class="bg-amber-50 text-amber-700 px-3 py-1.5 rounded-full text-sm font-medium">{{ $facility }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <div class="text-center mb-6">
                        <p class="text-sm text-gray-500">Harga mulai dari</p>
                        <p class="text-3xl font-bold text-amber-600">Rp {{ number_format($room->price, 0, ',', '.') }}</p>
                        <p class="text-gray-500">/malam</p>
                    </div>

                    @auth
                        <a href="{{ route('reservations.create', $room) }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white text-center py-3 rounded-lg font-semibold transition">
                            Reservasi Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white text-center py-3 rounded-lg font-semibold transition">
                            Login untuk Reservasi
                        </a>
                        <p class="text-center text-sm text-gray-500 mt-3">Belum punya akun? <a href="{{ route('register') }}" class="text-amber-600 hover:text-amber-700">Daftar</a></p>
                    @endauth

                    <div class="mt-6 border-t pt-6 space-y-3 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Check-in</span>
                            <span class="font-medium">14:00 WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Check-out</span>
                            <span class="font-medium">12:00 WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pembayaran</span>
                            <span class="font-medium">Di Hotel</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
