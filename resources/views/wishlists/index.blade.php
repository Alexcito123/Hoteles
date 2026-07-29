<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis Favoritos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            @if($wishlists->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($wishlists as $wish)
                        @php $item = $wish->wishlistable @endphp
                        @if($item)
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden border hover:shadow-md transition-shadow">
                                @php
                                    $route = match ($wish->wishlistable_type) {
                                        'App\Models\Flight' => route('flights.show', $item),
                                        'App\Models\Hotel' => route('hotels.show', $item),
                                        'App\Models\Car' => route('cars.show', $item),
                                        'App\Models\Package' => route('packages.show', $item),
                                        default => '#'
                                    };
                                    $title = match ($wish->wishlistable_type) {
                                        'App\Models\Flight' => $item->origin . ' → ' . $item->destination,
                                        'App\Models\Hotel' => $item->name,
                                        'App\Models\Car' => $item->brand . ' ' . $item->model,
                                        'App\Models\Package' => $item->name,
                                        default => 'Elemento'
                                    };
                                    $image = match ($wish->wishlistable_type) {
                                        'App\Models\Hotel' => $item->main_image ?? null,
                                        'App\Models\Car' => $item->image ?? null,
                                        'App\Models\Package' => $item->image ?? null,
                                        default => null
                                    };
                                    $typeLabel = match ($wish->wishlistable_type) {
                                        'App\Models\Flight' => 'Vuelo',
                                        'App\Models\Hotel' => 'Hotel',
                                        'App\Models\Car' => 'Auto',
                                        'App\Models\Package' => 'Paquete',
                                        default => 'Elemento'
                                    };
                                @endphp

                                @if($image)
                                    <img src="{{ str_starts_with($image, 'http') ? $image : asset('storage/' . $image) }}" alt="{{ $title }}" class="w-full h-40 object-cover">
                                @else
                                    <div class="w-full h-40 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-gray-400">
                                        Sin imagen
                                    </div>
                                @endif

                                <div class="p-4">
                                    <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">{{ $typeLabel }}</span>
                                    <h3 class="font-semibold text-lg mt-2">{{ $title }}</h3>

                                    @if($wish->wishlistable_type === 'App\Models\Car')
                                        <p class="text-indigo-600 font-medium mt-1">${{ number_format($item->price_per_day, 2) }}/día</p>
                                    @elseif($wish->wishlistable_type === 'App\Models\Package')
                                        <p class="text-indigo-600 font-medium mt-1">${{ number_format($item->total_price, 2) }}</p>
                                    @elseif($wish->wishlistable_type === 'App\Models\Flight')
                                        <p class="text-indigo-600 font-medium mt-1">${{ number_format($item->price, 2) }}</p>
                                    @endif

                                    <div class="flex justify-between items-center mt-3 pt-3 border-t">
                                        <a href="{{ $route }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">Ver detalle</a>
                                        <form action="{{ route('wishlist.toggle') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="wishlistable_type" value="{{ $wish->wishlistable_type }}">
                                            <input type="hidden" name="wishlistable_id" value="{{ $wish->wishlistable_id }}">
                                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Eliminar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <p class="text-4xl mb-4">🤍</p>
                    <p class="text-xl text-gray-500">No tienes favoritos guardados.</p>
                    <p class="text-gray-400 mt-2">Explora vuelos, hoteles, autos y paquetes para añadirlos a tu lista.</p>
                    <div class="flex justify-center gap-4 mt-6">
                        <a href="{{ route('flights.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">Ver Vuelos</a>
                        <a href="{{ route('hotels.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">Ver Hoteles</a>
                        <a href="{{ route('cars.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">Ver Autos</a>
                        <a href="{{ route('packages.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">Ver Paquetes</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
