<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::with('category')->latest()->paginate(15);
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        $categories = CarCategory::all();
        return view('admin.cars.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_category_id' => 'required|exists:car_categories,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:2099',
            'price_per_day' => 'required|numeric|min:0',
            'transmission' => 'required|in:manual,automatic',
            'seats' => 'required|integer|min:1',
            'image' => 'nullable|string|max:500',
            'available_units' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Car::create($validated);

        return redirect()->route('admin.cars.index')->with('success', 'Auto creado correctamente.');
    }

    public function show(Car $car)
    {
        //
    }

    public function edit(Car $car)
    {
        $categories = CarCategory::all();
        return view('admin.cars.edit', compact('car', 'categories'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'car_category_id' => 'required|exists:car_categories,id',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:2099',
            'price_per_day' => 'required|numeric|min:0',
            'transmission' => 'required|in:manual,automatic',
            'seats' => 'required|integer|min:1',
            'image' => 'nullable|string|max:500',
            'available_units' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $car->update($validated);

        return redirect()->route('admin.cars.index')->with('success', 'Auto actualizado correctamente.');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('admin.cars.index')->with('success', 'Auto eliminado correctamente.');
    }
}
