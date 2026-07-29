<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Usuarios</h2>
            <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nuevo Usuario</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Nombre</th>
                                <th class="text-left py-2">Email</th>
                                <th class="text-left py-2">Rol</th>
                                <th class="text-left py-2">Teléfono</th>
                                <th class="text-left py-2">Fecha Registro</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 font-medium">{{ $user->name }}</td>
                                <td class="py-2">{{ $user->email }}</td>
                                <td class="py-2">
                                    @if($user->isAdmin())
                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full text-xs font-medium">Admin</span>
                                    @else
                                    <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full text-xs font-medium">Cliente</span>
                                    @endif
                                </td>
                                <td class="py-2">{{ $user->phone ?? '—' }}</td>
                                <td class="py-2 text-gray-500 text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900 text-xs">Editar</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline ml-2" id="delete-user-{{ $user->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-user-{{ $user->id }}')" class="text-red-600 hover:text-red-900 text-xs">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-user-{{ $user->id }}" message="¿Eliminar usuario {{ $user->name }}?" formId="delete-user-{{ $user->id }}" />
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
