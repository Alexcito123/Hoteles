<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle del Auto</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="md:flex">
                    <div class="md:w-1/2 p-6 flex items-center justify-center">
                        @if($car->image)
                        <div class="w-full max-w-sm mx-auto overflow-hidden rounded-xl shadow-lg ring-1 ring-black/5">
                            <img src="{{ str_starts_with($car->image, 'http') ? $car->image : asset('storage/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full aspect-[4/3] object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                        @else
                        <div class="w-full max-w-sm mx-auto rounded-xl bg-gradient-to-br from-gray-50 to-gray-200 flex flex-col items-center justify-center aspect-[4/3] shadow-inner">
                            <svg class="w-16 h-16 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8m-8 4h8m-8 4h8M3 5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"/></svg>
                            <span class="text-sm text-gray-400">Sin imagen</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-6 md:w-1/2">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-2xl font-bold">{{ $car->brand }} {{ $car->model }}</h3>
                                <p class="text-gray-500 mb-4">{{ $car->year }} · {{ $car->category->name ?? '' }}</p>
                            </div>
                            @auth
                                @unless(Auth::user()->isAdmin())
                                <form action="{{ route('wishlist.toggle') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="wishlistable_type" value="App\Models\Car">
                                    <input type="hidden" name="wishlistable_id" value="{{ $car->id }}">
                                    <button type="submit" class="text-2xl hover:scale-110 transition-transform" title="{{ $wishlisted ? 'Quitar de favoritos' : 'Añadir a favoritos' }}">
                                        {{ $wishlisted ? '❤️' : '🤍' }}
                                    </button>
                                </form>
                                @endunless
                            @endauth
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="border rounded-lg p-3">
                                <p class="text-sm text-gray-500">Transmisión</p>
                                <p class="font-medium">{{ $car->transmission == 'automatic' ? 'Automática' : 'Manual' }}</p>
                            </div>
                            <div class="border rounded-lg p-3">
                                <p class="text-sm text-gray-500">Asientos</p>
                                <p class="font-medium">{{ $car->seats }}</p>
                            </div>
                            <div class="border rounded-lg p-3">
                                <p class="text-sm text-gray-500">Ubicación</p>
                                <p class="font-medium">{{ $car->location }}</p>
                            </div>
                            <div class="border rounded-lg p-3">
                                <p class="text-sm text-gray-500">Precio</p>
                                <p class="font-medium text-indigo-600 text-lg">${{ number_format($car->price_per_day, 2) }}/día</p>
                            </div>
                        </div>

                        @if($car->category?->description)
                        <div class="mb-6">
                            <p class="font-medium mb-1">Descripción</p>
                            <p class="text-gray-600 text-sm">{{ $car->category->description }}</p>
                        </div>
                        @endif

                        @auth
                        @if(Auth::user()->isAdmin())
                        <p class="text-center text-gray-500 py-3">Los administradores no pueden realizar reservas.</p>
                        @else
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="bookable_type" value="car">
                            <input type="hidden" name="bookable_id" value="{{ $car->id }}">
                            <input type="hidden" name="description" value="{{ $car->brand }} {{ $car->model }} - {{ $car->year }}">
                            <input type="hidden" name="price" value="{{ $car->price_per_day }}">
                            <input type="hidden" name="quantity" value="1">
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Fecha de Recogida</label>
                                    <input type="date" name="start_date" class="w-full border rounded-md px-3 py-2" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Fecha de Devolución</label>
                                    <input type="date" name="end_date" class="w-full border rounded-md px-3 py-2" required>
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-indigo-700" {{ $car->available_units < 1 ? 'disabled' : '' }}>
                                {{ $car->available_units < 1 ? 'Sin unidades disponibles' : 'Reservar Ahora' }}
                            </button>
                        </form>
                        @endif
                        @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-indigo-700">
                            Inicia sesión para reservar
                        </a>
                        @endauth

                        <a href="{{ route('cars.index') }}" class="block text-center mt-4 text-gray-600 hover:text-gray-900">← Volver a resultados</a>
                    </div>
                </div>

                @include('partials.reviews', ['service' => $car, 'userReview' => $userReview])
            </div>
        </div>
    </div>
</x-app-layout>