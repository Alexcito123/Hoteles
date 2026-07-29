<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $car->load('category', 'reviews.user');
        $userReview = Auth::check()
            ? Review::where('user_id', Auth::id())
                ->where('reviewable_type', get_class($car))
                ->where('reviewable_id', $car->id)
                ->first()
            : null;
        $wishlisted = Auth::check() && Wishlist::where('user_id', Auth::id())
            ->where('wishlistable_type', Car::class)
            ->where('wishlistable_id', $car->id)
            ->exists();
        return view('cars.show', compact('car', 'userReview', 'wishlisted'));
    }
}
