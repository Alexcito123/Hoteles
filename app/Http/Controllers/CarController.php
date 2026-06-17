<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::where('is_active', true)->with('category');

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('car_category_id', $request->category_id);
        }

        $cars = $query->latest()->paginate(12);

        $categories = CarCategory::all();

        return view('cars.index', compact('cars', 'categories'));
    }

    public function show(Car $car)
    {
        $car->load('category');
        return view('cars.show', compact('car'));
    }
}
