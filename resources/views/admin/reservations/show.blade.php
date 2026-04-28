@extends('layouts.admin')
@section('title', 'Detail Reservasi - Admin')
@section('page-title', 'Detail Reservasi #' . $reservation->id)

@section('content')
<a href="{{ route('admin.reservations.index') }}" class="text-amber-600 hover:text-amber-700 mb-6 inline-block">&larr; Kembali</a>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Tamu</h3>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Nama</span><span class="font-medium">{{ $reservation->user->name }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Email</span><span class="font-medium">{{ $reservation->user->email }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Telepon</span><span class="font-medium">{{ $reservation->user->phone ?? '-' }}</span></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Kamar</h3>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Kamar</span><span class="font-medium">{{ $reservation->room->name }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Tipe</span><span class="font-medium">{{ $reservation->room->type }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Harga/Malam</span><span class="font-medium">Rp {{ number_format($reservation->room->price, 0, ',', '.') }}</span></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Reservasi</h3>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Check-in</span><span class="font-medium">{{ $reservation->check_in->format('d M Y') }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Check-out</span><span class="font-medium">{{ $reservation->check_out->format('d M Y') }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Durasi</span><span class="font-medium">{{ $reservation->nights }} malam</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Tamu</span><span class="font-medium">{{ $reservation->guests }} orang</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Total</span><span class="font-bold text-amber-600">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span></div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Update Status</h3>
        <form action="{{ route('admin.reservations.updateStatus', $reservation) }}" method="POST" class="space-y-4">
            @csrf @method('PATCH')
            <select name="status" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'checked_in' => 'Check-in', 'checked_out' => 'Check-out', 'cancelled' => 'Cancelled'] as $key => $label)
                <option value="{{ $key }}" {{ $reservation->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white py-2 rounded-lg font-medium transition">Update Status</button>
        </form>

        @if($reservation->special_request)
        <div class="mt-4 p-3 bg-gray-50 rounded-lg">
            <p class="text-xs text-gray-500 mb-1">Permintaan Khusus:</p>
            <p class="text-sm text-gray-700">{{ $reservation->special_request }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
