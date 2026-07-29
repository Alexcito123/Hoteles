<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('booking.user')->latest()->paginate(20);
        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('booking.user', 'booking.items');
        return view('admin.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $invoice->load('booking.user', 'booking.items');
        $booking = $invoice->booking;

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'booking'));

        return $pdf->download("factura-{$invoice->invoice_number}.pdf");
    }
}
