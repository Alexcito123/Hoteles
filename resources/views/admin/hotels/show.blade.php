<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle del Hotel</h2>
            <a href="{{ route('admin.hotels.index') }}" class="px-4 py-2 border rounded-md text-sm">Volver</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">{{ $hotel->name }}</h3>
                @if($hotel->main_image)
                <div class="mb-4">
                    <img src="{{ str_starts_with($hotel->main_image, 'http') ? $hotel->main_image : asset('storage/' . $hotel->main_image) }}" class="w-full h-48 object-cover rounded">
                </div>
                @endif
                <p><strong>Ciudad:</strong> {{ $hotel->city }}, {{ $hotel->country }}</p>
                <p><strong>Dirección:</strong> {{ $hotel->address }}</p>
                <p><strong>Estrellas:</strong> {{ str_repeat('★', $hotel->stars) }}</p>
                <p><strong>Activo:</strong> {{ $hotel->is_active ? 'Sí' : 'No' }}</p>
                @if($hotel->description)
                <p class="mt-2"><strong>Descripción:</strong></p>
                <p>{{ $hotel->description }}</p>
                @endif
                @if($hotel->amenities)
                <p class="mt-2"><strong>Amenidades:</strong></p>
                <ul class="list-disc list-inside">
                    @foreach($hotel->amenities as $amenity)
                    <li>{{ $amenity }}</li>
                    @endforeach
                </ul>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Habitaciones</h3>
                    <a href="{{ route('admin.hotel-rooms.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nueva Habitación</a>
                </div>
                @if($hotel->rooms->count())
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Tipo</th>
                            <th class="text-left py-2">Capacidad</th>
                            <th class="text-left py-2">Precio/Noche</th>
                            <th class="text-left py-2">Disponibles</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hotel->rooms as $room)
                        <tr class="border-b">
                            <td class="py-2">{{ ucfirst($room->type) }}</td>
                            <td class="py-2">{{ $room->capacity }} persona(s)</td>
                            <td class="py-2">${{ number_format($room->price_per_night, 2) }}</td>
                            <td class="py-2">{{ $room->available_rooms }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500">No hay habitaciones registradas.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>