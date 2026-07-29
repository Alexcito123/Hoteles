<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Flight;
use App\Models\HotelRoom;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::withCount('items')->latest()->paginate(15);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $flights = Flight::where('available_seats', '>', 0)->get();
        $hotelRooms = HotelRoom::with('hotel')->where('available_rooms', '>', 0)->get();
        $cars = Car::where('available_units', '>', 0)->where('is_active', true)->get();
        return view('admin.packages.create', compact('flights', 'hotelRooms', 'cars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_price' => 'required|numeric|min:0',
            'regular_price' => 'required|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'highlights' => 'nullable|string',
            'is_active' => 'boolean',
            'flight_id' => 'nullable|exists:flights,id',
            'hotel_room_id' => 'nullable|exists:hotel_rooms,id',
            'car_id' => 'nullable|exists:cars,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images/packages', 'public');
        }

        $package = Package::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'total_price' => $validated['total_price'],
            'regular_price' => $validated['regular_price'],
            'discount_percentage' => $validated['discount_percentage'] ?? null,
            'image' => $validated['image'] ?? null,
            'highlights' => $validated['highlights'] ? array_map('trim', explode(',', $validated['highlights'])) : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if (!empty($validated['flight_id'])) {
            PackageItem::create([
                'package_id' => $package->id,
                'bookable_type' => Flight::class,
                'bookable_id' => $validated['flight_id'],
                'quantity' => 1,
            ]);
        }

        if (!empty($validated['hotel_room_id'])) {
            PackageItem::create([
                'package_id' => $package->id,
                'bookable_type' => HotelRoom::class,
                'bookable_id' => $validated['hotel_room_id'],
                'quantity' => 1,
            ]);
        }

        if (!empty($validated['car_id'])) {
            PackageItem::create([
                'package_id' => $package->id,
                'bookable_type' => Car::class,
                'bookable_id' => $validated['car_id'],
                'quantity' => 1,
            ]);
        }

        return redirect()->route('admin.packages.index')->with('success', 'Paquete creado exitosamente.');
    }

    public function show(Package $package)
    {
        return redirect()->route('admin.packages.index');
    }

    public function edit(Package $package)
    {
        $package->load('items');
        $flights = Flight::where('available_seats', '>', 0)->get();
        $hotelRooms = HotelRoom::with('hotel')->where('available_rooms', '>', 0)->get();
        $cars = Car::where('available_units', '>', 0)->where('is_active', true)->get();

        $selectedFlight = $package->items->firstWhere('bookable_type', Flight::class);
        $selectedHotelRoom = $package->items->firstWhere('bookable_type', HotelRoom::class);
        $selectedCar = $package->items->firstWhere('bookable_type', Car::class);

        return view('admin.packages.edit', compact('package', 'flights', 'hotelRooms', 'cars', 'selectedFlight', 'selectedHotelRoom', 'selectedCar'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_price' => 'required|numeric|min:0',
            'regular_price' => 'required|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'highlights' => 'nullable|string',
            'is_active' => 'boolean',
            'flight_id' => 'nullable|exists:flights,id',
            'hotel_room_id' => 'nullable|exists:hotel_rooms,id',
            'car_id' => 'nullable|exists:cars,id',
        ]);

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $validated['image'] = $request->file('image')->store('images/packages', 'public');
        }

        if ($request->has('remove_image') && $package->image) {
            Storage::disk('public')->delete($package->image);
            $validated['image'] = null;
        }

        $package->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'total_price' => $validated['total_price'],
            'regular_price' => $validated['regular_price'],
            'discount_percentage' => $validated['discount_percentage'] ?? null,
            'image' => $validated['image'] ?? null,
            'highlights' => $validated['highlights'] ? array_map('trim', explode(',', $validated['highlights'])) : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $package->items()->delete();

        if (!empty($validated['flight_id'])) {
            PackageItem::create([
                'package_id' => $package->id,
                'bookable_type' => Flight::class,
                'bookable_id' => $validated['flight_id'],
                'quantity' => 1,
            ]);
        }

        if (!empty($validated['hotel_room_id'])) {
            PackageItem::create([
                'package_id' => $package->id,
                'bookable_type' => HotelRoom::class,
                'bookable_id' => $validated['hotel_room_id'],
                'quantity' => 1,
            ]);
        }

        if (!empty($validated['car_id'])) {
            PackageItem::create([
                'package_id' => $package->id,
                'bookable_type' => Car::class,
                'bookable_id' => $validated['car_id'],
                'quantity' => 1,
            ]);
        }

        return redirect()->route('admin.packages.index')->with('success', 'Paquete actualizado exitosamente.');
    }

    public function destroy(Package $package)
    {
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $package->items()->delete();
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Paquete eliminado exitosamente.');
    }
}
