@extends('layouts.admin')
@section('title', 'Kelola Reservasi - Admin')
@section('page-title', 'Kelola Reservasi')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div class="flex space-x-2">
        <a href="{{ route('admin.reservations.index') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">Semua</a>
        @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'checked_in' => 'Check-in', 'checked_out' => 'Check-out', 'cancelled' => 'Cancelled'] as $key => $label)
        <a href="{{ route('admin.reservations.index', ['status' => $key]) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('status') == $key ? 'bg-amber-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tamu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-in</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-out</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($reservations as $reservation)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">#{{ $reservation->id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $reservation->user->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $reservation->room->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $reservation->check_in->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $reservation->check_out->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.reservations.updateStatus', $reservation) }}" method="POST">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="text-xs rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                                @foreach(['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $reservation->status == $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.reservations.show', $reservation) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Detail</a>
                            <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Hapus reservasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-6 py-8 text-center text-gray-500">Tidak ada reservasi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $reservations->withQueryString()->links() }}</div>
@endsection
