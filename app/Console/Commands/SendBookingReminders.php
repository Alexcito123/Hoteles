<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Mail\BookingReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders';
    protected $description = 'Send email reminders for bookings starting tomorrow';

    public function handle()
    {
        $bookings = Booking::where('status', 'confirmed')
            ->whereDate('start_date', now()->addDay()->toDateString())
            ->with('user', 'items')
            ->get();

        foreach ($bookings as $booking) {
            Mail::to($booking->user->email)->send(new BookingReminder($booking));

            \App\Models\Notification::create([
                'user_id' => $booking->user_id,
                'type' => 'reminder',
                'message' => "Recordatorio: tu reserva #{$booking->booking_number} comienza mañana.",
            ]);
        }

        $this->info("Sent {$bookings->count()} reminders.");
    }
}
