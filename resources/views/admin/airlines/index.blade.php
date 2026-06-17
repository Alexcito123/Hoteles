<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Aerolíneas</h2>
            <a href="{{ route('admin.airlines.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nueva Aerolínea</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Nombre</th>
                                <th class="text-left py-2">Código</th>
                                <th class="text-left py-2">País</th>
                                <th class="text-left py-2">Activo</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($airlines as $airline)
                            <tr class="border-b">
                                <td class="py-2">{{ $airline->name }}</td>
                                <td class="py-2">{{ $airline->code }}</td>
                                <td class="py-2">{{ $airline->country }}</td>
                                <td class="py-2">{{ $airline->is_active ? 'Sí' : 'No' }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.airlines.edit', $airline) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.airlines.destroy', $airline) }}" method="POST" class="inline ml-2" onsubmit="return confirm('¿Eliminar?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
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
