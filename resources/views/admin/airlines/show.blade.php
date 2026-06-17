<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $airline->name }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p><strong>Código:</strong> {{ $airline->code }}</p>
                <p><strong>País:</strong> {{ $airline->country }}</p>
                <p><strong>Vuelos:</strong> {{ $airline->flights->count() }}</p>
                <p><strong>Estado:</strong> {{ $airline->is_active ? 'Activa' : 'Inactiva' }}</p>
                <a href="{{ route('admin.airlines.index') }}" class="mt-4 inline-block px-4 py-2 bg-gray-500 text-white rounded-md text-sm">Volver</a>
            </div>
        </div>
    </div>
</x-app-layout>
