<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCategory;
use Illuminate\Http\Request;

class CarCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = CarCategory::withCount('cars')->latest()->get();
        return view('admin.car-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.car-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        CarCategory::create($validated);

        return redirect()->route('admin.car-categories.index')->with('success', 'Categoría creada correctamente.');
    }

    public function show(CarCategory $carCategory)
    {
        //
    }

    public function edit(CarCategory $carCategory)
    {
        return view('admin.car-categories.edit', compact('carCategory'));
    }

    public function update(Request $request, CarCategory $carCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $carCategory->update($validated);

        return redirect()->route('admin.car-categories.index')->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(CarCategory $carCategory)
    {
        $carCategory->delete();

        return redirect()->route('admin.car-categories.index')->with('success', 'Categoría eliminada correctamente.');
    }
}
