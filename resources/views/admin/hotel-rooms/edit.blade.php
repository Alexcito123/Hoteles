<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Habitación</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.hotel-rooms.update', $hotelRoom) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium mb-1">Hotel</label>
                            <select name="hotel_id" class="w-full border rounded-md px-3 py-2" required>
                                <option value="">Seleccionar Hotel</option>
                                @foreach($hotels as $hotel)
                                <option value="{{ $hotel->id }}" {{ old('hotel_id', $hotelRoom->hotel_id) == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }} - {{ $hotel->city }}</option>
                                @endforeach
                            </select>
                            @error('hotel_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Tipo</label>
                            <input type="text" name="type" value="{{ old('type', $hotelRoom->type) }}" class="w-full border rounded-md px-3 py-2" placeholder="Individual / Doble / Suite" required>
                            @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Precio por Noche</label>
                            <input type="number" step="0.01" name="price_per_night" value="{{ old('price_per_night', $hotelRoom->price_per_night) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('price_per_night') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Capacidad</label>
                            <input type="number" name="capacity" value="{{ old('capacity', $hotelRoom->capacity) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Habitaciones Disponibles</label>
                            <input type="number" name="available_rooms" value="{{ old('available_rooms', $hotelRoom->available_rooms) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('available_rooms') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium mb-1">Descripción</label>
                            <textarea name="description" rows="3" class="w-full border rounded-md px-3 py-2">{{ old('description', $hotelRoom->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <a href="{{ route('admin.hotel-rooms.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>