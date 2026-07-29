<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Facturas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($invoices->count())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="py-3">N° Factura</th>
                                <th class="py-3">Cliente</th>
                                <th class="py-3">Reserva</th>
                                <th class="py-3 text-right">Total</th>
                                <th class="py-3">Estado</th>
                                <th class="py-3">Fecha</th>
                                <th class="py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 font-medium">{{ $invoice->invoice_number }}</td>
                                <td class="py-3">{{ $invoice->booking?->user?->name ?? 'N/A' }}</td>
                                <td class="py-3">#{{ $invoice->booking?->booking_number ?? 'N/A' }}</td>
                                <td class="py-3 text-right">${{ number_format($invoice->total, 2) }}</td>
                                <td class="py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        @if($invoice->status === 'paid') bg-green-100 text-green-800
                                        @elseif($invoice->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ $invoice->status === 'paid' ? 'Pagada' : ($invoice->status === 'cancelled' ? 'Cancelada' : ($invoice->status === 'pending' ? 'Pendiente' : ucfirst($invoice->status))) }}
                                    </span>
                                </td>
                                <td class="py-3">{{ $invoice->created_at->format('d/m/Y') }}</td>
                                <td class="py-3 flex gap-2">
                                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-indigo-600 hover:text-indigo-900 text-xs">Ver</a>
                                    <a href="{{ route('admin.invoices.download', $invoice) }}" class="text-indigo-600 hover:text-indigo-900 text-xs">PDF</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $invoices->links() }}</div>
                    @else
                    <p class="text-gray-500">No hay facturas registradas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
