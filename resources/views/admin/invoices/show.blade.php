<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Factura {{ $invoice->invoice_number }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">TravelEasy</h1>
                            <p class="text-sm text-gray-500">Reserva de viajes</p>
                        </div>
                        <div class="text-right">
                            <h2 class="text-xl font-semibold text-gray-900">Factura</h2>
                            <p class="text-sm text-gray-500">{{ $invoice->invoice_number }}</p>
                            <p class="text-sm text-gray-500">{{ $invoice->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 mb-8">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Cliente</h3>
                            <p class="text-gray-900 font-medium">{{ $invoice->booking->user->name }}</p>
                            <p class="text-gray-600 text-sm">{{ $invoice->booking->user->email }}</p>
                        </div>
                        <div class="text-right">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Reserva</h3>
                            <p class="text-gray-900 font-medium">#{{ $invoice->booking->booking_number }}</p>
                            <p class="text-gray-600 text-sm">{{ $invoice->booking->start_date->format('d/m/Y') }} - {{ $invoice->booking->end_date->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <table class="w-full mb-8">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 text-sm font-medium text-gray-500 uppercase tracking-wider">Servicio</th>
                                <th class="text-right py-3 text-sm font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                                <th class="text-right py-3 text-sm font-medium text-gray-500 uppercase tracking-wider">Cant.</th>
                                <th class="text-right py-3 text-sm font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->booking->items as $item)
                            <tr class="border-b border-gray-100">
                                <td class="py-3 text-gray-900">{{ $item->description }}</td>
                                <td class="py-3 text-right text-gray-600">${{ number_format($item->price, 2) }}</td>
                                <td class="py-3 text-right text-gray-600">{{ $item->quantity }}</td>
                                <td class="py-3 text-right text-gray-900 font-medium">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="flex justify-end">
                        <div class="w-64">
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="text-gray-900">${{ number_format($invoice->subtotal, 2) }}</span>
                            </div>
                            @if($invoice->discount > 0)
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Descuento</span>
                                <span class="text-green-600">-${{ number_format($invoice->discount, 2) }}</span>
                            </div>
                            @endif
                            @if($invoice->tax > 0)
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Impuestos</span>
                                <span class="text-gray-900">${{ number_format($invoice->tax, 2) }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between py-2 border-t border-gray-200 font-bold text-lg">
                                <span class="text-gray-900">Total</span>
                                <span class="text-gray-900">${{ number_format($invoice->total, 2) }}</span>
                            </div>
                            <div class="mt-2 text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                    @if($invoice->status === 'paid') bg-green-100 text-green-800
                                    @elseif($invoice->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $invoice->status === 'paid' ? 'Pagada' : ($invoice->status === 'cancelled' ? 'Cancelada' : ($invoice->status === 'pending' ? 'Pendiente' : ucfirst($invoice->status))) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                        <a href="{{ route('admin.invoices.download', $invoice) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                            Descargar PDF
                        </a>
                        <a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center ml-3 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50 text-sm">
                            Volver a facturas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
