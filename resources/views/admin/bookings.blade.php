<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Todas las Reservas</h2>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">#</th>
                                <th class="text-left py-2">Usuario</th>
                                <th class="text-left py-2">Estado</th>
                                <th class="text-left py-2">Fechas</th>
                                <th class="text-left py-2">Total</th>
                                <th class="text-left py-2">Fecha Reserva</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr class="border-b">
                                <td class="py-2">{{ $booking->booking_number }}</td>
                                <td class="py-2">{{ $booking->user->name }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 text-xs rounded {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : ($booking->status === 'cancelled' ? 'bg-red-100 text-red-800' : ($booking->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                        {{ $booking->status === 'paid' ? 'Pagada' : ($booking->status === 'confirmed' ? 'Confirmada' : ($booking->status === 'cancelled' ? 'Cancelada' : ($booking->status === 'pending' ? 'Pendiente' : ucfirst($booking->status)))) }}
                                    </span>
                                </td>
                                <td class="py-2">{{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}</td>
                                <td class="py-2">${{ number_format($booking->total, 2) }}</td>
                                <td class="py-2">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
