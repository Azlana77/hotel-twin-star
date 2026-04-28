@extends('layouts.public')
@section('title', 'Kamar - Hotel Twin Star')

@section('content')
<section class="bg-gradient-to-br from-gray-900 to-amber-900 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Kamar & Tarif</h1>
        <p class="text-gray-300 text-lg max-w-2xl mx-auto">Temukan kamar yang sempurna untuk kebutuhan Anda</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filter -->
        <form action="{{ route('rooms.index') }}" method="GET" class="bg-white rounded-xl shadow-md p-6 mb-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Kamar</label>
                    <select name="type" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                        <option value="">Semua Tipe</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maksimal</label>
                    <select name="max_price" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                        <option value="">Semua Harga</option>
                        <option value="400000" {{ request('max_price') == '400000' ? 'selected' : '' }}>Hingga Rp 400.000</option>
                        <option value="600000" {{ request('max_price') == '600000' ? 'selected' : '' }}>Hingga Rp 600.000</option>
                        <option value="800000" {{ request('max_price') == '800000' ? 'selected' : '' }}>Hingga Rp 800.000</option>
                        <option value="1500000" {{ request('max_price') == '1500000' ? 'selected' : '' }}>Hingga Rp 1.500.000</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas Min</label>
                    <select name="capacity" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                        <option value="">Semua</option>
                        <option value="2" {{ request('capacity') == '2' ? 'selected' : '' }}>2+ Orang</option>
                        <option value="3" {{ request('capacity') == '3' ? 'selected' : '' }}>3+ Orang</option>
                        <option value="4" {{ request('capacity') == '4' ? 'selected' : '' }}>4+ Orang</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white py-2.5 rounded-lg font-medium transition">Filter</button>
                    <a href="{{ route('rooms.index') }}" class="px-4 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium transition text-gray-700">Reset</a>
                </div>
            </div>
        </form>

        <!-- Rooms Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($rooms as $room)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group">
                <div class="h-48 bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center relative">
                    @if($room->image)
                        <img src="{{ Storage::url($room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-20 h-20 text-white opacity-80 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    @endif
                    <span class="absolute top-3 right-3 bg-white text-amber-700 text-xs font-bold px-3 py-1 rounded-full">{{ $room->type }}</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $room->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $room->description }}</p>
                    <div class="flex items-center text-sm text-gray-500 mb-4 space-x-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $room->capacity }} orang
                        </span>
                        @if($room->size)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            {{ $room->size }} m&sup2;
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-amber-600">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                            <span class="text-gray-500 text-sm">/malam</span>
                        </div>
                        <a href="{{ route('rooms.show', $room) }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-gray-500 text-lg">Tidak ada kamar yang tersedia dengan filter ini.</p>
                <a href="{{ route('rooms.index') }}" class="text-amber-600 hover:text-amber-700 font-medium mt-2 inline-block">Reset filter</a>
            </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $rooms->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection
