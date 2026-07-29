@props([
    'name',
    'title' => 'Confirmar',
    'message' => '¿Estás seguro?',
    'confirmText' => 'Eliminar',
    'cancelText' => 'Cancelar',
    'confirmClass' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
    'formId' => '',
])

<x-modal :name="$name" :show="false" maxWidth="sm">
    <div class="p-6 text-center">
        <h2 class="text-lg font-medium text-gray-900">{{ $title }}</h2>
        <p class="mt-2 text-sm text-gray-600">{{ $message }}</p>

        <div class="mt-6 flex justify-center gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">
                {{ $cancelText }}
            </x-secondary-button>
            <button type="button"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest {{ $confirmClass }}"
                x-on:click="document.getElementById('{{ $formId }}').submit(); $dispatch('close')">
                {{ $confirmText }}
            </button>
        </div>
    </div>
</x-modal>
