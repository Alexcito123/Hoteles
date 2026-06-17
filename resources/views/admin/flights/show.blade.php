<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle del Vuelo</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p><strong>Vuelo:</strong> {{ $flight->flight_number }}</p>
                <p><strong>Aerolínea:</strong> {{ $flight->airline->name }}</p>
                <p><strong>Origen:</strong> {{ $flight->origin }}</p>
                <p><strong>Destino:</strong> {{ $flight->destination }}</p>
                <p><strong>Fecha de Salida:</strong> {{ $flight->departure_date->format('d/m/Y') }}</p>
                <p><strong>Hora Salida:</strong> {{ substr($flight->departure_time, 0, 5) }}</p>
                <p><strong>Hora Llegada:</strong> {{ substr($flight->arrival_time, 0, 5) }}</p>
                <p><strong>Precio:</strong> ${{ number_format($flight->price, 2) }}</p>
                <p><strong>Asientos Disponibles:</strong> {{ $flight->available_seats }}</p>
                <a href="{{ route('admin.flights.index') }}" class="mt-4 inline-block px-4 py-2 bg-gray-500 text-white rounded-md text-sm">Volver</a>
            </div>
        </div>
    </div>
</x-app-layout>
