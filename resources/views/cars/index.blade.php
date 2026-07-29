<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buscar Autos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('cars.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Ubicación</label>
                        <input type="text" name="location" value="{{ request('location') }}" class="w-full border rounded-md px-3 py-2" placeholder="Ciudad">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Categoría</label>
                        <select name="category_id" class="w-full border rounded-md px-3 py-2">
                            <option value="">Todas</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Recogida</label>
                        <input type="date" name="pickup_date" value="{{ request('pickup_date') }}" class="w-full border rounded-md px-3 py-2">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md">Buscar</button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($cars->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($cars as $car)
                            <div class="border rounded-lg overflow-hidden hover:shadow-md transition">
                                <div class="h-48 bg-gray-200 flex items-center justify-center">
                                    @if($car->image)
                                    <img src="{{ str_starts_with($car->image, 'http') ? $car->image : asset('storage/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover">
                                    @else
                                    <span class="text-gray-400">Sin imagen</span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold">{{ $car->brand }} {{ $car->model }}</h3>
                                    <p class="text-sm text-gray-500">{{ $car->year }} · {{ $car->category->name ?? '' }}</p>
                                    <div class="flex items-center gap-3 text-sm text-gray-600 mt-2">
                                        <span>{{ $car->transmission == 'automatic' ? 'Automática' : 'Manual' }}</span>
                                        <span>{{ $car->seats }} asientos</span>
                                        <span>{{ $car->location }}</span>
                                    </div>
                                    <div class="flex justify-between items-center mt-4">
                                        <p class="text-xl font-bold text-indigo-600">${{ number_format($car->price_per_day, 2) }} <span class="text-sm text-gray-500 font-normal">/día</span></p>
                                        <a href="{{ route('cars.show', $car) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Reservar</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-6">{{ $cars->links() }}</div>
                    @else
                        <p class="text-center text-gray-500 py-8">No se encontraron autos. Intenta con otros filtros.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>