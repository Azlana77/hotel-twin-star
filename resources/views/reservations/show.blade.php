@extends('layouts.public')
@section('title', 'Detail Reservasi - Hotel Twin Star')

@section('content')
<section class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="mb-8">
            <a href="{{ route('reservations.index') }}" class="text-amber-600 hover:text-amber-700">&larr; Kembali ke Daftar Reservasi</a>
        </nav>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-amber-600 to-amber-700 text-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Detail Reservasi #{{ $reservation->id }}</h1>
                        <p class="text-amber-100">{{ $reservation->room->name }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-500',
                            'confirmed' => 'bg-green-500',
                            'checked_in' => 'bg-blue-500',
                            'checked_out' => 'bg-gray-500',
                            'cancelled' => 'bg-red-500',
                        ];
                        $statusLabels = [
                            'pending' => 'Menunggu Konfirmasi',
                            'confirmed' => 'Dikonfirmasi',
                            'checked_in' => 'Check-in',
                            'checked_out' => 'Check-out',
                            'cancelled' => 'Dibatalkan',
                        ];
                    @endphp
                    <span class="px-4 py-2 rounded-full text-sm font-bold {{ $statusColors[$reservation->status] }}">
                        {{ $statusLabels[$reservation->status] }}
                    </span>
                </div>
            </div>

            <div class="p-6 md:p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-3">Informasi Kamar</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500">Kamar</span><span class="font-medium">{{ $reservation->room->name }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Tipe</span><span class="font-medium">{{ $reservation->room->type }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Harga/Malam</span><span class="font-medium">Rp {{ number_format($reservation->room->price, 0, ',', '.') }}</span></div>
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-3">Detail Menginap</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500">Check-in</span><span class="font-medium">{{ $reservation->check_in->format('d M Y') }} (14:00)</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Check-out</span><span class="font-medium">{{ $reservation->check_out->format('d M Y') }} (12:00)</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Durasi</span><span class="font-medium">{{ $reservation->nights }} malam</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Tamu</span><span class="font-medium">{{ $reservation->guests }} orang</span></div>
                        </div>
                    </div>
                </div>

                @if($reservation->special_request)
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-800 mb-2">Permintaan Khusus</h3>
                    <p class="text-gray-600 text-sm">{{ $reservation->special_request }}</p>
                </div>
                @endif

                <div class="bg-amber-50 rounded-lg p-4">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                        <span class="text-2xl font-bold text-amber-600">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if(in_array($reservation->status, ['pending', 'confirmed']))
                <div class="flex justify-end">
                    <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium transition">Batalkan Reservasi</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
