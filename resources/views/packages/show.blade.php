<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $package->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                @if($package->image)
                <img src="{{ str_starts_with($package->image, 'http') ? $package->image : asset('storage/' . $package->image) }}" class="w-full h-72 object-cover">
                @else
                <div class="w-full h-72 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-6xl font-bold">P</div>
                @endif

                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h1 class="text-3xl font-bold">{{ $package->name }}</h1>
                        @auth
                            @unless(Auth::user()->isAdmin())
                            <form action="{{ route('wishlist.toggle') }}" method="POST">
                                @csrf
                                <input type="hidden" name="wishlistable_type" value="App\Models\Package">
                                <input type="hidden" name="wishlistable_id" value="{{ $package->id }}">
                                <button type="submit" class="text-2xl hover:scale-110 transition-transform" title="{{ $wishlisted ? 'Quitar de favoritos' : 'Añadir a favoritos' }}">
                                    {{ $wishlisted ? '❤️' : '🤍' }}
                                </button>
                            </form>
                            @endunless
                        @endauth
                    </div>

                    <div class="flex items-center gap-3 mb-6">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-medium text-sm">
                            Ahorras ${{ number_format($package->savings, 2) }}
                        </span>
                        @if($package->discount_percentage)
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full font-medium text-sm">
                            -{{ $package->discount_percentage }}%
                        </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                        <div class="text-center">
                            <p class="text-sm text-gray-500">Precio individual</p>
                            <p class="text-lg line-through text-gray-400">${{ number_format($individualTotal, 2) }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500">Precio paquete</p>
                            <p class="text-3xl font-bold text-indigo-600">${{ number_format($package->total_price, 2) }}</p>
                        </div>
                    </div>

                    @if($package->description)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Descripción</h3>
                        <p class="text-gray-600">{{ $package->description }}</p>
                    </div>
                    @endif

                    @if($package->highlights)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Incluye</h3>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            @foreach($package->highlights as $highlight)
                            <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-3">Servicios incluidos</h3>
                        <div class="space-y-3">
                            @foreach($package->items as $item)
                            <div class="border rounded-lg p-4 flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg">
                                    @if($item->bookable_type === 'App\Models\Flight') V
                                    @elseif($item->bookable_type === 'App\Models\HotelRoom') H
                                    @elseif($item->bookable_type === 'App\Models\Car') A
                                    @else ? @endif
                                </div>
                                <div class="flex-1">
                                    @if($item->bookable_type === 'App\Models\Flight')
                                        <p class="font-medium">Vuelo: {{ $item->bookable->origin }} → {{ $item->bookable->destination }}</p>
                                        <p class="text-sm text-gray-500">{{ $item->bookable->airline->name }} - ${{ number_format($item->bookable->price, 2) }}</p>
                                    @elseif($item->bookable_type === 'App\Models\HotelRoom')
                                        <p class="font-medium">Hotel: {{ $item->bookable->hotel->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $item->bookable->type }} - ${{ number_format($item->bookable->price_per_night, 2) }}/noche</p>
                                    @elseif($item->bookable_type === 'App\Models\Car')
                                        <p class="font-medium">Auto: {{ $item->bookable->brand }} {{ $item->bookable->model }} ({{ $item->bookable->year }})</p>
                                        <p class="text-sm text-gray-500">${{ number_format($item->bookable->price_per_day, 2) }}/día</p>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-400">x{{ $item->quantity }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8">
                        @auth
                        @if(Auth::user()->isAdmin())
                        <p class="text-center text-gray-500 py-3">Los administradores no pueden realizar reservas.</p>
                        @else
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package->id }}">
                            <input type="hidden" name="type" value="package">
                            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold text-lg hover:bg-indigo-700 transition">
                                Reservar Paquete - ${{ number_format($package->total_price, 2) }}
                            </button>
                        </form>
                        @endif
                        @else
                        <a href="{{ route('login') }}" class="block w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold text-lg text-center hover:bg-indigo-700 transition">
                            Inicia sesión para reservar
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
