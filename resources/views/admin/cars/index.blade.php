<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Autos</h2>
            <a href="{{ route('admin.cars.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nuevo Auto</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Marca</th>
                                <th class="text-left py-2">Modelo</th>
                                <th class="text-left py-2">Año</th>
                                <th class="text-left py-2">Categoría</th>
                                <th class="text-left py-2">Precio/día</th>
                                <th class="text-left py-2">Disponibles</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cars as $car)
                            <tr class="border-b">
                                <td class="py-2">{{ $car->brand }}</td>
                                <td class="py-2">{{ $car->model }}</td>
                                <td class="py-2">{{ $car->year }}</td>
                                <td class="py-2">{{ $car->category->name ?? '-' }}</td>
                                <td class="py-2">${{ number_format($car->price_per_day, 2) }}</td>
                                <td class="py-2">{{ $car->available_units }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.cars.edit', $car) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="inline ml-2" onsubmit="return confirm('¿Eliminar?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $cars->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>