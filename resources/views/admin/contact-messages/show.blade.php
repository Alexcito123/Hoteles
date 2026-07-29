<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mensaje de {{ $contactMessage->name }}</h2>
            <a href="{{ route('admin.contact-messages.index') }}" class="px-4 py-2 border rounded-md text-sm">Volver</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">Nombre</p>
                        <p class="font-medium">{{ $contactMessage->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium">{{ $contactMessage->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Asunto</p>
                        <p class="font-medium">{{ $contactMessage->subject }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Fecha</p>
                        <p class="font-medium">{{ $contactMessage->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-2">Mensaje</p>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p>{{ $contactMessage->message }}</p>
                    </div>
                </div>

                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" class="mt-6" id="delete-msg-show-{{ $contactMessage->id }}">
                    @csrf @method('DELETE')
                    <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-msg-show-{{ $contactMessage->id }}')" class="text-red-600 hover:underline text-sm">Eliminar mensaje</button>
                </form>
                <x-confirm-modal name="confirm-delete-msg-show-{{ $contactMessage->id }}" message="Eliminar este mensaje?" formId="delete-msg-show-{{ $contactMessage->id }}" />
            </div>
        </div>
    </div>
</x-app-layout>
