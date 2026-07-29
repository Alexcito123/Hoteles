<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vuelos</h2>
            <a href="{{ route('admin.flights.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nuevo Vuelo</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Número</th>
                                <th class="text-left py-2">Aerolínea</th>
                                <th class="text-left py-2">Origen</th>
                                <th class="text-left py-2">Destino</th>
                                <th class="text-left py-2">Fecha</th>
                                <th class="text-left py-2">Precio</th>
                                <th class="text-left py-2">Asientos</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($flights as $flight)
                            <tr class="border-b">
                                <td class="py-2">{{ $flight->flight_number }}</td>
                                <td class="py-2">{{ $flight->airline->name }}</td>
                                <td class="py-2">{{ $flight->origin }}</td>
                                <td class="py-2">{{ $flight->destination }}</td>
                                <td class="py-2">{{ $flight->departure_date->format('d/m/Y') }}</td>
                                <td class="py-2">${{ number_format($flight->price, 2) }}</td>
                                <td class="py-2">{{ $flight->available_seats }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.flights.edit', $flight) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.flights.destroy', $flight) }}" method="POST" class="inline ml-2" id="delete-flight-{{ $flight->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-flight-{{ $flight->id }}')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-flight-{{ $flight->id }}" message="¿Eliminar?" formId="delete-flight-{{ $flight->id }}" />
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
