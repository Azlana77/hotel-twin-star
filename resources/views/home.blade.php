@extends('layouts.public')
@section('title', 'Hotel Twin Star - Penginapan Terbaik di Surakarta')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-amber-900 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRoLTJ2LTRoMnYtNGgtNHYyaC00di0ySDIwdjJoLTR2LTJoLTR2NGgydjRoLTJ2NGg0di0yaDR2Mmg0di0yaDR2MmgyVjM0eiIvPjwvZz48L2c+PC9zdmc+')] bg-repeat"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-36 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">
                Selamat Datang di<br>
                <span class="text-amber-400">Hotel Twin Star</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                Nikmati pengalaman menginap terbaik di jantung Kota Solo. Lokasi strategis dekat Stasiun Balapan & Luwes Mall dengan fasilitas lengkap dan pelayanan terbaik.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('rooms.index') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-8 py-4 rounded-lg text-lg font-semibold transition shadow-lg">
                    Lihat Kamar
                </a>
                <a href="{{ route('about') }}" class="border-2 border-white hover:bg-white hover:text-gray-900 text-white px-8 py-4 rounded-lg text-lg font-semibold transition">
                    Tentang Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Lokasi Strategis</h3>
                <p class="text-gray-600">5 menit dari Stasiun Solo Balapan & 2 menit dari Luwes Mall</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/></svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Wi-Fi Gratis</h3>
                <p class="text-gray-600">Akses internet cepat gratis di seluruh area hotel</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Resepsionis 24 Jam</h3>
                <p class="text-gray-600">Layanan front desk tersedia sepanjang hari</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Kolam Renang & Spa</h3>
                <p class="text-gray-600">Fasilitas kolam renang outdoor dan spa lengkap</p>
            </div>
        </div>
    </div>
</section>

<!-- Rooms Preview -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Kamar Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Pilih kamar yang sesuai dengan kebutuhan Anda. Semua kamar dilengkapi dengan fasilitas modern untuk kenyamanan Anda.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($rooms as $room)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group">
                <div class="h-48 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-80 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-gray-800">{{ $room->name }}</h3>
                        <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $room->type }}</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $room->description }}</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-amber-600">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                            <span class="text-gray-500 text-sm">/malam</span>
                        </div>
                        <a href="{{ route('rooms.show', $room) }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('rooms.index') }}" class="inline-block bg-gray-800 hover:bg-gray-900 text-white px-8 py-3 rounded-lg font-semibold transition">
                Lihat Semua Kamar &rarr;
            </a>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Tentang Hotel Twin Star</h2>
                <p class="text-gray-600 mb-4">
                    Hotel Twin Star Surakarta terletak di Jl. Natuna No. 4, Kestalan, Pasar Legi, Surakarta (Solo) 57133, Jawa Tengah, Indonesia. Berjarak hanya 5 menit berjalan kaki dari Stasiun Solo Balapan dan 2 menit dari Luwes Mall.
                </p>
                <p class="text-gray-600 mb-6">
                    Dengan rating 4.4 bintang dari ribuan ulasan positif, kami menyediakan kamar-kamar nyaman dilengkapi dengan AC, TV layar datar, Wi-Fi gratis, dan kamar mandi dalam. Fasilitas hotel meliputi kolam renang outdoor, spa, restoran, dan area parkir luas.
                </p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-amber-50 p-4 rounded-lg text-center">
                        <p class="text-3xl font-bold text-amber-600">4.4</p>
                        <p class="text-sm text-gray-600">Rating Google</p>
                    </div>
                    <div class="bg-amber-50 p-4 rounded-lg text-center">
                        <p class="text-3xl font-bold text-amber-600">1483+</p>
                        <p class="text-sm text-gray-600">Ulasan</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl p-8 h-80 flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-24 h-24 text-amber-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <p class="text-amber-800 font-semibold text-lg">Hotel Twin Star</p>
                    <p class="text-amber-700">Surakarta, Solo</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Lokasi Kami</h2>
            <p class="text-gray-600">Jl. Natuna No. 4, Kestalan, Pasar Legi, Surakarta (Solo) 57133</p>
        </div>
        <div class="rounded-xl overflow-hidden shadow-lg">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.1!2d110.8228901!3d-7.5598627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a168e5908a941%3A0xf6bd799ea1d74e50!2sTwin%20Star%20Hotel!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-amber-600 to-amber-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap untuk Menginap?</h2>
        <p class="text-amber-100 text-lg mb-8 max-w-2xl mx-auto">Pesan kamar sekarang dan nikmati pengalaman menginap terbaik di Hotel Twin Star Surakarta.</p>
        <a href="{{ route('rooms.index') }}" class="inline-block bg-white text-amber-700 px-8 py-4 rounded-lg text-lg font-bold hover:bg-gray-100 transition shadow-lg">
            Reservasi Sekarang
        </a>
    </div>
</section>
@endsection
