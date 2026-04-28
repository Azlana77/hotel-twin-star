<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::where('status', 'available');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        $rooms = $query->orderBy('price')->paginate(9);
        $types = Room::select('type')->distinct()->pluck('type');

        return view('rooms.index', compact('rooms', 'types'));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }
}
