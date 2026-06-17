<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buscar Vuelos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Search Form --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('flights.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Origen</label>
                        <input type="text" name="origin" value="{{ request('origin') }}" class="w-full border rounded-md px-3 py-2" placeholder="Ciudad de origen">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Destino</label>
                        <input type="text" name="destination" value="{{ request('destination') }}" class="w-full border rounded-md px-3 py-2" placeholder="Ciudad de destino">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Fecha</label>
                        <input type="date" name="date" value="{{ request('date') }}" class="w-full border rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Aerolínea</label>
                        <select name="airline_id" class="w-full border rounded-md px-3 py-2">
                            <option value="">Todas</option>
                            @foreach(\App\Models\Airline::where('is_active', true)->get() as $airline)
                            <option value="{{ $airline->id }}" {{ request('airline_id') == $airline->id ? 'selected' : '' }}>{{ $airline->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md">Buscar</button>
                    </div>
                </form>
            </div>

            {{-- Results --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($flights->count() > 0)
                        <div class="space-y-4">
                            @foreach($flights as $flight)
                            <a href="{{ route('flights.show', $flight) }}" class="block border rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-lg font-semibold">{{ $flight->origin }} → {{ $flight->destination }}</p>
                                        <p class="text-sm text-gray-600">{{ $flight->airline->name }} - {{ $flight->flight_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $flight->departure_date->format('d/m/Y') }} | {{ substr($flight->departure_time, 0, 5) }} - {{ substr($flight->arrival_time, 0, 5) }}</p>
                                        <p class="text-sm">{{ $flight->available_seats }} asientos disponibles</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xl font-bold text-indigo-600">${{ number_format($flight->price, 2) }}</p>
                                        <p class="text-sm text-gray-500">por persona</p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                        <div class="mt-4">{{ $flights->links() }}</div>
                    @else
                        <p class="text-center text-gray-500 py-8">No se encontraron vuelos. Intenta con otros filtros.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
