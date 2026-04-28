@extends('layouts.public')
@section('title', 'Reservasi ' . $room->name . ' - Hotel Twin Star')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="mb-8">
            <a href="{{ route('rooms.show', $room) }}" class="text-amber-600 hover:text-amber-700">&larr; Kembali ke Detail Kamar</a>
        </nav>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-amber-600 to-amber-700 text-white p-6">
                <h1 class="text-2xl font-bold">Formulir Reservasi</h1>
                <p class="text-amber-100">{{ $room->name }} - {{ $room->type }}</p>
            </div>

            <form action="{{ route('reservations.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">

                <div class="bg-amber-50 rounded-lg p-4 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $room->name }}</p>
                        <p class="text-sm text-gray-600">Kapasitas: {{ $room->capacity }} orang</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($room->price, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">/malam</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="check_in" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Check-in</label>
                        <input type="date" id="check_in" name="check_in" value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                    <div>
                        <label for="check_out" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Check-out</label>
                        <input type="date" id="check_out" name="check_out" value="{{ old('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    </div>
                </div>

                <div>
                    <label for="guests" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tamu</label>
                    <select id="guests" name="guests" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        @for($i = 1; $i <= $room->capacity; $i++)
                            <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }} Orang</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="special_request" class="block text-sm font-medium text-gray-700 mb-1">Permintaan Khusus (Opsional)</label>
                    <textarea id="special_request" name="special_request" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500" placeholder="Contoh: Kamar lantai atas, extra bantal, dll.">{{ old('special_request') }}</textarea>
                </div>

                <div id="price-summary" class="bg-gray-50 rounded-lg p-4 hidden">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Harga per malam</span>
                        <span class="font-medium">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Jumlah malam</span>
                        <span class="font-medium" id="nights-count">0</span>
                    </div>
                    <hr class="my-2">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span class="text-amber-600" id="total-price">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white py-3 rounded-lg font-semibold text-lg transition">
                    Konfirmasi Reservasi
                </button>
            </form>
        </div>
    </div>
</section>

<script>
    const pricePerNight = {{ $room->price }};
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const priceSummary = document.getElementById('price-summary');
    const nightsCount = document.getElementById('nights-count');
    const totalPrice = document.getElementById('total-price');

    function calculatePrice() {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        if (checkInInput.value && checkOutInput.value && checkOut > checkIn) {
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const total = nights * pricePerNight;
            nightsCount.textContent = nights + ' malam';
            totalPrice.textContent = 'Rp ' + total.toLocaleString('id-ID');
            priceSummary.classList.remove('hidden');
        } else {
            priceSummary.classList.add('hidden');
        }
    }

    checkInInput.addEventListener('change', function() {
        const nextDay = new Date(this.value);
        nextDay.setDate(nextDay.getDate() + 1);
        checkOutInput.min = nextDay.toISOString().split('T')[0];
        if (checkOutInput.value && new Date(checkOutInput.value) <= new Date(this.value)) {
            checkOutInput.value = nextDay.toISOString().split('T')[0];
        }
        calculatePrice();
    });

    checkOutInput.addEventListener('change', calculatePrice);
</script>
@endsection
