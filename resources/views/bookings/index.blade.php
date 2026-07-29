<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis Reservas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($bookings->count() > 0)
                        <div class="space-y-4">
                            @foreach($bookings as $booking)
                            <a href="{{ route('bookings.show', $booking) }}" class="block border rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-semibold">#{{ $booking->booking_number }}</p>
                                        <p class="text-sm text-gray-600">
                                            @foreach($booking->items as $item)
                                                {{ $item->description }}@if(!$loop->last), @endif
                                            @endforeach
                                        </p>
                                        <p class="text-sm text-gray-500">{{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-1 text-xs rounded {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : ($booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : ($booking->status == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                            {{ $booking->status === 'paid' ? 'Pagada' : ($booking->status === 'confirmed' ? 'Confirmada' : ($booking->status === 'cancelled' ? 'Cancelada' : ($booking->status === 'pending' ? 'Pendiente' : ucfirst($booking->status)))) }}
                                        </span>
                                        <p class="text-lg font-bold mt-1">${{ number_format($booking->total, 2) }}</p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                        <div class="mt-4">{{ $bookings->links() }}</div>
                    @else
                        <p class="text-center text-gray-500 py-8">No tienes reservas aún.</p>
                        <div class="text-center">
                            <a href="{{ route('flights.index') }}" class="text-indigo-600 hover:text-indigo-900">Buscar vuelos</a> |
                            <a href="{{ route('hotels.index') }}" class="text-indigo-600 hover:text-indigo-900">Buscar hoteles</a> |
                            <a href="{{ route('cars.index') }}" class="text-indigo-600 hover:text-indigo-900">Rentar autos</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
