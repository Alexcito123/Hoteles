<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Cupón: {{ $coupon->code }}</h2>
            <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 border rounded-md text-sm">Volver</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="code" class="block text-sm font-medium mb-1">Código</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $coupon->code) }}" class="w-full border rounded-md px-3 py-2 font-mono uppercase" required>
                            <p class="text-xs text-gray-400 mt-1">Solo mayúsculas, números, _ y -</p>
                            @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="name" class="block text-sm font-medium mb-1">Nombre</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $coupon->name) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium mb-1">Descripción (opcional)</label>
                        <textarea name="description" id="description" rows="2" class="w-full border rounded-md px-3 py-2">{{ old('description', $coupon->description) }}</textarea>
                        @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="type" class="block text-sm font-medium mb-1">Tipo</label>
                            <select name="type" id="type" class="w-full border rounded-md px-3 py-2" required>
                                <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Porcentaje (%)</option>
                                <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Monto Fijo ($)</option>
                            </select>
                        </div>
                        <div>
                            <label for="value" class="block text-sm font-medium mb-1">Valor</label>
                            <input type="number" step="0.01" min="0.01" name="value" id="value" value="{{ old('value', $coupon->value) }}" class="w-full border rounded-md px-3 py-2" required>
                            @error('value')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="min_amount" class="block text-sm font-medium mb-1">Monto Mínimo (opcional)</label>
                            <input type="number" step="0.01" min="0" name="min_amount" id="min_amount" value="{{ old('min_amount', $coupon->min_amount) }}" class="w-full border rounded-md px-3 py-2">
                            @error('min_amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="max_uses" class="block text-sm font-medium mb-1">Usos Máximos (opcional)</label>
                            <input type="number" min="1" name="max_uses" id="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}" class="w-full border rounded-md px-3 py-2">
                            @error('max_uses')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="max_uses_per_user" class="block text-sm font-medium mb-1">Usos por Usuario</label>
                            <input type="number" min="1" name="max_uses_per_user" id="max_uses_per_user" value="{{ old('max_uses_per_user', $coupon->max_uses_per_user ?? 1) }}" class="w-full border rounded-md px-3 py-2">
                            @error('max_uses_per_user')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }} class="rounded">
                                <span class="text-sm font-medium">Activo</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="starts_at" class="block text-sm font-medium mb-1">Válido desde</label>
                            <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at', $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}" class="w-full border rounded-md px-3 py-2">
                            @error('starts_at')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="expires_at" class="block text-sm font-medium mb-1">Válido hasta</label>
                            <input type="datetime-local" name="expires_at" id="expires_at" value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}" class="w-full border rounded-md px-3 py-2">
                            @error('expires_at')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-indigo-700">
                        Actualizar Cupón
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
