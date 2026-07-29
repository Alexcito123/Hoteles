<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Respuesta</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.chatbot-responses.update', $chatbotResponse) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Pregunta (visible para el usuario)</label>
                        <input type="text" name="question" value="{{ old('question', $chatbotResponse->question) }}" class="w-full border rounded-md px-3 py-2" required>
                        @error('question') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Respuesta (puede incluir HTML básico)</label>
                        <textarea name="answer" rows="4" class="w-full border rounded-md px-3 py-2" required>{{ old('answer', $chatbotResponse->answer) }}</textarea>
                        @error('answer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Palabras clave (separadas por coma)</label>
                        <input type="text" name="keywords" value="{{ old('keywords', implode(', ', $chatbotResponse->keywords)) }}" class="w-full border rounded-md px-3 py-2" required>
                        <p class="text-xs text-gray-500 mt-1">El chatbot buscará estas palabras en el mensaje del usuario para ofrecer esta respuesta.</p>
                        @error('keywords') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Orden</label>
                            <input type="number" name="order" value="{{ old('order', $chatbotResponse->order) }}" class="w-full border rounded-md px-3 py-2">
                            <p class="text-xs text-gray-500 mt-1">Menor número = mayor prioridad.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Acción (opcional)</label>
                            <select name="action" class="w-full border rounded-md px-3 py-2">
                                <option value="">-- Sin acción --</option>
                                <option value="show_bookings" {{ old('action', $chatbotResponse->action) == 'show_bookings' ? 'selected' : '' }}>Mostrar reservas</option>
                                <option value="show_points" {{ old('action', $chatbotResponse->action) == 'show_points' ? 'selected' : '' }}>Mostrar puntos</option>
                                <option value="show_profile" {{ old('action', $chatbotResponse->action) == 'show_profile' ? 'selected' : '' }}>Mostrar perfil</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Ejecuta una acción dinámica (consulta BD).</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Activo</label>
                            <label class="inline-flex items-center mt-2">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $chatbotResponse->is_active) ? 'checked' : '' }} class="rounded">
                                <span class="ml-2 text-sm">Respuesta activa</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">Actualizar</button>
                        <a href="{{ route('admin.chatbot-responses.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
