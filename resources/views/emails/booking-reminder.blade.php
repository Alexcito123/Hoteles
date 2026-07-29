<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><style>body{font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:600px;margin:0 auto;padding:20px}</style></head>
<body>
    <div style="text-align:center;margin-bottom:30px">
        <h1 style="color:#4F46E5">TravelEasy</h1>
        <p style="font-size:18px;color:#4F46E5">📅 Recordatorio de Viaje</p>
    </div>
    <p>Hola <strong>{{ $booking->user->name }}</strong>,</p>
    <p>Te recordamos que tu viaje comienza <strong>mañana</strong>.</p>
    <div style="background:#f9fafb;border-radius:8px;padding:20px;margin:20px 0">
        <p><strong>Reserva:</strong> #{{ $booking->booking_number }}</p>
        <p><strong>Inicio:</strong> {{ $booking->start_date->format('d/m/Y') }}</p>
        <p><strong>Fin:</strong> {{ $booking->end_date->format('d/m/Y') }}</p>
    </div>
    <div style="margin-bottom:20px">
        <h3>Tus servicios:</h3>
        @foreach($booking->items as $item)
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:6px;padding:12px;margin-bottom:8px">
            <p style="margin:0;font-weight:600">{{ $item->description }}</p>
        </div>
        @endforeach
    </div>
    <div style="text-align:center;padding-top:20px;border-top:1px solid #e5e7eb;font-size:13px;color:#999">
        <p>¡Disfruta tu viaje! 🎉</p>
        <p>TravelEasy</p>
    </div>
</body>
</html>
