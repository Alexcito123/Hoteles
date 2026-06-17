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
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Puntos de Fidelidad</h3>
                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mb-4">
                        <p class="text-sm text-indigo-600 font-medium">Saldo Actual</p>
                        <p class="text-3xl font-bold text-indigo-800">{{ $loyaltyPoints ? number_format($loyaltyPoints->points) : 0 }} pts</p>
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
