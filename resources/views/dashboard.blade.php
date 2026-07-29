<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(auth()->user()->isAdmin())
                        <div class="mb-4">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                                Ir al Panel Administrativo
                            </a>
                        </div>
                    @endif

                    <h3 class="text-lg font-medium mb-4">Mis Próximas Reservas</h3>
                    @php $bookings = auth()->user()->bookings()->whereIn('status', ['pending', 'confirmed'])->latest()->take(5)->get(); @endphp
                    @if($bookings->count() > 0)
                        <div class="space-y-3">
                        @foreach($bookings as $booking)
                            <div class="border rounded-lg p-4">
                                <span class="font-medium">#{{ $booking->booking_number }}</span>
                                <span class="ml-2 px-2 py-1 text-xs rounded {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $booking->status === 'paid' ? 'Pagada' : ($booking->status === 'confirmed' ? 'Confirmada' : ($booking->status === 'cancelled' ? 'Cancelada' : ($booking->status === 'pending' ? 'Pendiente' : ucfirst($booking->status)))) }}
                                </span>
                                <p class="text-sm text-gray-600 mt-1">{{ $booking->start_date->format('d/m/Y') }} - {{ $booking->end_date->format('d/m/Y') }}</p>
                                <p class="text-sm font-medium">${{ number_format($booking->total, 2) }}</p>
                            </div>
                        @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No tienes reservas activas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>