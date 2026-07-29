<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Checkout</h2>
    </x-slot>

    @php
        $appliedCoupon = session('applied_coupon');
        $couponDiscount = $appliedCoupon ? $appliedCoupon['discount'] : 0;
        $userPoints = $userLoyalty ? $userLoyalty->points : 0;
    @endphp

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if($errors->has('coupon'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first('coupon') }}</div>
            @endif
            @if($errors->has('points'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first('points') }}</div>
            @endif

            @if(isset($relatedPackages) && $relatedPackages->count() > 0)
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-xl p-6 mb-6">
                <div class="flex items-start gap-3">
                    <div class="text-2xl">🎁</div>
                    <div class="flex-1">
                        <h3 class="font-bold text-lg text-amber-800 mb-2">¡Ahorra con un Paquete!</h3>
                        <p class="text-amber-700 text-sm mb-4">Este servicio está disponible en los siguientes paquetes con descuento:</p>
                        <div class="space-y-3">
                            @foreach($relatedPackages as $pkg)
                            <div class="bg-white rounded-lg p-4 border border-amber-100 flex justify-between items-center">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $pkg->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $pkg->items->count() }} servicio(s) incluido(s)</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-sm line-through text-gray-400">${{ number_format($pkg->regular_price, 2) }}</span>
                                        <span class="text-lg font-bold text-green-600">${{ number_format($pkg->total_price, 2) }}</span>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full">-{{ $pkg->discount_percentage }}%</span>
                                    </div>
                                </div>
                                <a href="{{ route('packages.show', $pkg) }}" class="bg-amber-600 text-white px-4 py-2 rounded-lg text-sm whitespace-nowrap hover:bg-amber-700">
                                    Ver Paquete
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-5 gap-6" x-data="{
                pointsToRedeem: 0,
                userPoints: {{ $userPoints }},
                total: {{ $total }},
                couponDiscount: {{ $couponDiscount }},
                get pointsDiscount() {
                    let maxDiscount = Math.min(this.total - this.couponDiscount, this.userPoints / 10);
                    return Math.min(this.pointsToRedeem / 10, maxDiscount);
                },
                get finalTotal() {
                    return Math.max(0, this.total - this.couponDiscount - this.pointsDiscount);
                },
                get redeemingPoints() {
                    return this.pointsToRedeem > 0;
                }
            }">
                <div class="md:col-span-3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Detalles del Pago</h3>

                        <form action="{{ route('bookings.pay') }}" method="POST" id="payment-form">
                            @csrf

                            @if(isset($package))
                                <input type="hidden" name="type" value="package">
                                <input type="hidden" name="package_id" value="{{ $package->id }}">
                                <input type="hidden" name="total" value="{{ $total }}">
                            @else
                                <input type="hidden" name="bookable_type" value="{{ $validated['bookable_type'] }}">
                                <input type="hidden" name="bookable_id" value="{{ $validated['bookable_id'] }}">
                                <input type="hidden" name="start_date" value="{{ $validated['start_date'] }}">
                                <input type="hidden" name="end_date" value="{{ $validated['end_date'] }}">
                                <input type="hidden" name="description" value="{{ $validated['description'] }}">
                                <input type="hidden" name="price" value="{{ $unitPrice }}">
                                <input type="hidden" name="quantity" value="{{ $validated['quantity'] }}">
                                <input type="hidden" name="total" value="{{ $total }}">
                            @endif

                            @if($appliedCoupon)
                                <input type="hidden" name="coupon_id" value="{{ $appliedCoupon['coupon_id'] }}">
                                <input type="hidden" name="coupon_discount" value="{{ $appliedCoupon['discount'] }}">
                            @endif

                            <input type="hidden" name="points_discount" x-bind:value="pointsDiscount">
                            <input type="hidden" name="points_redeemed" x-bind:value="pointsToRedeem">

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">Nombre en la Tarjeta</label>
                                <input type="text" name="card_name" value="{{ old('card_name') }}" class="w-full border rounded-md px-3 py-2" required placeholder="Como aparece en la tarjeta">
                                @error('card_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">Número de Tarjeta</label>
                                <input type="text" name="card_number" value="{{ old('card_number') }}" class="w-full border rounded-md px-3 py-2" required maxlength="16" placeholder="1234 5678 9012 3456" inputmode="numeric">
                                @error('card_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Fecha de Expiración</label>
                                    <input type="text" name="card_expiry" value="{{ old('card_expiry') }}" class="w-full border rounded-md px-3 py-2" required placeholder="MM/AA" maxlength="5">
                                    @error('card_expiry') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">CVV</label>
                                    <input type="text" name="card_cvv" value="{{ old('card_cvv') }}" class="w-full border rounded-md px-3 py-2" required maxlength="3" placeholder="123" inputmode="numeric">
                                    @error('card_cvv') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-4 mb-4 text-sm text-gray-600">
                                <p class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Pago 100% seguro. Tus datos están protegidos.
                                </p>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition"
                                x-text="'Pagar $' + finalTotal.toFixed(2)">
                                Pagar ${{ number_format($total, 2) }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Resumen</h3>

                        @if(isset($package))
                            <div class="border-b pb-4 mb-4">
                                <p class="text-sm text-gray-500">Paquete</p>
                                <p class="font-medium">{{ $package->name }}</p>
                            </div>

                            <div class="border-b pb-4 mb-4">
                                <p class="text-sm text-gray-500 mb-2">Servicios incluidos</p>
                                @foreach($package->items as $item)
                                    <p class="text-sm">
                                        @if($item->bookable_type === 'App\Models\Flight')
                                            ✈ Vuelo: {{ $item->bookable->origin }} → {{ $item->bookable->destination }}
                                        @elseif($item->bookable_type === 'App\Models\HotelRoom')
                                            🏨 Hotel: {{ $item->bookable->hotel->name }} - {{ $item->bookable->type }}
                                        @elseif($item->bookable_type === 'App\Models\Car')
                                            🚗 Auto: {{ $item->bookable->brand }} {{ $item->bookable->model }}
                                        @endif
                                    </p>
                                @endforeach
                            </div>
                        @else
                            <div class="border-b pb-4 mb-4">
                                <p class="text-sm text-gray-500">Servicio</p>
                                <p class="font-medium">{{ $validated['description'] }}</p>
                            </div>

                            <div class="border-b pb-4 mb-4">
                                <p class="text-sm text-gray-500">Fechas</p>
                                <p class="font-medium">
                                    {{ \Carbon\Carbon::parse($validated['start_date'])->format('d/m/Y') }}
                                    → {{ \Carbon\Carbon::parse($validated['end_date'])->format('d/m/Y') }}
                                </p>
                                <p class="text-sm text-gray-500">{{ $days }} {{ $days == 1 ? 'noche' : 'noches' }}</p>
                            </div>

                            <div class="border-b pb-4 mb-4">
                                <p class="text-sm text-gray-500">Cantidad</p>
                                <p class="font-medium">{{ $validated['quantity'] }}</p>
                            </div>
                        @endif

                        <div class="space-y-2">
                            @if(!isset($package))
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Precio unitario</span>
                                <span>${{ number_format($unitPrice, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Días</span>
                                <span>{{ $days }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Cantidad</span>
                                <span>{{ $validated['quantity'] }}</span>
                            </div>
                            @endif

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>

                            @if($appliedCoupon)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Cupón {{ $appliedCoupon['code'] }}</span>
                                <span>-${{ number_format($appliedCoupon['discount'], 2) }}</span>
                            </div>
                            @endif

                            <div class="flex justify-between text-sm text-indigo-600" x-show="pointsDiscount > 0" x-cloak>
                                <span>Puntos canjeados</span>
                                <span x-text="'-$' + pointsDiscount.toFixed(2)"></span>
                            </div>

                            <div class="flex justify-between font-bold text-lg border-t pt-2">
                                <span>A cobrar</span>
                                <span class="text-indigo-600" x-text="'$' + finalTotal.toFixed(2)">${{ number_format($total - $couponDiscount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Puntos a ganar</span>
                                <span x-text="redeemingPoints ? '0 pts' : '+{{ $pointsEarned }} pts'">+{{ $pointsEarned }} pts</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Tus Puntos</h3>

                        @if($userPoints > 0)
                            <p class="text-sm text-gray-600 mb-3">
                                Tienes <strong class="text-indigo-600">{{ number_format($userPoints) }}</strong> puntos disponibles.
                                <span class="text-xs text-gray-400">(10 pts = $1)</span>
                            </p>

                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-1">Canjear puntos</label>
                                <div class="flex gap-2">
                                    <input type="number" x-model="pointsToRedeem" min="0" max="{{ $userPoints }}"
                                        class="w-full border rounded-md px-3 py-2 text-sm"
                                        placeholder="0">
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    Máximo {{ number_format(min($userPoints, (int)(($total - $couponDiscount) * 10))) }} pts
                                    <button type="button" class="text-indigo-600 hover:underline ml-1"
                                        x-on:click="pointsToRedeem = Math.min({{ $userPoints }}, Math.floor(({{ $total }} - {{ $couponDiscount }}) * 10))">
                                        Usar máximo
                                    </button>
                                </p>
                            </div>

                            <div class="bg-indigo-50 rounded-lg p-3 text-sm" x-show="pointsToRedeem > 0" x-cloak>
                                <div class="flex justify-between text-indigo-700">
                                    <span>Descuento por puntos</span>
                                    <span x-text="'-$' + (pointsToRedeem / 10).toFixed(2)"></span>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">Aún no tienes puntos. ¡Reserva y gana puntos!</p>
                        @endif
                    </div>

                    {{-- Coupon Section --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="text-sm font-medium mb-2">¿Tienes un cupón?</h4>
                        @if($appliedCoupon)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-green-700 text-sm">{{ $appliedCoupon['code'] }}</span>
                                    <span class="text-green-600 text-xs ml-2">-${{ number_format($appliedCoupon['discount'], 2) }}</span>
                                </div>
                                <a href="{{ route('checkout.remove-coupon') }}" class="text-red-500 hover:text-red-700 text-xs">Eliminar</a>
                            </div>
                        </div>
                        @else
                        <form action="{{ route('checkout.apply-coupon') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="total" value="{{ $total }}">
                            <input type="text" name="coupon_code" class="flex-1 border rounded-md px-3 py-2 text-sm uppercase" placeholder="CÓDIGO" maxlength="50">
                            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Aplicar</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
