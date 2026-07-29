<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\Flight;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $query = Flight::with('airline');

        if ($request->filled('origin')) {
            $query->where('origin', 'like', '%' . $request->origin . '%');
        }

        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_date', $request->date);
        }

        if ($request->filled('airline_id')) {
            $query->where('airline_id', $request->airline_id);
        }

        $flights = $query->where('available_seats', '>', 0)
            ->whereDate('departure_date', '>=', now())
            ->orderBy('departure_date')
            ->orderBy('departure_time')
            ->paginate(10);

        return view('flights.index', compact('flights'));
    }

    public function show(Flight $flight)
    {
        $flight->load('airline', 'reviews.user');
        $userReview = Auth::check()
            ? Review::where('user_id', Auth::id())
                ->where('reviewable_type', get_class($flight))
                ->where('reviewable_id', $flight->id)
                ->first()
            : null;
        $wishlisted = Auth::check() && Wishlist::where('user_id', Auth::id())
            ->where('wishlistable_type', Flight::class)
            ->where('wishlistable_id', $flight->id)
            ->exists();
        return view('flights.show', compact('flight', 'userReview', 'wishlisted'));
    }
}
