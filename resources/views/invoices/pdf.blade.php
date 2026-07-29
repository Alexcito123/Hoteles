<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 40px; }
        .header-left h1 { font-size: 24px; color: #1a1a2e; }
        .header-left p { font-size: 11px; color: #666; }
        .header-right { text-align: right; }
        .header-right h2 { font-size: 18px; color: #1a1a2e; margin-bottom: 4px; }
        .header-right p { font-size: 11px; color: #666; }
        .info { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .info h3 { font-size: 10px; text-transform: uppercase; color: #999; letter-spacing: 1px; margin-bottom: 6px; }
        .info p { font-size: 12px; color: #333; }
        .info .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { text-align: left; padding: 10px 8px; font-size: 10px; text-transform: uppercase; color: #999; border-bottom: 2px solid #eee; letter-spacing: 1px; }
        th.right { text-align: right; }
        td { padding: 10px 8px; border-bottom: 1px solid #f0f0f0; font-size: 12px; color: #333; }
        td.right { text-align: right; }
        .totals { width: 250px; margin-left: auto; }
        .totals .row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 12px; }
        .totals .row.total { border-top: 2px solid #333; font-weight: bold; font-size: 14px; padding-top: 8px; margin-top: 4px; }
        .totals .discount { color: #16a34a; }
        .footer { text-align: center; margin-top: 50px; font-size: 10px; color: #999; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: bold; vertical-align: text-bottom; margin-top: 1px; }
        .badge.paid { background: #dcfce7; color: #166534; }
        .badge.cancelled { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <h1>TravelEasy</h1>
            <p>Reserva de viajes</p>
        </div>
        <div class="header-right">
            <h2>FACTURA</h2>
            <p>{{ $invoice->invoice_number }}</p>
            <p>{{ $invoice->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="info">
        <div>
            <h3>Cliente</h3>
            <p>{{ $booking->user->name }}</p>
            <p>{{ $booking->user->email }}</p>
        </div>
        <div class="right">
            <h3>Reserva</h3>
            <p>#{{ $booking->booking_number }}</p>
            <p>{{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}</p>
            <p>Estado: <span class="badge {{ $invoice->status }}">{{ $invoice->status === 'paid' ? 'Pagado' : ($invoice->status === 'cancelled' ? 'Cancelada' : ucfirst($invoice->status)) }}</span></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Servicio</th>
                <th class="right">Precio</th>
                <th class="right">Cant.</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booking->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td class="right">${{ number_format($item->price, 2) }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">${{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="row">
            <span>Subtotal</span>
            <span>${{ number_format($invoice->subtotal, 2) }}</span>
        </div>
        @if($invoice->discount > 0)
        <div class="row discount">
            <span>Descuento</span>
            <span>-${{ number_format($invoice->discount, 2) }}</span>
        </div>
        @endif
        @if($invoice->tax > 0)
        <div class="row">
            <span>Impuestos</span>
            <span>${{ number_format($invoice->tax, 2) }}</span>
        </div>
        @endif
        <div class="row total">
            <span>Total</span>
            <span>${{ number_format($invoice->total, 2) }}</span>
        </div>
    </div>

    <div class="footer">
        <p>TravelEasy - Reserva de viajes</p>
        <p>Esta factura fue generada electrónicamente.</p>
    </div>
</body>
</html>
