<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Aerolínea</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.airlines.update', $airline) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $airline->name) }}" class="w-full border rounded-md px-3 py-2" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Código</label>
                        <input type="text" name="code" value="{{ old('code', $airline->code) }}" class="w-full border rounded-md px-3 py-2" required maxlength="10">
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">País</label>
                        <input type="text" name="country" value="{{ old('country', $airline->country) }}" class="w-full border rounded-md px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Logo</label>
                        <input type="file" name="logo" accept="image/*" class="w-full border rounded-md px-3 py-2">
                        @if($airline->logo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $airline->logo) }}" class="h-16">
                                <label class="text-xs text-gray-500"><input type="checkbox" name="remove_logo" value="1"> Eliminar imagen</label>
                            </div>
                        @endif
                        @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $airline->is_active) ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm font-medium">Activa</span>
                        </label>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.airlines.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
