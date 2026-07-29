<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()->wishlists()
            ->with('wishlistable')
            ->latest()
            ->get();

        return view('wishlists.index', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'wishlistable_type' => 'required|in:App\Models\Flight,App\Models\Hotel,App\Models\Car,App\Models\Package',
            'wishlistable_id' => 'required|integer',
        ]);

        $existing = Wishlist::where('user_id', auth()->id())
            ->where('wishlistable_type', $request->wishlistable_type)
            ->where('wishlistable_id', $request->wishlistable_id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Eliminado de favoritos.');
        }

        Wishlist::create([
            'user_id' => auth()->id(),
            'wishlistable_type' => $request->wishlistable_type,
            'wishlistable_id' => $request->wishlistable_id,
        ]);

        return back()->with('success', 'Añadido a favoritos.');
    }
}
