<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = Room::where('status', 'available')->take(3)->get();
        return view('home', compact('rooms'));
    }

    public function about()
    {
        return view('about');
    }
}
