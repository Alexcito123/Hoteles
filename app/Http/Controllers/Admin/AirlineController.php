<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AirlineController extends Controller
{
    public function index()
    {
        $airlines = Airline::all();
        return view('admin.airlines.index', compact('airlines'));
    }

    public function create()
    {
        return view('admin.airlines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:airlines,code',
            'country' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('images/airlines', 'public');
        }

        Airline::create($validated);

        return redirect()->route('admin.airlines.index')->with('success', 'Aerolínea creada correctamente.');
    }

    public function show(Airline $airline)
    {
        $airline->load('flights');
        return view('admin.airlines.show', compact('airline'));
    }

    public function edit(Airline $airline)
    {
        return view('admin.airlines.edit', compact('airline'));
    }

    public function update(Request $request, Airline $airline)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:airlines,code,' . $airline->id,
            'country' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('logo')) {
            if ($airline->logo) {
                Storage::disk('public')->delete($airline->logo);
            }
            $validated['logo'] = $request->file('logo')->store('images/airlines', 'public');
        }

        if ($request->has('remove_logo') && $airline->logo) {
            Storage::disk('public')->delete($airline->logo);
            $validated['logo'] = null;
        }

        $airline->update($validated);

        return redirect()->route('admin.airlines.index')->with('success', 'Aerolínea actualizada correctamente.');
    }

    public function destroy(Airline $airline)
    {
        if ($airline->logo) {
            Storage::disk('public')->delete($airline->logo);
        }

        $airline->delete();

        return redirect()->route('admin.airlines.index')->with('success', 'Aerolínea eliminada correctamente.');
    }
}
