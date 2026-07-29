<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Usuario: {{ $user->name }}</h2>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border rounded-md text-sm">Volver</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium mb-1">Nombre</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-md px-3 py-2" required>
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-md px-3 py-2" required>
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="password" class="block text-sm font-medium mb-1">Nueva Contraseña <span class="text-gray-400 text-xs">(dejar vacío para mantener)</span></label>
                            <input type="password" name="password" id="password" class="w-full border rounded-md px-3 py-2">
                            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirmar Contraseña</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full border rounded-md px-3 py-2">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="role" class="block text-sm font-medium mb-1">Rol</label>
                            <select name="role" id="role" class="w-full border rounded-md px-3 py-2" required>
                                <option value="client" {{ old('role', $user->role) === 'client' ? 'selected' : '' }}>Cliente</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium mb-1">Teléfono</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="w-full border rounded-md px-3 py-2">
                            @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-indigo-700">
                        Actualizar Usuario
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
