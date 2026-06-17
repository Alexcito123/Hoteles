<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::withCount('rooms')->latest()->paginate(15);
        return view('admin.hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'address'          => 'required|string|max:255',
            'city'             => 'required|string|max:255',
            'country'          => 'required|string|max:255',
            'stars'            => 'required|integer|between:1,5',
            'description'      => 'nullable|string',
            'amenities'        => 'nullable|string',
            'main_image'       => 'nullable|string|max:255',
            'is_active'        => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        if (!empty($validated['amenities'])) {
            $validated['amenities'] = array_map('trim', explode(',', $validated['amenities']));
        }

        Hotel::create($validated);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel creado correctamente.');
    }

    public function show(Hotel $hotel)
    {
        $hotel->load('rooms');
        return view('admin.hotels.show', compact('hotel'));
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'address'          => 'required|string|max:255',
            'city'             => 'required|string|max:255',
            'country'          => 'required|string|max:255',
            'stars'            => 'required|integer|between:1,5',
            'description'      => 'nullable|string',
            'amenities'        => 'nullable|string',
            'main_image'       => 'nullable|string|max:255',
            'is_active'        => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        if (!empty($validated['amenities'])) {
            $validated['amenities'] = array_map('trim', explode(',', $validated['amenities']));
        } else {
            $validated['amenities'] = [];
        }

        $hotel->update($validated);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel actualizado correctamente.');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('admin.hotels.index')->with('success', 'Hotel eliminado correctamente.');
    }
}
