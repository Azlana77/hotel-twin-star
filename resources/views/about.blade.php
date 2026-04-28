@extends('layouts.public')
@section('title', 'Tentang Kami - Hotel Twin Star')

@section('content')
<section class="bg-gradient-to-br from-gray-900 to-amber-900 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Tentang Hotel Twin Star</h1>
        <p class="text-gray-300 text-lg max-w-2xl mx-auto">Mengenal lebih dekat hotel kebanggaan Kota Solo</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Sejarah & Profil</h2>
                <p class="text-gray-600 mb-4">Hotel Twin Star Surakarta merupakan hotel bintang 2 yang berlokasi strategis di Jl. Natuna No. 4, Kestalan, Pasar Legi, Surakarta (Solo) 57133, Jawa Tengah, Indonesia.</p>
                <p class="text-gray-600 mb-4">Berjarak hanya 0.6 km dari jembatan penghubung antara Terminal Tirtonadi dengan Stasiun Balapan Solo, hotel ini menjadi pilihan tepat bagi wisatawan yang ingin menjelajahi keindahan Kota Solo.</p>
                <p class="text-gray-600">Dengan total 41 kamar dan beragam fasilitas modern, kami berkomitmen memberikan pengalaman menginap yang nyaman dan berkesan bagi setiap tamu.</p>
            </div>
            <div class="bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl p-8 h-80 flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-24 h-24 text-amber-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <p class="text-amber-800 font-bold text-2xl">Twin Star Hotel</p>
                    <p class="text-amber-700">Est. Surakarta, Solo</p>
                </div>
            </div>
        </div>

        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Fasilitas Hotel</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                $facilities = [
                    ['name' => 'Kolam Renang Outdoor', 'desc' => 'Kolam renang luar ruangan untuk bersantai dan berenang', 'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
                    ['name' => 'Spa & Wellness', 'desc' => 'Layanan spa dengan perawatan lengkap untuk relaksasi', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                    ['name' => 'Restoran', 'desc' => 'Restoran dengan menu Indonesia dan area makan outdoor', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                    ['name' => 'Wi-Fi Gratis', 'desc' => 'Akses internet berkecepatan tinggi di seluruh area', 'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0'],
                    ['name' => 'Parkir Luas', 'desc' => 'Area parkir gratis yang luas dan aman', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    ['name' => 'Resepsionis 24 Jam', 'desc' => 'Layanan front desk yang selalu siap membantu', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
                @endphp
                @foreach($facilities as $facility)
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-amber-50 transition">
                    <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $facility['icon'] }}"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $facility['name'] }}</h3>
                    <p class="text-gray-600 text-sm">{{ $facility['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Lokasi & Akses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Alamat</h3>
                    <p class="text-gray-600 mb-2">Jl. Natuna No. 4, Kestalan, Pasar Legi</p>
                    <p class="text-gray-600 mb-2">Surakarta (Solo) 57133</p>
                    <p class="text-gray-600 mb-4">Jawa Tengah, Indonesia</p>
                    <a href="https://maps.app.goo.gl/nUD3WMoXyCwNrCvHA" target="_blank" class="text-amber-600 hover:text-amber-700 font-medium">Buka di Google Maps &rarr;</a>
                </div>
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Jarak dari Landmark</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex justify-between"><span>Stasiun Solo Balapan</span><span class="font-medium">500 m (5 menit jalan)</span></li>
                        <li class="flex justify-between"><span>Luwes Mall</span><span class="font-medium">200 m (2 menit jalan)</span></li>
                        <li class="flex justify-between"><span>Pusat Kota Solo</span><span class="font-medium">1.5 km (20 menit jalan)</span></li>
                        <li class="flex justify-between"><span>Taman Balekambang</span><span class="font-medium">3 km (5 menit mobil)</span></li>
                        <li class="flex justify-between"><span>Bandara Adi Sumarmo</span><span class="font-medium">15 km (25 menit mobil)</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
