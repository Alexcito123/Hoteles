<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Paquetes</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <a href="{{ route('admin.packages.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">Nuevo Paquete</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">Imagen</th>
                                <th class="px-6 py-3 text-left">Nombre</th>
                                <th class="px-6 py-3 text-left">Descripción</th>
                                <th class="px-6 py-3 text-left">% Dscto</th>
                                <th class="px-6 py-3 text-left">Precio Regular</th>
                                <th class="px-6 py-3 text-left">Precio Paquete</th>
                                <th class="px-6 py-3 text-left">Items</th>
                                <th class="px-6 py-3 text-left">Activo</th>
                                <th class="px-6 py-3 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($packages as $package)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    @if($package->image)
                                        <img src="{{ str_starts_with($package->image, 'http') ? $package->image : asset('storage/' . $package->image) }}" class="h-10 w-10 object-cover rounded">
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium">{{ $package->name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ Str::limit($package->description, 50) }}</td>
                                <td class="px-6 py-4">{{ $package->discount_percentage ? $package->discount_percentage . '%' : '-' }}</td>
                                <td class="px-6 py-4">${{ number_format($package->regular_price, 2) }}</td>
                                <td class="px-6 py-4 font-semibold text-indigo-600">${{ number_format($package->total_price, 2) }}</td>
                                <td class="px-6 py-4">{{ $package->items_count }}</td>
                                <td class="px-6 py-4">
                                    @if($package->is_active)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Sí</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">No</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 flex gap-2">
                                    <a href="{{ route('admin.packages.edit', $package) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" id="delete-package-{{ $package->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-package-{{ $package->id }}')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-package-{{ $package->id }}" message="¿Eliminar este paquete?" formId="delete-package-{{ $package->id }}" />
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
