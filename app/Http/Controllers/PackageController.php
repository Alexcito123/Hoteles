<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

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
        return view('packages.show', compact('package', 'individualTotal'));
    }
}
