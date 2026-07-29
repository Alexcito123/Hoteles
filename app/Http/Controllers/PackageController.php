<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->with('items.bookable')->latest()->paginate(12);
        return view('packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        if (!$package->is_active) {
            abort(404);
        }
        $package->load('items.bookable');
        $individualTotal = $package->regular_price;
        $wishlisted = Auth::check() && Wishlist::where('user_id', Auth::id())
            ->where('wishlistable_type', Package::class)
            ->where('wishlistable_id', $package->id)
            ->exists();
        return view('packages.show', compact('package', 'individualTotal', 'wishlisted'));
    }
}
