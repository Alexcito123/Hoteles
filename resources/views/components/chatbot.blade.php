<div x-data="chatbot" x-cloak>
    <button @click="open = !open" class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-indigo-600 text-white rounded-full shadow-lg hover:bg-indigo-700 flex items-center justify-center text-2xl transition-transform" :class="{'rotate-45': open}">
        <span x-show="!open">💬</span>
        <span x-show="open">✕</span>
    </button>

    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" class="fixed bottom-24 right-6 z-50 w-80 sm:w-96 bg-white rounded-xl shadow-2xl border overflow-hidden">
        <div class="bg-indigo-600 text-white px-4 py-3 flex justify-between items-center">
            <div>
                <p class="font-semibold">TravelEasy Chat</p>
                <p class="text-xs text-indigo-200">Responde tus dudas al instante</p>
            </div>
            <button @click="open = false" class="text-white/80 hover:text-white text-lg">✕</button>
        </div>

        <div class="h-80 overflow-y-auto p-4 space-y-3" x-ref="messages">
            <div class="flex items-start gap-2">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm shrink-0">🤖</div>
                <div class="bg-gray-100 rounded-lg px-3 py-2 text-sm text-gray-700 max-w-[80%]">
                    ¡Hola! Soy el asistente de TravelEasy. Pregúntame sobre reservas, cancelaciones, pagos y más.
                </div>
            </div>

            <template x-for="(msg, i) in messages" :key="i">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex items-start gap-2'">
                    <template x-if="msg.role === 'bot'">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm shrink-0">🤖</div>
                    </template>
                    <div :class="msg.role === 'user' ? 'bg-indigo-600 text-white rounded-lg px-3 py-2 text-sm max-w-[80%]' : 'bg-gray-100 rounded-lg px-3 py-2 text-sm text-gray-700 max-w-[80%]'" x-html="msg.text"></div>
                </div>
            </template>

            <div x-show="loading" class="flex items-start gap-2">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-sm shrink-0">🤖</div>
                <div class="bg-gray-100 rounded-lg px-3 py-2 text-sm text-gray-500">Escribiendo...</div>
            </div>
        </div>

        <div class="border-t p-3 flex gap-2">
            <input x-model="input" @keydown.enter="send()" type="text" placeholder="Escribe tu mensaje..." class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" :disabled="loading">
            <button @click="send()" :disabled="!input.trim() || loading" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 disabled:opacity-50">
                Enviar
            </button>
        </div>
    </div>
</div>
