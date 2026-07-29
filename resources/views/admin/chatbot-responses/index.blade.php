<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Respuestas del Chatbot</h2>
            <a href="{{ route('admin.chatbot-responses.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nueva Respuesta</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($responses->count())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="py-3">Orden</th>
                                <th class="py-3">Pregunta</th>
                                <th class="py-3">Acción</th>
                                <th class="py-3">Palabras Clave</th>
                                <th class="py-3">Activo</th>
                                <th class="py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($responses as $response)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3">{{ $response->order }}</td>
                                <td class="py-3 font-medium">{{ $response->question }}</td>
                                <td class="py-3">
                                    @if($response->action)
                                        <span class="inline-block bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs">{{ $response->action }}</span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @foreach($response->keywords as $kw)
                                        <span class="inline-block bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-xs mr-1">{{ $kw }}</span>
                                    @endforeach
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $response->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $response->is_active ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td class="py-3 flex gap-2">
                                    <a href="{{ route('admin.chatbot-responses.edit', $response) }}" class="text-indigo-600 hover:text-indigo-900 text-xs">Editar</a>
                                    <form action="{{ route('admin.chatbot-responses.destroy', $response) }}" method="POST" class="inline" id="delete-chatbot-{{ $response->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-chatbot-{{ $response->id }}')" class="text-red-600 hover:text-red-900 text-xs">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-chatbot-{{ $response->id }}" message="¿Eliminar esta respuesta?" formId="delete-chatbot-{{ $response->id }}" />
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $responses->links() }}</div>
                    @else
                    <p class="text-gray-500">No hay respuestas registradas. <a href="{{ route('admin.chatbot-responses.create') }}" class="text-indigo-600">Crear la primera</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
