<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $hotel->name }}</h2>
            <a href="{{ route('hotels.index') }}" class="px-4 py-2 border rounded-md text-sm">Volver</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if($hotel->main_image)
                <img src="{{ str_starts_with($hotel->main_image, 'http') ? $hotel->main_image : asset('storage/' . $hotel->main_image) }}" alt="{{ $hotel->name }}" class="w-full h-64 object-cover">
                @else
                <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-400">Sin imagen</div>
                @endif
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-2xl font-bold">{{ $hotel->name }}</h3>
                            <p class="text-yellow-500">{{ str_repeat('★', $hotel->stars) }}</p>
                        </div>
                        @auth
                            @unless(Auth::user()->isAdmin())
                            <form action="{{ route('wishlist.toggle') }}" method="POST">
                                @csrf
                                <input type="hidden" name="wishlistable_type" value="App\Models\Hotel">
                                <input type="hidden" name="wishlistable_id" value="{{ $hotel->id }}">
                                <button type="submit" class="text-2xl hover:scale-110 transition-transform" title="{{ $wishlisted ? 'Quitar de favoritos' : 'Añadir a favoritos' }}">
                                    {{ $wishlisted ? '❤️' : '🤍' }}
                                </button>
                            </form>
                            @endunless
                        @endauth
                    </div>
                    <p class="text-gray-500">{{ $hotel->city }}, {{ $hotel->country }}</p>

                    @if($hotel->description)
                    <div class="mt-4">
                        <h4 class="font-semibold text-lg mb-2">Descripción</h4>
                        <p>{{ $hotel->description }}</p>
                    </div>
                    @endif

                    @if($hotel->amenities)
                    <div class="mt-4">
                        <h4 class="font-semibold text-lg mb-2">Amenidades</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($hotel->amenities as $amenity)
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">{{ $amenity }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mt-6">
                        <h4 class="font-semibold text-lg mb-4">Habitaciones</h4>
                        @if($hotel->rooms->count())
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-2">Tipo</th>
                                        <th class="text-left py-2">Capacidad</th>
                                        <th class="text-left py-2">Precio/Noche</th>
                                        <th class="text-left py-2">Disponibles</th>
                                        <th class="text-right py-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($hotel->rooms as $room)
                                    <tr class="border-b">
                                        <td class="py-2">{{ ucfirst($room->type) }}</td>
                                        <td class="py-2">{{ $room->capacity }} persona(s)</td>
                                        <td class="py-2 font-semibold text-indigo-600">${{ number_format($room->price_per_night, 2) }}</td>
                                        <td class="py-2">{{ $room->available_rooms }}</td>
                                        <td class="py-2 text-right">
                                            @auth
                                            @if(Auth::user()->isAdmin())
                                            <span class="text-gray-400 text-xs">Admin</span>
                                            @elseif($room->available_rooms > 0)
                                             <form action="{{ route('checkout') }}" method="POST" class="flex items-center gap-2">
                                                  @csrf
                                                  <input type="hidden" name="bookable_type" value="hotel_room">
                                                  <input type="hidden" name="bookable_id" value="{{ $room->id }}">
                                                  <input type="hidden" name="description" value="{{ $hotel->name }} - {{ ucfirst($room->type) }}">
                                                  <input type="hidden" name="price" value="{{ $room->price_per_night }}">
                                                  <input type="hidden" name="quantity" value="1">
                                                  <input type="date" name="start_date" class="border rounded px-2 py-1 text-xs w-28" required>
                                                  <input type="date" name="end_date" class="border rounded px-2 py-1 text-xs w-28" required>
                                                  <button type="submit" class="bg-indigo-600 text-white px-3 py-1.5 rounded-md text-xs">Reservar</button>
                                             </form>
                                            @else
                                            <span class="text-red-500 text-xs">No disponible</span>
                                            @endif
                                            @else
                                            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline text-xs">Inicia sesión</a>
                                            @endauth
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="text-gray-500">No hay habitaciones disponibles en este hotel.</p>
                        @endif
                    </div>
                </div>

                @include('partials.reviews', ['service' => $hotel, 'userReview' => $userReview])
            </div>
        </div>
    </div>
</x-app-layout>