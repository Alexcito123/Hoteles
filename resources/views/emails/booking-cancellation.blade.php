<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><style>body{font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:600px;margin:0 auto;padding:20px}</style></head>
<body>
    <div style="text-align:center;margin-bottom:30px">
        <h1 style="color:#4F46E5">TravelEasy</h1>
        <p style="font-size:18px;color:#dc2626">Reserva Cancelada</p>
    </div>
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:20px;margin-bottom:20px">
        <p><strong>Reserva:</strong> #{{ $booking->booking_number }}</p>
        <p><strong>Estado:</strong> Cancelada</p>
        <p><strong>Total:</strong> ${{ number_format($booking->total, 2) }}</p>
    </div>
    @if($booking->cancellation)
    <div style="margin-bottom:20px">
        <p><strong>Motivo:</strong> {{ $booking->cancellation->reason }}</p>
        <p><strong>Fecha de cancelación:</strong> {{ $booking->cancellation->created_at->format('d/m/Y H:i') }}</p>
    </div>
    @endif
    <div style="text-align:center;padding-top:20px;border-top:1px solid #e5e7eb;font-size:13px;color:#999">
        <p>TravelEasy — Tu viaje perfecto, un solo lugar</p>
    </div>
</body>
</html>
