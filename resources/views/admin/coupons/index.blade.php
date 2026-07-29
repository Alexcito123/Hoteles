<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cupones de Descuento</h2>
            <a href="{{ route('admin.coupons.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Nuevo Cupón</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($coupons->count())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Código</th>
                                <th class="text-left py-2">Nombre</th>
                                <th class="text-left py-2">Tipo</th>
                                <th class="text-left py-2">Valor</th>
                                <th class="text-left py-2">Usos</th>
                                <th class="text-left py-2">Vigencia</th>
                                <th class="text-left py-2">Activo</th>
                                <th class="text-right py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($coupons as $coupon)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 font-mono font-bold text-indigo-600">{{ $coupon->code }}</td>
                                <td class="py-2">{{ $coupon->name }}</td>
                                <td class="py-2">{{ $coupon->type === 'percentage' ? 'Porcentaje' : 'Fijo' }}</td>
                                <td class="py-2">
                                    @if($coupon->type === 'percentage')
                                    {{ $coupon->value }}%
                                    @else
                                    ${{ number_format($coupon->value, 2) }}
                                    @endif
                                </td>
                                <td class="py-2">{{ $coupon->usages_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                                <td class="py-2 text-xs">
                                    @if($coupon->starts_at && $coupon->expires_at)
                                    {{ $coupon->starts_at->format('d/m/Y') }} - {{ $coupon->expires_at->format('d/m/Y') }}
                                    @elseif($coupon->starts_at)
                                    Desde {{ $coupon->starts_at->format('d/m/Y') }}
                                    @elseif($coupon->expires_at)
                                    Hasta {{ $coupon->expires_at->format('d/m/Y') }}
                                    @else
                                    Sin fecha
                                    @endif
                                </td>
                                <td class="py-2">{{ $coupon->is_active ? 'Sí' : 'No' }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-indigo-600 hover:text-indigo-900 text-xs">Editar</a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline ml-2" id="delete-coupon-{{ $coupon->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-coupon-{{ $coupon->id }}')" class="text-red-600 hover:text-red-900 text-xs">Eliminar</button>
                                    </form>
                                    <x-confirm-modal name="confirm-delete-coupon-{{ $coupon->id }}" message="¿Eliminar cupón {{ $coupon->code }}?" formId="delete-coupon-{{ $coupon->id }}" />
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $coupons->links() }}</div>
                    @else
                    <p class="text-gray-500">No hay cupones registrados.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
