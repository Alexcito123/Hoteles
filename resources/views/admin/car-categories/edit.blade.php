<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Categoría de Auto</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.car-categories.update', $carCategory) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $carCategory->name) }}" class="w-full border rounded-md px-3 py-2" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Descripción</label>
                        <textarea name="description" rows="4" class="w-full border rounded-md px-3 py-2">{{ old('description', $carCategory->description) }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <a href="{{ route('admin.car-categories.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>