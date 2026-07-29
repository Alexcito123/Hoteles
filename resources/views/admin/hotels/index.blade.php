<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hoteles</h2>
            <a href="{{ route('admin.hotels.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nuevo Hotel</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Imagen</th>
                                <th class="text-left py-2">Nombre</th>
                                <th class="text-left py-2">Ciudad</th>
                                <th class="text-left py-2">Estrellas</th>
                                <th class="text-left py-2">Habitaciones</th>
                                <th class="text-left py-2">Activo</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hotels as $hotel)
                            <tr class="border-b">
                                <td class="py-2">
                                    @if($hotel->main_image)
                                        <img src="{{ str_starts_with($hotel->main_image, 'http') ? $hotel->main_image : asset('storage/' . $hotel->main_image) }}" class="h-10 w-10 object-cover rounded">
                                    @endif
                                </td>
                                <td class="py-2">{{ $hotel->name }}</td>
                                <td class="py-2">{{ $hotel->city }}</td>
                                <td class="py-2">{{ str_repeat('★', $hotel->stars) }}</td>
                                <td class="py-2">{{ $hotel->rooms_count }}</td>
                                <td class="py-2">{{ $hotel->is_active ? 'Sí' : 'No' }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.hotels.show', $hotel) }}" class="text-gray-600 hover:text-gray-900 mr-2">Ver</a>
                                    <a href="{{ route('admin.hotels.edit', $hotel) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" class="inline ml-2" id="delete-hotel-{{ $hotel->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-hotel-{{ $hotel->id }}')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-hotel-{{ $hotel->id }}" message="¿Eliminar?" formId="delete-hotel-{{ $hotel->id }}" />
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