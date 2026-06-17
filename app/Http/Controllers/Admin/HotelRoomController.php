<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelRoom;
use Illuminate\Http\Request;

class HotelRoomController extends Controller
{
    public function index()
    {
        $rooms = HotelRoom::with('hotel')->latest()->paginate(15);
        return view('admin.hotel-rooms.index', compact('rooms'));
    }

    public function create()
    {
        $hotels = Hotel::all();
        return view('admin.hotel-rooms.create', compact('hotels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_id'         => 'required|exists:hotels,id',
            'type'             => 'required|string|max:255',
            'price_per_night'  => 'required|numeric|min:0',
            'capacity'         => 'required|integer|min:1',
            'available_rooms'  => 'required|integer|min:0',
            'description'      => 'nullable|string',
        ]);

        HotelRoom::create($validated);

        return redirect()->route('admin.hotel-rooms.index')->with('success', 'Habitación creada correctamente.');
    }

    public function edit(HotelRoom $hotelRoom)
    {
        $hotels = Hotel::all();
        return view('admin.hotel-rooms.edit', compact('hotelRoom', 'hotels'));
    }

    public function update(Request $request, HotelRoom $hotelRoom)
    {
        $validated = $request->validate([
            'hotel_id'         => 'required|exists:hotels,id',
            'type'             => 'required|string|max:255',
            'price_per_night'  => 'required|numeric|min:0',
            'capacity'         => 'required|integer|min:1',
            'available_rooms'  => 'required|integer|min:0',
            'description'      => 'nullable|string',
        ]);

        $hotelRoom->update($validated);

        return redirect()->route('admin.hotel-rooms.index')->with('success', 'Habitación actualizada correctamente.');
    }

    public function destroy(HotelRoom $hotelRoom)
    {
        $hotelRoom->delete();
        return redirect()->route('admin.hotel-rooms.index')->with('success', 'Habitación eliminada correctamente.');
    }
}
