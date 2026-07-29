<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Paquetes TravelEasy</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($packages->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($packages as $package)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border hover:shadow-md transition">
                    @if($package->image)
                    <img src="{{ str_starts_with($package->image, 'http') ? $package->image : asset('storage/' . $package->image) }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-4xl font-bold">P</div>
                    @endif
                    <div class="p-5">
                        <h3 class="text-lg font-bold mb-2">{{ $package->name }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ Str::limit($package->description, 100) }}</p>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-medium">
                                Ahorras ${{ number_format($package->savings, 2) }}
                            </span>
                            @if($package->discount_percentage)
                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full font-medium">
                                -{{ $package->discount_percentage }}%
                            </span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-sm line-through text-gray-400">${{ number_format($package->regular_price, 2) }}</span>
                                <p class="text-xl font-bold text-indigo-600">${{ number_format($package->total_price, 2) }}</p>
                            </div>
                            <a href="{{ route('packages.show', $package) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">Ver Paquete</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $packages->links() }}</div>
            @else
            <p class="text-center text-gray-500 py-12">No hay paquetes disponibles por el momento.</p>
            @endif
        </div>
    </div>
</x-app-layout>
