<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Flight;
use App\Models\HotelRoom;
use App\Models\Car;
use App\Models\Payment;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\LoyaltyPoint;
use App\Models\PointTransaction;
use App\Models\Notification;
use App\Models\Cancellation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()->with('items', 'payment')->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        $booking->load('items', 'cancellation', 'payment');
        return view('bookings.show', compact('booking'));
    }

    public function checkout(Request $request)
    {
        if ($request->type === 'package') {
            $package = Package::with('items.bookable')->findOrFail($request->package_id);

            foreach ($package->items as $item) {
                $bookable = $item->bookable;
                if ($bookable) {
                    $availableUnits = match ($item->bookable_type) {
                        Flight::class => $bookable->available_seats,
                        HotelRoom::class => $bookable->available_rooms,
                        Car::class => $bookable->available_units,
                        default => 0,
                    };
                    if ($availableUnits < $item->quantity) {
                        return back()->with('error', "No hay suficiente disponibilidad para uno de los servicios del paquete.");
                    }
                }
            }

            $total = $package->total_price;
            $pointsEarned = (int) floor($total / 10);

            return view('bookings.checkout', compact('package', 'total', 'pointsEarned'));
        }

        $validated = $request->validate([
            'bookable_type' => 'required|in:flight,hotel_room,car',
            'bookable_id' => 'required|integer',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $modelClass = match ($validated['bookable_type']) {
            'flight' => Flight::class,
            'hotel_room' => HotelRoom::class,
            'car' => Car::class,
        };

        $bookable = $modelClass::findOrFail($validated['bookable_id']);

        $availableUnits = match ($validated['bookable_type']) {
            'flight' => $bookable->available_seats,
            'hotel_room' => $bookable->available_rooms,
            'car' => $bookable->available_units,
        };

        if ($availableUnits < $validated['quantity']) {
            return back()->with('error', 'No hay suficiente disponibilidad para esta solicitud.');
        }

        $days = match ($validated['bookable_type']) {
            'flight' => 1,
            'hotel_room' => max(1, \Carbon\Carbon::parse($validated['start_date'])->diffInDays(\Carbon\Carbon::parse($validated['end_date']))),
            'car' => max(1, \Carbon\Carbon::parse($validated['start_date'])->diffInDays(\Carbon\Carbon::parse($validated['end_date']))),
        };

        $unitPrice = $validated['price'];
        $total = $unitPrice * $validated['quantity'] * $days;
        $pointsEarned = (int) floor($total / 10);

        $relatedPackages = Package::whereHas('items', function ($q) use ($modelClass, $validated) {
            $q->where('bookable_type', $modelClass)
              ->where('bookable_id', $validated['bookable_id']);
        })->where('is_active', true)
          ->where('total_price', '<', $total)
          ->with('items.bookable')
          ->get();

        return view('bookings.checkout', compact(
            'validated', 'bookable', 'modelClass', 'days', 'unitPrice', 'total', 'pointsEarned', 'relatedPackages'
        ));
    }

    public function pay(Request $request)
    {
        if ($request->type === 'package') {
            $package = Package::with('items.bookable')->findOrFail($request->package_id);

            foreach ($package->items as $item) {
                $bookable = $item->bookable;
                if ($bookable) {
                    $availableUnits = match ($item->bookable_type) {
                        Flight::class => $bookable->available_seats,
                        HotelRoom::class => $bookable->available_rooms,
                        Car::class => $bookable->available_units,
                        default => 0,
                    };
                    if ($availableUnits < $item->quantity) {
                        return back()->with('error', 'La disponibilidad cambió para uno de los servicios del paquete.');
                    }
                }
            }

            $validated = $request->validate([
                'total' => 'required|numeric|min:0',
                'card_number' => 'required|string|size:16',
                'card_name' => 'required|string|max:255',
                'card_expiry' => 'required|string|max:7',
                'card_cvv' => 'required|string|size:3',
            ]);

            if (abs($package->total_price - $validated['total']) > 0.01) {
                return back()->with('error', 'Error en el cálculo del total. Intenta de nuevo.');
            }

            $transactionId = 'TXN-' . strtoupper(Str::random(12));

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'booking_number' => 'TRE-' . strtoupper(Str::random(8)),
                'status' => 'confirmed',
                'start_date' => now(),
                'end_date' => now()->addDays(7),
                'total' => $validated['total'],
            ]);

            foreach ($package->items as $item) {
                $bookable = $item->bookable;
                $itemPrice = match ($item->bookable_type) {
                    Flight::class => $bookable->price ?? 0,
                    HotelRoom::class => $bookable->price_per_night ?? 0,
                    Car::class => $bookable->price_per_day ?? 0,
                    default => 0,
                };

                BookingItem::create([
                    'booking_id' => $booking->id,
                    'bookable_type' => $item->bookable_type,
                    'bookable_id' => $item->bookable_id,
                    'description' => match ($item->bookable_type) {
                        Flight::class => "Vuelo {$bookable->origin} → {$bookable->destination}",
                        HotelRoom::class => "Hotel {$bookable->hotel->name} - {$bookable->type}",
                        Car::class => "Auto {$bookable->brand} {$bookable->model} ({$bookable->year})",
                        default => 'Servicio del paquete',
                    },
                    'price' => $itemPrice,
                    'quantity' => $item->quantity,
                ]);

                match ($item->bookable_type) {
                    Flight::class => $bookable->decrement('available_seats', $item->quantity),
                    HotelRoom::class => $bookable->decrement('available_rooms', $item->quantity),
                    Car::class => $bookable->decrement('available_units', $item->quantity),
                    default => null,
                };
            }

            Payment::create([
                'user_id' => auth()->id(),
                'booking_id' => $booking->id,
                'amount' => $validated['total'],
                'payment_method' => 'card',
                'status' => 'completed',
                'transaction_id' => $transactionId,
                'card_last_four' => substr($validated['card_number'], -4),
            ]);

            $pointsEarned = (int) floor($validated['total'] / 10);
            $loyalty = LoyaltyPoint::firstOrCreate(
                ['user_id' => auth()->id()],
                ['points' => 0]
            );
            $loyalty->increment('points', $pointsEarned);

            PointTransaction::create([
                'user_id' => auth()->id(),
                'points' => $pointsEarned,
                'type' => 'earned',
                'concept' => "Paquete #{$booking->booking_number}",
                'reference_type' => Booking::class,
                'reference_id' => $booking->id,
            ]);

            Notification::create([
                'user_id' => auth()->id(),
                'type' => 'booking_confirmed',
                'message' => "Reserva de paquete #{$booking->booking_number} confirmada. Pago {$transactionId} aprobado. Ganaste {$pointsEarned} puntos.",
            ]);

            return redirect()->route('bookings.show', $booking)
                ->with('success', "Pago exitoso. Reserva de paquete #{$booking->booking_number} confirmada.");
        }

        $validated = $request->validate([
            'bookable_type' => 'required|in:flight,hotel_room,car',
            'bookable_id' => 'required|integer',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'total' => 'required|numeric|min:0',
            'card_number' => 'required|string|size:16',
            'card_name' => 'required|string|max:255',
            'card_expiry' => 'required|string|max:7',
            'card_cvv' => 'required|string|size:3',
        ]);

        $modelClass = match ($validated['bookable_type']) {
            'flight' => Flight::class,
            'hotel_room' => HotelRoom::class,
            'car' => Car::class,
        };

        $bookable = $modelClass::findOrFail($validated['bookable_id']);

        $availableUnits = match ($validated['bookable_type']) {
            'flight' => $bookable->available_seats,
            'hotel_room' => $bookable->available_rooms,
            'car' => $bookable->available_units,
        };

        if ($availableUnits < $validated['quantity']) {
            return back()->with('error', 'La disponibilidad cambió. Ya no hay suficientes unidades disponibles.');
        }

        $days = match ($validated['bookable_type']) {
            'flight' => 1,
            'hotel_room' => max(1, \Carbon\Carbon::parse($validated['start_date'])->diffInDays(\Carbon\Carbon::parse($validated['end_date']))),
            'car' => max(1, \Carbon\Carbon::parse($validated['start_date'])->diffInDays(\Carbon\Carbon::parse($validated['end_date']))),
        };

        $expectedTotal = $validated['price'] * $validated['quantity'] * $days;

        if (abs($expectedTotal - $validated['total']) > 0.01) {
            return back()->with('error', 'Error en el cálculo del total. Intenta de nuevo.');
        }

        $transactionId = 'TXN-' . strtoupper(Str::random(12));

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'booking_number' => 'TRE-' . strtoupper(Str::random(8)),
            'status' => 'confirmed',
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total' => $validated['total'],
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'bookable_type' => $modelClass,
            'bookable_id' => $bookable->id,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
        ]);

        Payment::create([
            'user_id' => auth()->id(),
            'booking_id' => $booking->id,
            'amount' => $validated['total'],
            'payment_method' => 'card',
            'status' => 'completed',
            'transaction_id' => $transactionId,
            'card_last_four' => substr($validated['card_number'], -4),
        ]);

        match ($validated['bookable_type']) {
            'flight' => $bookable->decrement('available_seats', $validated['quantity']),
            'hotel_room' => $bookable->decrement('available_rooms', $validated['quantity']),
            'car' => $bookable->decrement('available_units', $validated['quantity']),
        };

        $pointsEarned = (int) floor($validated['total'] / 10);
        $loyalty = LoyaltyPoint::firstOrCreate(
            ['user_id' => auth()->id()],
            ['points' => 0]
        );
        $loyalty->increment('points', $pointsEarned);

        PointTransaction::create([
            'user_id' => auth()->id(),
            'points' => $pointsEarned,
            'type' => 'earned',
            'concept' => "Reserva #{$booking->booking_number}",
            'reference_type' => Booking::class,
            'reference_id' => $booking->id,
        ]);

        Notification::create([
            'user_id' => auth()->id(),
            'type' => 'booking_confirmed',
            'message' => "Reserva #{$booking->booking_number} confirmada. Pago {$transactionId} aprobado. Ganaste {$pointsEarned} puntos.",
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('success', "Pago exitoso. Reserva #{$booking->booking_number} confirmada.");
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Esta reserva ya está cancelada.');
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        foreach ($booking->items as $item) {
            $bookable = $item->bookable;
            if ($bookable) {
                match ($item->bookable_type) {
                    Flight::class => $bookable->increment('available_seats', $item->quantity),
                    HotelRoom::class => $bookable->increment('available_rooms', $item->quantity),
                    Car::class => $bookable->increment('available_units', $item->quantity),
                };
            }
        }

        $booking->update(['status' => 'cancelled']);

        Cancellation::create([
            'booking_id' => $booking->id,
            'reason' => $validated['reason'],
            'refund_amount' => 0,
        ]);

        Notification::create([
            'user_id' => $booking->user_id,
            'type' => 'booking_cancelled',
            'message' => "Reserva #{$booking->booking_number} cancelada.",
        ]);

        return back()->with('success', 'Reserva cancelada.');
    }
}
