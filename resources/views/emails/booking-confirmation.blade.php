<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><style>body{font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:600px;margin:0 auto;padding:20px}</style></head>
<body>
    <div style="text-align:center;margin-bottom:30px">
        <h1 style="color:#4F46E5">TravelEasy</h1>
        <p style="font-size:18px;color:#666">¡Reserva Confirmada!</p>
    </div>
    <div style="background:#f9fafb;border-radius:8px;padding:20px;margin-bottom:20px">
        <p><strong>Reserva:</strong> #{{ $booking->booking_number }}</p>
        <p><strong>Estado:</strong> {{ $booking->status === 'paid' ? 'Pagada' : ($booking->status === 'confirmed' ? 'Confirmada' : ($booking->status === 'cancelled' ? 'Cancelada' : ($booking->status === 'pending' ? 'Pendiente' : ucfirst($booking->status)))) }}</p>
        <p><strong>Fechas:</strong> {{ $booking->start_date->format('d/m/Y') }} → {{ $booking->end_date->format('d/m/Y') }}</p>
        <p><strong>Total pagado:</strong> ${{ number_format($booking->total, 2) }}</p>
    </div>
    <div style="margin-bottom:20px">
        <h3>Servicios reservados:</h3>
        @foreach($booking->items as $item)
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:6px;padding:12px;margin-bottom:8px">
            <p style="margin:0;font-weight:600">{{ $item->description }}</p>
            <p style="margin:0;font-size:13px;color:#666">Cantidad: {{ $item->quantity }} | ${{ number_format($item->price, 2) }} c/u</p>
        </div>
        @endforeach
    </div>
    @if($booking->payment)
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:6px;padding:12px;margin-bottom:20px">
        <p style="margin:0;font-size:14px;color:#166534"><strong>Pago aprobado</strong> — Transacción: {{ $booking->payment->transaction_id }}</p>
    </div>
    @endif
    <div style="text-align:center;padding-top:20px;border-top:1px solid #e5e7eb;font-size:13px;color:#999">
        <p>TravelEasy — Tu viaje perfecto, un solo lugar</p>
        <p>¿Preguntas? Contáctanos en hola@traveleasy.com</p>
    </div>
</body>
</html>
