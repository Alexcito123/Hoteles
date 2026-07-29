<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $hotel->load('rooms', 'reviews.user');
        $userReview = Auth::check()
            ? Review::where('user_id', Auth::id())
                ->where('reviewable_type', get_class($hotel))
                ->where('reviewable_id', $hotel->id)
                ->first()
            : null;
        $wishlisted = Auth::check() && Wishlist::where('user_id', Auth::id())
            ->where('wishlistable_type', Hotel::class)
            ->where('wishlistable_id', $hotel->id)
            ->exists();
        return view('hotels.show', compact('hotel', 'userReview', 'wishlisted'));
    }
}
