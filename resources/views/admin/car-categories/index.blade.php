<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorías de Autos</h2>
            <a href="{{ route('admin.car-categories.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nueva Categoría</a>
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
                                <th class="text-left py-2">Descripción</th>
                                <th class="text-left py-2">Autos</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr class="border-b">
                                <td class="py-2">{{ $category->name }}</td>
                                <td class="py-2">{{ Str::limit($category->description, 60) }}</td>
                                <td class="py-2">{{ $category->cars_count }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.car-categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                    <form action="{{ route('admin.car-categories.destroy', $category) }}" method="POST" class="inline ml-2" id="delete-category-{{ $category->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-category-{{ $category->id }}')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-category-{{ $category->id }}" message="¿Eliminar?" formId="delete-category-{{ $category->id }}" />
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