<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::match(['get', 'post'], '/checkout', [App\Http\Controllers\BookingController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/coupon', [App\Http\Controllers\BookingController::class, 'applyCoupon'])->name('checkout.apply-coupon');
    Route::get('/checkout/coupon/remove', [App\Http\Controllers\BookingController::class, 'removeCoupon'])->name('checkout.remove-coupon');
    Route::post('/bookings/pay', [App\Http\Controllers\BookingController::class, 'pay'])->name('bookings.pay');
    Route::get('/bookings', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [App\Http\Controllers\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}/cancel', [App\Http\Controllers\BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

    Route::post('/chatbot/ask', [App\Http\Controllers\ChatbotController::class, 'ask'])->name('chatbot.ask');

    Route::get('/mis-puntos', [App\Http\Controllers\LoyaltyController::class, 'index'])->name('loyalty.index');

    Route::get('/favoritos', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/favoritos/toggle', [App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/notificaciones', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::put('/notificaciones/{notification}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::get('/facturas/{booking}', [App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/facturas/{booking}/download', [App\Http\Controllers\InvoiceController::class, 'download'])->name('invoices.download');
});

// Public flight routes
Route::get('/vuelos', [App\Http\Controllers\FlightController::class, 'index'])->name('flights.index');
Route::get('/vuelos/{flight}', [App\Http\Controllers\FlightController::class, 'show'])->name('flights.show');

// Public hotel routes
Route::get('/hoteles', [App\Http\Controllers\HotelController::class, 'index'])->name('hotels.index');
Route::get('/hoteles/{hotel}', [App\Http\Controllers\HotelController::class, 'show'])->name('hotels.show');

// Public car routes
Route::get('/autos', [App\Http\Controllers\CarController::class, 'index'])->name('cars.index');
Route::get('/autos/{car}', [App\Http\Controllers\CarController::class, 'show'])->name('cars.show');

// Public package routes
Route::get('/paquetes', [App\Http\Controllers\PackageController::class, 'index'])->name('packages.index');
Route::get('/paquetes/{package}', [App\Http\Controllers\PackageController::class, 'show'])->name('packages.show');

// Public contact routes
Route::get('/contacto', [App\Http\Controllers\ContactController::class, 'create'])->name('contact.create');
Route::post('/contacto', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('airlines', App\Http\Controllers\Admin\AirlineController::class);
    Route::resource('flights', App\Http\Controllers\Admin\FlightController::class);
    Route::resource('hotels', App\Http\Controllers\Admin\HotelController::class);
    Route::resource('hotel-rooms', App\Http\Controllers\Admin\HotelRoomController::class);
    Route::resource('car-categories', App\Http\Controllers\Admin\CarCategoryController::class);
    Route::resource('cars', App\Http\Controllers\Admin\CarController::class);
    Route::resource('packages', App\Http\Controllers\Admin\PackageController::class);
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('coupons', App\Http\Controllers\Admin\CouponController::class);
    Route::resource('chatbot-responses', App\Http\Controllers\Admin\ChatbotResponseController::class);
    Route::get('/invoices', [App\Http\Controllers\Admin\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [App\Http\Controllers\Admin\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/download', [App\Http\Controllers\Admin\InvoiceController::class, 'download'])->name('invoices.download');

    Route::get('/contact-messages', [App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{contactMessage}', [App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::delete('/contact-messages/{contactMessage}', [App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

    Route::get('/reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/bookings', function () {
        $bookings = \App\Models\Booking::with('user', 'items')->latest()->paginate(20);
        return view('admin.bookings', compact('bookings'));
    })->name('bookings');
    Route::get('/reportes', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports');
});

require __DIR__.'/auth.php';
