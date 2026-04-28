<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'revenue' => Reservation::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('total_price'),
            'unread_messages' => Contact::where('is_read', false)->count(),
        ];

        $latestReservations = Reservation::with(['user', 'room'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestReservations'));
    }
}
