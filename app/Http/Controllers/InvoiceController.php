<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function show(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $invoice = $booking->invoice;

        if (!$invoice) {
            abort(404, 'Factura no disponible.');
        }

        return view('invoices.show', compact('invoice', 'booking'));
    }

    public function download(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $invoice = $booking->invoice;

        if (!$invoice) {
            abort(404, 'Factura no disponible.');
        }

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'booking'));

        return $pdf->download("factura-{$invoice->invoice_number}.pdf");
    }
}
