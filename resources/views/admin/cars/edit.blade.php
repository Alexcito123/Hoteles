<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Auto</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Categoría</label>
                            <select name="car_category_id" class="w-full border rounded-md px-3 py-2" required>
                                <option value="">Seleccionar</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('car_category_id', $car->car_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('car_category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Marca</label>
                            <input type="text" name="brand" value="{{ old('brand', $car->brand) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('brand') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Modelo</label>
                            <input type="text" name="model" value="{{ old('model', $car->model) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('model') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Año</label>
                            <input type="number" name="year" value="{{ old('year', $car->year) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Precio por Día</label>
                            <input type="number" step="0.01" name="price_per_day" value="{{ old('price_per_day', $car->price_per_day) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('price_per_day') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Transmisión</label>
                            <select name="transmission" class="w-full border rounded-md px-3 py-2" required>
                                <option value="">Seleccionar</option>
                                <option value="manual" {{ old('transmission', $car->transmission) == 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automatic" {{ old('transmission', $car->transmission) == 'automatic' ? 'selected' : '' }}>Automática</option>
                            </select>
                            @error('transmission') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Asientos</label>
                            <input type="number" name="seats" value="{{ old('seats', $car->seats) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('seats') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Unidades Disponibles</label>
                            <input type="number" name="available_units" value="{{ old('available_units', $car->available_units) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('available_units') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Ubicación</label>
                            <input type="text" name="location" value="{{ old('location', $car->location) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Imagen</label>
                            <input type="file" name="image" accept="image/*" class="w-full border rounded-md px-3 py-2">
                            @if($car->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $car->image) }}" class="h-16">
                                    <label class="text-xs text-gray-500"><input type="checkbox" name="remove_image" value="1"> Eliminar imagen</label>
                                </div>
                            @endif
                            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $car->is_active) ? 'checked' : '' }} class="mr-2">
                                <span class="text-sm font-medium">Activo</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <a href="{{ route('admin.cars.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>