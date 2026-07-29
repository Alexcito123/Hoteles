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
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Invoice;
use App\Mail\BookingConfirmation;
use App\Mail\BookingCancellation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            abort(403, 'Los administradores no pueden ver reservas de clientes.');
        }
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
        if (auth()->user()->isAdmin()) {
            abort(403, 'Los administradores no pueden realizar reservas.');
        }

        if ($request->isMethod('get') && session('checkout_data')) {
            return view('bookings.checkout', session('checkout_data'));
        }

        if ($request->isMethod('get')) {
            return redirect()->route('flights.index');
        }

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
            $pointsEarned = session('applied_coupon') ? 0 : (int) floor($total / 10);
            $userLoyalty = LoyaltyPoint::where('user_id', auth()->id())->first();

            $checkoutData = compact('package', 'total', 'pointsEarned', 'userLoyalty');
            session()->put('checkout_data', $checkoutData);

            return view('bookings.checkout', $checkoutData);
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
        $pointsEarned = session('applied_coupon') ? 0 : (int) floor($total / 10);

        $relatedPackages = Package::whereHas('items', function ($q) use ($modelClass, $validated) {
            $q->where('bookable_type', $modelClass)
              ->where('bookable_id', $validated['bookable_id']);
        })->where('is_active', true)
          ->where('total_price', '<', $total)
          ->with('items.bookable')
          ->get();

        $userLoyalty = LoyaltyPoint::where('user_id', auth()->id())->first();
        $checkoutData = compact('validated', 'bookable', 'modelClass', 'days', 'unitPrice', 'total', 'pointsEarned', 'relatedPackages', 'userLoyalty');
        session()->put('checkout_data', $checkoutData);

        return view('bookings.checkout', $checkoutData);
    }

    public function pay(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            abort(403, 'Los administradores no pueden realizar pagos.');
        }

        if ($request->filled('coupon_id')) {
            $coupon = Coupon::find($request->coupon_id);
            if (!$coupon || !$coupon->isValid(auth()->id(), (float)$request->total)) {
                session()->forget('applied_coupon');
                return back()->withErrors(['coupon' => 'El cupón ya no es válido.'])->withInput();
            }
            $expectedDiscount = $coupon->calculateDiscount((float)$request->total);
            if (abs($expectedDiscount - (float)$request->coupon_discount) > 0.01) {
                session()->forget('applied_coupon');
                return back()->withErrors(['coupon' => 'Error en el descuento del cupón.'])->withInput();
            }
        }

        $pointsRedeemed = (int) ($request->points_redeemed ?? 0);
        $pointsDiscount = (float) ($request->points_discount ?? 0);
        $couponDiscount = (float) ($request->coupon_discount ?? 0);

        if ($pointsRedeemed > 0) {
            $loyalty = LoyaltyPoint::where('user_id', auth()->id())->first();
            if (!$loyalty || $loyalty->points < $pointsRedeemed) {
                return back()->withErrors(['points' => 'No tienes suficientes puntos.'])->withInput();
            }
            $expectedPointsDiscount = $pointsRedeemed / 10;
            if (abs($expectedPointsDiscount - $pointsDiscount) > 0.01) {
                return back()->withErrors(['points' => 'Error en el cálculo del descuento de puntos.'])->withInput();
            }
        }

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

            $bookingTotal = $validated['total'] - $couponDiscount;
            $cardAmount = $bookingTotal - $pointsDiscount;

            $transactionId = 'TXN-' . strtoupper(Str::random(12));

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'booking_number' => 'TRE-' . strtoupper(Str::random(8)),
                'status' => 'confirmed',
                'start_date' => now(),
                'end_date' => now()->addDays(7),
                'total' => $bookingTotal,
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
                'amount' => $cardAmount,
                'payment_method' => 'card',
                'status' => 'completed',
                'transaction_id' => $transactionId,
                'card_last_four' => substr($validated['card_number'], -4),
            ]);

            $loyalty = LoyaltyPoint::firstOrCreate(
                ['user_id' => auth()->id()],
                ['points' => 0, 'total_earned' => 0, 'tier' => LoyaltyPoint::TIER_BRONZE]
            );

            if ($pointsRedeemed > 0) {
                $loyalty->decrement('points', $pointsRedeemed);
                PointTransaction::create([
                    'user_id' => auth()->id(),
                    'points' => -$pointsRedeemed,
                    'type' => 'redeemed',
                    'concept' => "Canje en paquete #{$booking->booking_number}",
                    'reference_type' => Booking::class,
                    'reference_id' => $booking->id,
                ]);
            }

            $multiplier = LoyaltyPoint::multiplier($loyalty->tier);
            $pointsEarned = $request->filled('coupon_id') ? 0 : (int) floor((($validated['total'] - $couponDiscount) / 10) * $multiplier);
            if ($pointsEarned > 0) {
                $loyalty->increment('points', $pointsEarned);
                $loyalty->increment('total_earned', (int) floor(($validated['total'] - $couponDiscount) / 10));
                $loyalty->recalculateTier();

                PointTransaction::create([
                    'user_id' => auth()->id(),
                    'points' => $pointsEarned,
                    'type' => 'earned',
                    'concept' => "Paquete #{$booking->booking_number}",
                    'reference_type' => Booking::class,
                    'reference_id' => $booking->id,
                ]);
            }

            $loyalty->update(['last_activity_at' => now()]);

            Notification::create([
                'user_id' => auth()->id(),
                'type' => 'booking_confirmed',
                'message' => "Reserva de paquete #{$booking->booking_number} confirmada. Pago {$transactionId} aprobado. Ganaste {$pointsEarned} puntos.",
            ]);

            if ($request->filled('coupon_id')) {
                CouponUsage::create([
                    'coupon_id' => $request->coupon_id,
                    'user_id' => auth()->id(),
                    'booking_id' => $booking->id,
                ]);
                session()->forget('applied_coupon');
            }

            $totalDiscount = $couponDiscount + $pointsDiscount;
            $itemsTotal = $booking->items->sum(fn($i) => $i->price * $i->quantity);
            $booking->invoice()->create([
                'invoice_number' => Invoice::generateNumber(),
                'subtotal' => $itemsTotal,
                'discount' => $totalDiscount,
                'tax' => 0,
                'total' => $booking->total,
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            try {
                Mail::to($booking->user->email)->send(new BookingConfirmation($booking));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Error enviando correo de confirmación: ' . $e->getMessage());
            }

            session()->forget('checkout_data');
            session()->forget('applied_coupon');

            return redirect()->route('bookings.show', $booking)
                ->with('success', "Pago exitoso. Reserva de paquete #{$booking->booking_number} confirmada.");
        }

        session()->forget('checkout_data');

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

        $bookingTotal = $validated['total'] - $couponDiscount;
        $cardAmount = $bookingTotal - $pointsDiscount;

        $transactionId = 'TXN-' . strtoupper(Str::random(12));

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'booking_number' => 'TRE-' . strtoupper(Str::random(8)),
            'status' => 'confirmed',
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total' => $bookingTotal,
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
            'amount' => $cardAmount,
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

        $loyalty = LoyaltyPoint::firstOrCreate(
            ['user_id' => auth()->id()],
            ['points' => 0, 'total_earned' => 0, 'tier' => LoyaltyPoint::TIER_BRONZE]
        );

        if ($pointsRedeemed > 0) {
            $loyalty->decrement('points', $pointsRedeemed);
            PointTransaction::create([
                'user_id' => auth()->id(),
                'points' => -$pointsRedeemed,
                'type' => 'redeemed',
                'concept' => "Canje en reserva #{$booking->booking_number}",
                'reference_type' => Booking::class,
                'reference_id' => $booking->id,
            ]);
        }

        $multiplier = LoyaltyPoint::multiplier($loyalty->tier);
        $pointsEarned = $request->filled('coupon_id') ? 0 : (int) floor((($validated['total'] - $couponDiscount) / 10) * $multiplier);
        if ($pointsEarned > 0) {
            $loyalty->increment('points', $pointsEarned);
            $loyalty->increment('total_earned', (int) floor(($validated['total'] - $couponDiscount) / 10));
            $loyalty->recalculateTier();

            PointTransaction::create([
                'user_id' => auth()->id(),
                'points' => $pointsEarned,
                'type' => 'earned',
                'concept' => "Reserva #{$booking->booking_number}",
                'reference_type' => Booking::class,
                'reference_id' => $booking->id,
            ]);
        }

        $loyalty->update(['last_activity_at' => now()]);

        Notification::create([
            'user_id' => auth()->id(),
            'type' => 'booking_confirmed',
            'message' => "Reserva #{$booking->booking_number} confirmada. Pago {$transactionId} aprobado. Ganaste {$pointsEarned} puntos.",
        ]);

        if ($request->filled('coupon_id')) {
            CouponUsage::create([
                'coupon_id' => $request->coupon_id,
                'user_id' => auth()->id(),
                'booking_id' => $booking->id,
            ]);
            session()->forget('applied_coupon');
        }

        $totalDiscount = $couponDiscount + $pointsDiscount;
        $itemsTotal = $booking->items->sum(fn($i) => $i->price * $i->quantity);
        $booking->invoice()->create([
            'invoice_number' => Invoice::generateNumber(),
            'subtotal' => $itemsTotal,
            'discount' => $totalDiscount,
            'tax' => 0,
            'total' => $booking->total,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        try {
            Mail::to($booking->user->email)->send(new BookingConfirmation($booking));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Error enviando correo de confirmación: ' . $e->getMessage());
        }

        session()->forget('checkout_data');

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

        try {
            Mail::to($booking->user->email)->send(new BookingCancellation($booking));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Error enviando correo de cancelación: ' . $e->getMessage());
        }

        return back()->with('success', 'Reserva cancelada.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string|max:50',
            'total' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();

        if (!$coupon || !$coupon->isValid(auth()->id(), $request->total)) {
            return back()->withErrors(['coupon' => 'El cupón no es válido o ha expirado.'])->withInput();
        }

        $discount = $coupon->calculateDiscount($request->total);
        $finalTotal = $request->total - $discount;

        session()->put('applied_coupon', [
            'coupon_id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $discount,
            'final_total' => $finalTotal,
        ]);

        return back()->with('success', "Cupón {$coupon->code} aplicado. Descuento: \$" . number_format($discount, 2));
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        return back()->with('success', 'Cupón eliminado.');
    }
}
