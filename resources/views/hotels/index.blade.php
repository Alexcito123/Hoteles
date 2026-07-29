<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hoteles</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('hotels.index') }}">
                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Ciudad</label>
                            <input type="text" name="city" value="{{ request('city') }}" class="w-full border rounded-md px-3 py-2" placeholder="Ciudad">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Huéspedes</label>
                            <input type="number" name="guests" value="{{ request('guests') }}" class="w-full border rounded-md px-3 py-2" placeholder="Nº personas">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Buscar</button>
                        </div>
                        <div class="flex items-end">
                            <a href="{{ route('hotels.index') }}" class="w-full text-center border px-4 py-2 rounded-md text-sm">Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($hotels as $hotel)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="h-48 bg-gray-200 flex items-center justify-center text-gray-400 text-sm">
                        @if($hotel->main_image)
                        <img src="{{ str_starts_with($hotel->main_image, 'http') ? $hotel->main_image : asset('storage/' . $hotel->main_image) }}" alt="{{ $hotel->name }}" class="w-full h-full object-cover">
                        @else
                        Sin imagen
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-lg">{{ $hotel->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ $hotel->city }}, {{ $hotel->country }}</p>
                        <p class="text-yellow-500 text-sm">{{ str_repeat('★', $hotel->stars) }}</p>
                        <p class="text-indigo-600 font-bold mt-2">
                            @if($hotel->rooms_count > 0)
                            Desde ${{ number_format($hotel->rooms->min('price_per_night') ?? 0, 2) }}/noche
                            @else
                            Sin habitaciones disponibles
                            @endif
                        </p>
                        <a href="{{ route('hotels.show', $hotel) }}" class="mt-3 inline-block w-full text-center bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Ver Hotel</a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center text-gray-500 py-8">
                    No se encontraron hoteles.
                </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $hotels->links() }}
            </div>
        </div>
    </div>
</x-app-layout>