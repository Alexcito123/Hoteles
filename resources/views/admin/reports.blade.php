<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reportes Estadísticos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Reservas Totales</h4>
                    <p class="text-3xl font-bold">{{ number_format($totalBookings) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Usuarios Registrados</h4>
                    <p class="text-3xl font-bold">{{ number_format($totalUsers) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Ingresos Totales</h4>
                    <p class="text-3xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Reservas por Mes (Últimos 12 Meses)</h3>
                    <div class="mb-4">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b text-left">
                                    <th class="py-2">Mes</th>
                                    <th class="py-2">Reservas</th>
                                    <th class="py-2">Ingresos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookingsPerMonth as $item)
                                <tr class="border-b">
                                    <td class="py-2">{{ str_pad($item->month, 2, '0', STR_PAD_LEFT) }}/{{ $item->year }}</td>
                                    <td class="py-2">{{ $item->total }}</td>
                                    <td class="py-2">${{ number_format($item->revenue ?? 0, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <canvas id="bookingsChart" height="150"></canvas>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Distribución de Servicios</h3>
                    <canvas id="servicesChart" height="150"></canvas>
                    <div class="mt-4">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b text-left">
                                    <th class="py-2">Servicio</th>
                                    <th class="py-2">Reservas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($servicesDistribution as $item)
                                <tr class="border-b">
                                    <td class="py-2">{{ $item->service }}</td>
                                    <td class="py-2">{{ $item->total }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($topDestinations->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Destinos Más Populares</h3>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="py-2">Destino</th>
                            <th class="py-2">Reservas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topDestinations as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item->destination }}</td>
                            <td class="py-2">{{ $item->total }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const months = @json($bookingsPerMonth->pluck('month')->map(fn($m) => str_pad($m, 2, '0', STR_PAD_LEFT)));
        const years = @json($bookingsPerMonth->pluck('year'));
        const labels = months.map((m, i) => m + '/' + years[i]);
        const totals = @json($bookingsPerMonth->pluck('total'));

        new Chart(document.getElementById('bookingsChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Reservas',
                    data: totals,
                    backgroundColor: 'rgba(99, 102, 241, 0.5)',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        const serviceLabels = @json($servicesDistribution->pluck('service'));
        const serviceTotals = @json($servicesDistribution->pluck('total'));

        new Chart(document.getElementById('servicesChart'), {
            type: 'doughnut',
            data: {
                labels: serviceLabels,
                datasets: [{
                    data: serviceTotals,
                    backgroundColor: ['rgba(99, 102, 241, 0.7)', 'rgba(16, 185, 129, 0.7)', 'rgba(245, 158, 11, 0.7)'],
                }]
            },
            options: {
                responsive: true,
            }
        });
    </script>
</x-app-layout>
