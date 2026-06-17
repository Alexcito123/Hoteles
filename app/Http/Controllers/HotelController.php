<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::where('is_active', true)->with('rooms')->withCount('rooms');

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('guests')) {
            $query->whereHas('rooms', function ($q) use ($request) {
                $q->where('capacity', '>=', $request->guests)
                  ->where('available_rooms', '>', 0);
            });
        }

        $hotels = $query->latest()->paginate(12);

        return view('hotels.index', compact('hotels'));
    }

    public function show(Hotel $hotel)
    {
        $hotel->load('rooms');
        return view('hotels.show', compact('hotel'));
    }
}
