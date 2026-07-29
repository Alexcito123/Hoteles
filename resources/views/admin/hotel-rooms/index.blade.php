<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Habitaciones</h2>
            <a href="{{ route('admin.hotel-rooms.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nueva Habitación</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Hotel</th>
                                <th class="text-left py-2">Tipo</th>
                                <th class="text-left py-2">Precio/Noche</th>
                                <th class="text-left py-2">Capacidad</th>
                                <th class="text-left py-2">Disponibles</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rooms as $room)
                            <tr class="border-b">
                                <td class="py-2">{{ $room->hotel->name }}</td>
                                <td class="py-2">{{ ucfirst($room->type) }}</td>
                                <td class="py-2">${{ number_format($room->price_per_night, 2) }}</td>
                                <td class="py-2">{{ $room->capacity }} persona(s)</td>
                                <td class="py-2">{{ $room->available_rooms }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.hotel-rooms.edit', $room) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.hotel-rooms.destroy', $room) }}" method="POST" class="inline ml-2" id="delete-room-{{ $room->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-room-{{ $room->id }}')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-room-{{ $room->id }}" message="¿Eliminar?" formId="delete-room-{{ $room->id }}" />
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