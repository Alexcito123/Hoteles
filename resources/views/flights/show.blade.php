<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle del Vuelo</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-2xl font-bold">{{ $flight->origin }} → {{ $flight->destination }}</h3>
                        <p class="text-gray-600">{{ $flight->airline->name }} - {{ $flight->flight_number }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @auth
                            @unless(Auth::user()->isAdmin())
                            <form action="{{ route('wishlist.toggle') }}" method="POST">
                                @csrf
                                <input type="hidden" name="wishlistable_type" value="App\Models\Flight">
                                <input type="hidden" name="wishlistable_id" value="{{ $flight->id }}">
                                <button type="submit" class="text-2xl hover:scale-110 transition-transform" title="{{ $wishlisted ? 'Quitar de favoritos' : 'Añadir a favoritos' }}">
                                    {{ $wishlisted ? '❤️' : '🤍' }}
                                </button>
                            </form>
                            @endunless
                        @endauth
                        <p class="text-3xl font-bold text-indigo-600">${{ number_format($flight->price, 2) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="border rounded-lg p-4">
                        <p class="text-sm text-gray-500">Fecha de Salida</p>
                        <p class="font-medium">{{ $flight->departure_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="border rounded-lg p-4">
                        <p class="text-sm text-gray-500">Asientos Disponibles</p>
                        <p class="font-medium">{{ $flight->available_seats }}</p>
                    </div>
                    <div class="border rounded-lg p-4">
                        <p class="text-sm text-gray-500">Hora Salida</p>
                        <p class="font-medium">{{ substr($flight->departure_time, 0, 5) }}</p>
                    </div>
                    <div class="border rounded-lg p-4">
                        <p class="text-sm text-gray-500">Hora Llegada</p>
                        <p class="font-medium">{{ substr($flight->arrival_time, 0, 5) }}</p>
                    </div>
                </div>

                @auth
                    @if(Auth::user()->isAdmin())
                    <p class="text-center text-gray-500 py-3">Los administradores no pueden realizar reservas.</p>
                    @else
                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="bookable_type" value="flight">
                        <input type="hidden" name="bookable_id" value="{{ $flight->id }}">
                        <input type="hidden" name="start_date" value="{{ $flight->departure_date->format('Y-m-d') }}">
                        <input type="hidden" name="end_date" value="{{ $flight->departure_date->format('Y-m-d') }}">
                        <input type="hidden" name="description" value="{{ $flight->origin }} → {{ $flight->destination }} - {{ $flight->flight_number }}">
                        <input type="hidden" name="price" value="{{ $flight->price }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-indigo-700" {{ $flight->available_seats < 1 ? 'disabled' : '' }}>
                            {{ $flight->available_seats < 1 ? 'Sin asientos disponibles' : 'Reservar Ahora' }}
                        </button>
                    </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-indigo-700">
                        Inicia sesión para reservar
                    </a>
                @endauth

                <a href="{{ route('flights.index') }}" class="block text-center mt-4 text-gray-600 hover:text-gray-900">← Volver a resultados</a>
            </div>

            @include('partials.reviews', ['service' => $flight, 'userReview' => $userReview])
        </div>
    </div>
</x-app-layout>
