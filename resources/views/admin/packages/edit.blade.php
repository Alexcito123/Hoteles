<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Paquete</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $package->name) }}" required class="w-full border rounded-md px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Descripción</label>
                        <textarea name="description" rows="3" class="w-full border rounded-md px-3 py-2">{{ old('description', $package->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Precio regular (suma individual)</label>
                            <input type="number" name="regular_price" id="regular_price" step="0.01" value="{{ old('regular_price', $package->regular_price) }}" required class="w-full border rounded-md px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Precio del paquete</label>
                            <input type="number" name="total_price" id="total_price" step="0.01" value="{{ old('total_price', $package->total_price) }}" required class="w-full border rounded-md px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">% Descuento</label>
                            <input type="number" name="discount_percentage" id="discount_percentage" step="0.01" readonly value="{{ old('discount_percentage', $package->discount_percentage) }}" class="w-full border rounded-md px-3 py-2 bg-gray-100">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Imagen</label>
                        <input type="file" name="image" accept="image/*" class="w-full border rounded-md px-3 py-2">
                        @if($package->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $package->image) }}" class="h-16">
                                <label class="text-xs text-gray-500"><input type="checkbox" name="remove_image" value="1"> Eliminar imagen</label>
                            </div>
                        @endif
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Highlights (separados por coma)</label>
                        <textarea name="highlights" rows="2" class="w-full border rounded-md px-3 py-2">{{ old('highlights', is_array($package->highlights) ? implode(',', $package->highlights) : $package->highlights) }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
                            <span class="text-sm font-medium">Activo</span>
                        </label>
                    </div>

                    <div class="border rounded-lg p-4 mb-6">
                        <h4 class="font-medium mb-3">Servicios del Paquete</h4>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Vuelo (opcional)</label>
                            <select name="flight_id" class="w-full border rounded-md px-3 py-2">
                                <option value="">Sin vuelo</option>
                                @foreach($flights as $flight)
                                <option value="{{ $flight->id }}" {{ ($selectedFlight?->bookable_id ?? old('flight_id')) == $flight->id ? 'selected' : '' }}>
                                    {{ $flight->origin }} → {{ $flight->destination }} - {{ $flight->airline->name }} (${{ number_format($flight->price, 2) }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Habitación de Hotel (opcional)</label>
                            <select name="hotel_room_id" class="w-full border rounded-md px-3 py-2">
                                <option value="">Sin hotel</option>
                                @foreach($hotelRooms as $room)
                                <option value="{{ $room->id }}" {{ ($selectedHotelRoom?->bookable_id ?? old('hotel_room_id')) == $room->id ? 'selected' : '' }}>
                                    {{ $room->hotel->name }} - {{ $room->type }} (${{ number_format($room->price_per_night, 2) }}/noche)
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Auto (opcional)</label>
                            <select name="car_id" class="w-full border rounded-md px-3 py-2">
                                <option value="">Sin auto</option>
                                @foreach($cars as $car)
                                <option value="{{ $car->id }}" {{ ($selectedCar?->bookable_id ?? old('car_id')) == $car->id ? 'selected' : '' }}>
                                    {{ $car->brand }} {{ $car->model }} {{ $car->year }} (${{ number_format($car->price_per_day, 2) }}/día)
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.packages.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">Actualizar Paquete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function calcDiscount() {
            const regular = parseFloat(document.getElementById('regular_price').value) || 0;
            const total = parseFloat(document.getElementById('total_price').value) || 0;
            const discount = document.getElementById('discount_percentage');
            if (regular > 0) {
                discount.value = (((regular - total) / regular) * 100).toFixed(2);
            } else {
                discount.value = '';
            }
        }
        document.getElementById('regular_price').addEventListener('input', calcDiscount);
        document.getElementById('total_price').addEventListener('input', calcDiscount);
    </script>
    @endpush
</x-app-layout>
