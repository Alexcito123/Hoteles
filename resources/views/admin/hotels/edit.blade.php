<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Hotel</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $hotel->name) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Estrellas</label>
                            <select name="stars" class="w-full border rounded-md px-3 py-2" required>
                                <option value="">Seleccionar</option>
                                @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('stars', $hotel->stars) == $i ? 'selected' : '' }}>{{ $i }} estrella{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                            @error('stars') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Dirección</label>
                            <input type="text" name="address" value="{{ old('address', $hotel->address) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Ciudad</label>
                            <input type="text" name="city" value="{{ old('city', $hotel->city) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">País</label>
                            <input type="text" name="country" value="{{ old('country', $hotel->country) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('country') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Imagen Principal</label>
                            <input type="file" name="main_image" accept="image/*" class="w-full border rounded-md px-3 py-2">
                            @if($hotel->main_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $hotel->main_image) }}" class="h-16">
                                    <label class="text-xs text-gray-500"><input type="checkbox" name="remove_main_image" value="1"> Eliminar imagen</label>
                                </div>
                            @endif
                            @error('main_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium mb-1">Descripción</label>
                            <textarea name="description" rows="4" class="w-full border rounded-md px-3 py-2">{{ old('description', $hotel->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium mb-1">Amenidades (separadas por coma)</label>
                            <input type="text" name="amenities" value="{{ old('amenities', is_array($hotel->amenities) ? implode(', ', $hotel->amenities) : $hotel->amenities) }}" class="w-full border rounded-md px-3 py-2" placeholder="WiFi, Piscina, Estacionamiento, ...">
                            @error('amenities') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $hotel->is_active) ? 'checked' : '' }} class="mr-2">
                                <span class="text-sm font-medium">Activo</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <a href="{{ route('admin.hotels.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>