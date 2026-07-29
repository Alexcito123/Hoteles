<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reserva #{{ $booking->booking_number }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-sm text-gray-500">Estado</p>
                        <span class="px-3 py-1 text-sm rounded {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : ($booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $booking->status === 'paid' ? 'Pagada' : ($booking->status === 'confirmed' ? 'Confirmada' : ($booking->status === 'cancelled' ? 'Cancelada' : ($booking->status === 'pending' ? 'Pendiente' : ucfirst($booking->status)))) }}
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total</p>
                        <p class="text-2xl font-bold text-indigo-600">${{ number_format($booking->total, 2) }}</p>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <h3 class="font-medium mb-3">Servicios Reservados</h3>
                    @foreach($booking->items as $item)
                    <div class="border rounded-lg p-3 mb-2">
                        <p class="font-medium">{{ $item->description }}</p>
                        <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }} | Precio unitario: ${{ number_format($item->price, 2) }}</p>
                    </div>
                    @endforeach
                </div>

                <div class="border-t pt-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Check-in / Inicio</p>
                            <p class="font-medium">{{ $booking->start_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Check-out / Fin</p>
                            <p class="font-medium">{{ $booking->end_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                @if($booking->payment)
                <div class="border-t pt-4 mt-4">
                    <h3 class="font-medium text-green-600 mb-2">Pago</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Transacción</p>
                            <p class="font-medium">{{ $booking->payment->transaction_id }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Tarjeta</p>
                            <p class="font-medium">**** {{ $booking->payment->card_last_four }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Monto</p>
                            <p class="font-medium">${{ number_format($booking->payment->amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Estado</p>
                            <p class="font-medium text-green-600">{{ $booking->payment->status === 'completed' ? 'Completado' : ucfirst($booking->payment->status) }}</p>
                        </div>
                    </div>
                    @if($booking->invoice)
                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('invoices.show', $booking) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                            Ver Factura
                        </a>
                        <a href="{{ route('invoices.download', $booking) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                            Descargar PDF
                        </a>
                    </div>
                    @endif
                </div>
                @endif

                @if($booking->cancellation)
                <div class="border-t pt-4 mt-4">
                    <h3 class="font-medium text-red-600 mb-2">Cancelación</h3>
                    <p class="text-sm text-gray-600">Motivo: {{ $booking->cancellation->reason }}</p>
                    <p class="text-sm text-gray-600">Fecha: {{ $booking->cancellation->created_at->format('d/m/Y H:i') }}</p>
                </div>
                @endif

                @if(in_array($booking->status, ['pending', 'confirmed']))
                <div class="border-t pt-4 mt-4">
                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" id="cancel-booking-{{ $booking->id }}">
                        @csrf @method('PUT')
                        <label class="block text-sm font-medium mb-1">Motivo de cancelación</label>
                        <textarea name="reason" rows="2" class="w-full border rounded-md px-3 py-2 mb-2" required></textarea>
                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-cancel-booking-{{ $booking->id }}')" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700">Cancelar Reserva</button>
                    </form>
                    <x-confirm-modal name="confirm-cancel-booking-{{ $booking->id }}" title="Cancelar reserva" message="¿Estás seguro de cancelar esta reserva?" confirmText="Sí, cancelar" cancelText="No, mantener" confirmClass="bg-red-600 hover:bg-red-700 focus:ring-red-500" formId="cancel-booking-{{ $booking->id }}" />
                </div>
                @endif

                <a href="{{ route('bookings.index') }}" class="block text-center mt-4 text-gray-600 hover:text-gray-900">← Volver a mis reservas</a>
            </div>
        </div>
    </div>
</x-app-layout>
