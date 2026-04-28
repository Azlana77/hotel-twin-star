@extends('layouts.public')
@section('title', 'Reservasi Saya - Hotel Twin Star')

@section('content')
<section class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Reservasi Saya</h1>
            <a href="{{ route('rooms.index') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg font-medium transition">Buat Reservasi Baru</a>
        </div>

        @if($reservations->count() > 0)
        <div class="space-y-4">
            @foreach($reservations as $reservation)
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-bold text-gray-800">{{ $reservation->room->name }}</h3>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'checked_in' => 'bg-blue-100 text-blue-800',
                                    'checked_out' => 'bg-gray-100 text-gray-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                                $statusLabels = [
                                    'pending' => 'Menunggu Konfirmasi',
                                    'confirmed' => 'Dikonfirmasi',
                                    'checked_in' => 'Check-in',
                                    'checked_out' => 'Check-out',
                                    'cancelled' => 'Dibatalkan',
                                ];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $statusColors[$reservation->status] }}">
                                {{ $statusLabels[$reservation->status] }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm text-gray-600">
                            <div>
                                <span class="text-gray-400">Check-in:</span>
                                <p class="font-medium">{{ $reservation->check_in->format('d M Y') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-400">Check-out:</span>
                                <p class="font-medium">{{ $reservation->check_out->format('d M Y') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-400">Tamu:</span>
                                <p class="font-medium">{{ $reservation->guests }} orang</p>
                            </div>
                            <div>
                                <span class="text-gray-400">Total:</span>
                                <p class="font-bold text-amber-600">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('reservations.show', $reservation) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">Detail</a>
                        @if(in_array($reservation->status, ['pending', 'confirmed']))
                        <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg text-sm font-medium transition">Batalkan</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $reservations->links() }}
        </div>
        @else
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Belum Ada Reservasi</h3>
            <p class="text-gray-500 mb-6">Anda belum memiliki reservasi. Mulai dengan memilih kamar favorit Anda.</p>
            <a href="{{ route('rooms.index') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-lg font-medium transition">Lihat Kamar</a>
        </div>
        @endif
    </div>
</section>
@endsection
