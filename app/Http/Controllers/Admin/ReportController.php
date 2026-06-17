<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total');

        $bookingsPerMonth = Booking::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as total, SUM(bookings.total) as revenue')
            ->where('created_at', '>=', now()->subYear())
            ->where('status', '!=', 'cancelled')
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        $servicesDistribution = BookingItem::selectRaw("bookable_type, COUNT(*) as total")
            ->groupBy('bookable_type')
            ->get()
            ->map(function ($item) {
                $item->service = match ($item->bookable_type) {
                    'App\Models\Flight' => 'Vuelos',
                    'App\Models\Hotel'  => 'Hoteles',
                    'App\Models\Car'    => 'Autos',
                    default => 'Otros',
                };
                return $item;
            });

        $topDestinations = BookingItem::where('bookable_type', 'App\Models\Flight')
            ->join('flights', 'booking_items.bookable_id', '=', 'flights.id')
            ->select('flights.destination', DB::raw('COUNT(*) as total'))
            ->groupBy('flights.destination')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        return view('admin.reports', compact(
            'totalBookings', 'totalUsers', 'totalRevenue',
            'bookingsPerMonth', 'servicesDistribution', 'topDestinations'
        ));
    }
}
