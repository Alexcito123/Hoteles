<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Contáctanos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600 mb-6">¿Tienes alguna pregunta o sugerencia? Completa el formulario y te responderemos a la brevedad.</p>

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-1">Nombre</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium mb-1">Correo Electrónico</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="subject" class="block text-sm font-medium mb-1">Asunto</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full border rounded-md px-3 py-2" required>
                        @error('subject')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="message" class="block text-sm font-medium mb-1">Mensaje</label>
                        <textarea name="message" id="message" rows="6" class="w-full border rounded-md px-3 py-2" required>{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                        Enviar Mensaje
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
