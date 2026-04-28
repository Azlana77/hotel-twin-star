<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function create(Room $room)
    {
        return view('reservations.create', compact('room'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'special_request' => 'nullable|string|max:500',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ($validated['guests'] > $room->capacity) {
            return back()->withErrors(['guests' => 'Jumlah tamu melebihi kapasitas kamar (' . $room->capacity . ' orang).'])->withInput();
        }

        if (!$room->isAvailable($validated['check_in'], $validated['check_out'])) {
            return back()->withErrors(['check_in' => 'Kamar tidak tersedia pada tanggal yang dipilih.'])->withInput();
        }

        $checkIn = \Carbon\Carbon::parse($validated['check_in']);
        $checkOut = \Carbon\Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $room->price * $nights;

        Reservation::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'special_request' => $validated['special_request'],
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibuat! Silakan tunggu konfirmasi dari admin.');
    }

    public function index()
    {
        $reservations = Auth::user()->reservations()
            ->with('room')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        return view('reservations.show', compact('reservation'));
    }

    public function cancel(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'pending' && $reservation->status !== 'confirmed') {
            return back()->withErrors(['status' => 'Reservasi tidak dapat dibatalkan.']);
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
