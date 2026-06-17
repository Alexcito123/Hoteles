<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Vuelo</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.flights.update', $flight) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Aerolínea</label>
                            <select name="airline_id" class="w-full border rounded-md px-3 py-2" required>
                                @foreach($airlines as $airline)
                                <option value="{{ $airline->id }}" {{ old('airline_id', $flight->airline_id) == $airline->id ? 'selected' : '' }}>{{ $airline->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Número de Vuelo</label>
                            <input type="text" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Origen</label>
                            <input type="text" name="origin" value="{{ old('origin', $flight->origin) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Destino</label>
                            <input type="text" name="destination" value="{{ old('destination', $flight->destination) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Fecha de Salida</label>
                            <input type="date" name="departure_date" value="{{ old('departure_date', $flight->departure_date->format('Y-m-d')) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Precio</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $flight->price) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Hora Salida</label>
                            <input type="time" name="departure_time" value="{{ old('departure_time', $flight->departure_time) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Hora Llegada</label>
                            <input type="time" name="arrival_time" value="{{ old('arrival_time', $flight->arrival_time) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Asientos Disponibles</label>
                            <input type="number" name="available_seats" value="{{ old('available_seats', $flight->available_seats) }}" class="w-full border rounded-md px-3 py-2" required>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <a href="{{ route('admin.flights.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
