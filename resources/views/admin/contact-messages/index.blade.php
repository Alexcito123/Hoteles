<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mensajes de Contacto</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($messages->count())
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Nombre</th>
                            <th class="text-left py-2">Email</th>
                            <th class="text-left py-2">Asunto</th>
                            <th class="text-left py-2">Estado</th>
                            <th class="text-left py-2">Fecha</th>
                            <th class="text-right py-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $msg)
                        <tr class="border-b hover:bg-gray-50 {{ !$msg->is_read ? 'font-semibold bg-indigo-50' : '' }}">
                            <td class="py-2">{{ $msg->name }}</td>
                            <td class="py-2">{{ $msg->email }}</td>
                            <td class="py-2 max-w-xs truncate">{{ $msg->subject }}</td>
                            <td class="py-2">
                                @if($msg->is_read)
                                <span class="text-green-600 text-xs">Leído</span>
                                @else
                                <span class="text-yellow-600 text-xs">No leído</span>
                                @endif
                            </td>
                            <td class="py-2 text-gray-500 text-xs">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2 text-right flex gap-2 justify-end">
                                <a href="{{ route('admin.contact-messages.show', $msg) }}" class="text-indigo-600 hover:underline text-xs">Ver</a>
                                <form action="{{ route('admin.contact-messages.destroy', $msg) }}" method="POST" id="delete-msg-{{ $msg->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-msg-{{ $msg->id }}')" class="text-red-600 hover:underline text-xs">Eliminar</button>
                                </form>
                                <x-confirm-modal name="confirm-delete-msg-{{ $msg->id }}" message="Eliminar este mensaje?" formId="delete-msg-{{ $msg->id }}" />
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $messages->links() }}</div>
                @else
                <p class="text-gray-500">No hay mensajes de contacto.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
