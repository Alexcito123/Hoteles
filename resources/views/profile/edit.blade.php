<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-2xl">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">TravelEasy Rewards</h3>

                    @php
                        $tColors = ['bronze' => '#CD7F32', 'silver' => '#A0A0A0', 'gold' => '#FFD700'];
                        $tIcons = ['bronze' => '🥉', 'silver' => '🥈', 'gold' => '🥇'];
                        $tNames = ['bronze' => 'Bronce', 'silver' => 'Plata', 'gold' => 'Oro'];
                    @endphp
                    <div class="flex items-center gap-4 bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-200 rounded-lg p-4 mb-4">
                        <div class="text-4xl">{{ $tIcons[$tier] }}</div>
                        <div class="flex-1">
                            <p class="text-sm text-indigo-600 font-medium">Nivel {{ $tNames[$tier] }}</p>
                            <p class="text-3xl font-bold" style="color: {{ $tColors[$tier] }}">{{ $loyaltyPoints ? number_format($loyaltyPoints->points) : 0 }} pts</p>
                            @if($progress['next'])
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="h-2 rounded-full" style="width: {{ $progress['percentage'] }}%; background-color: {{ $tColors[$tier] }}"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Faltan {{ number_format($progress['pointsNeeded']) }} pts para {{ $tNames[$progress['next']] }}</p>
                            @endif
                        </div>
                        <a href="{{ route('loyalty.index') }}" class="text-indigo-600 hover:underline text-sm whitespace-nowrap">Ver beneficios</a>
                    </div>

                    <h4 class="text-md font-medium text-gray-700 mb-2">Transacciones Recientes</h4>
                    @if($pointTransactions->count() > 0)
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b text-left">
                                    <th class="py-2">Fecha</th>
                                    <th class="py-2">Concepto</th>
                                    <th class="py-2">Puntos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pointTransactions as $tx)
                                <tr class="border-b">
                                    <td class="py-2">{{ $tx->created_at->format('d/m/Y') }}</td>
                                    <td class="py-2">{{ $tx->concept }}</td>
                                    <td class="py-2 {{ $tx->type === 'earned' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $tx->type === 'earned' ? '+' : '-' }}{{ number_format($tx->points) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 text-sm">No hay transacciones registradas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
