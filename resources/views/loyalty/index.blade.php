<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis Puntos TravelEasy</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Tier Hero Card --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:flex items-center gap-8">
                    <div class="text-center md:text-left mb-4 md:mb-0">
                        <div class="text-6xl mb-2">{{ $benefits[$tier]['icon'] }}</div>
                        <h3 class="text-2xl font-bold" style="color: {{ $benefits[$tier]['color'] }}">{{ $benefits[$tier]['name'] }}</h3>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium">Puntos Acumulados</span>
                            <span class="font-bold">{{ number_format($totalEarned) }} pts</span>
                        </div>
                        @if($progress['next'])
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-1">
                            <div class="h-3 rounded-full transition-all duration-500" style="width: {{ $progress['percentage'] }}%; background-color: {{ $benefits[$tier]['color'] }}"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500">
                            <span>{{ $benefits[$tier]['name'] }}</span>
                            <span>Faltan {{ number_format($progress['pointsNeeded']) }} pts para {{ $benefits[$progress['next']]['name'] }}</span>
                            <span>{{ $benefits[$progress['next']]['name'] }}</span>
                        </div>
                        @else
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-1">
                            <div class="h-3 rounded-full" style="width: 100%; background-color: {{ $benefits[$tier]['color'] }}"></div>
                        </div>
                        <p class="text-xs text-gray-500 text-center">¡Has alcanzado el nivel máximo!</p>
                        @endif
                    </div>
                    <div class="text-center md:text-right mt-4 md:mt-0">
                        <p class="text-sm text-gray-500">Saldo Actual</p>
                        <p class="text-3xl font-bold text-indigo-800">{{ number_format($points) }} pts</p>
                    </div>
                </div>
            </div>

            {{-- Benefits Comparison --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Beneficios por Nivel</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($benefits as $key => $level)
                        <div class="border rounded-lg p-4 {{ $level['unlocked'] ? 'border-indigo-300 bg-indigo-50' : 'border-gray-200 opacity-60' }}">
                            <div class="text-center mb-3">
                                <span class="text-3xl">{{ $level['icon'] }}</span>
                                <h4 class="font-bold text-lg" style="color: {{ $level['color'] }}">{{ $level['name'] }}</h4>
                                @if(!$level['unlocked'])
                                <span class="text-xs text-gray-400">Bloqueado</span>
                                @endif
                            </div>
                            <ul class="space-y-1">
                                @foreach($level['benefits'] as $benefit)
                                <li class="text-sm flex items-start gap-2">
                                    @if($level['unlocked'])
                                    <span class="text-green-500 mt-0.5">✓</span>
                                    @else
                                    <span class="text-gray-300 mt-0.5">○</span>
                                    @endif
                                    {{ $benefit }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Transaction History --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Historial de Puntos</h3>
                    @if($transactions->count())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="py-2">Fecha</th>
                                <th class="py-2">Concepto</th>
                                <th class="py-2 text-right">Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 text-gray-500">{{ $tx->created_at->format('d/m/Y') }}</td>
                                <td class="py-2">{{ $tx->concept }}</td>
                                <td class="py-2 text-right font-medium {{ $tx->type === 'earned' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $tx->type === 'earned' ? '+' : '-' }}{{ number_format($tx->points) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $transactions->links() }}</div>
                    @else
                    <p class="text-gray-500">Aún no tienes transacciones. ¡Reserva un viaje para ganar puntos!</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
