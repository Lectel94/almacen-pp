<div>
    <div class="flex justify-end mb-4">
        <button wire:click="openModal"
            class="px-4 py-2 font-semibold text-white bg-green-600 rounded hover:bg-green-700">
            + {{ __('store.crear') }}
        </button>
    </div>

    {{-- MODAL --}}
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-60" style="display: none;">

        {{-- CONTENEDOR CENTRADO --}}
        <div class="flex items-start justify-center min-h-screen px-2 py-6 sm:px-4 lg:px-8">

            {{-- CAJA DEL MODAL --}}
            <div class="w-full max-w-4xl bg-white shadow-2xl rounded-xl md:max-w-5xl lg:max-w-6xl xl:max-w-7xl">

                {{-- HEADER FIJO --}}
                <div
                    class="flex items-center justify-between px-6 py-4 border-b bg-gradient-to-r from-green-50 to-emerald-50 rounded-t-xl">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 bg-green-600 rounded-full">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">{{ __('store.crear') }}</h2>
                            <p class="text-xs text-gray-500">Complete los campos obligatorios (*)</p>
                        </div>
                    </div>
                    <button type="button" wire:click="closeModal"
                        class="p-2 text-gray-500 transition-colors rounded-lg hover:bg-gray-200 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- BODY SCROLLEABLE --}}
                <form wire:submit.prevent="createProduct">
                    <div class="px-6 py-5 space-y-6 overflow-y-auto max-h-[calc(100vh-14rem)]">

                        {{-- ═══════════════════════════════════════════════════════ --}}
                        {{-- SECCIÓN 1: INFORMACIÓN BÁSICA --}}
                        {{-- ═══════════════════════════════════════════════════════ --}}
                        <section>
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-blue-500 rounded-full">1</span>
                                <h3 class="text-sm font-bold tracking-wide text-gray-700 uppercase">Información Básica
                                </h3>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                {{-- Columna 1-2: Nombre + Descripción --}}
                                <div class="space-y-4 md:col-span-2">
                                    <div>
                                        <label class="block mb-1 text-sm font-semibold text-gray-700">
                                            {{ __('store.name') }} <span class="text-red-500">*</span>
                                        </label>
                                        <input wire:model.blur="name" type="text"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Ej: Jamón Vicky 40 lb" autofocus />
                                        @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-semibold text-gray-700">
                                            {{ __('store.description') }}
                                        </label>
                                        <textarea wire:model.blur="description" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Descripción opcional del producto"></textarea>
                                        @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Columna 3: Imagen --}}
                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        {{ __('store.imagen') }}
                                    </label>
                                    <div
                                        class="flex flex-col items-center justify-center p-4 transition-colors border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400">
                                        <svg class="w-10 h-10 mb-2 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <input wire:model="image_url" type="file" accept="image/*"
                                            class="w-full text-xs text-gray-600" />
                                        <p class="mt-2 text-xs text-center text-gray-400">JPG, PNG o WEBP · Máx 2 MB</p>
                                    </div>
                                    <div class="w-full h-1 mt-2 overflow-hidden bg-gray-200 rounded-full" wire:loading
                                        wire:target="image_url">
                                        <div class="h-1 bg-blue-500 animate-progress" style="width: 100%;"></div>
                                    </div>
                                    @error('image_url') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- ═══════════════════════════════════════════════════════ --}}
                        {{-- SECCIÓN 2: CLASIFICACIÓN --}}
                        {{-- ═══════════════════════════════════════════════════════ --}}
                        <section>
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-purple-500 rounded-full">2</span>
                                <h3 class="text-sm font-bold tracking-wide text-gray-700 uppercase">Clasificación</h3>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        {{ __('store.category') }} <span class="text-red-500">*</span>
                                    </label>
                                    <select wire:model.blur="category_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                        <option value="">{{ __('store.seleccione') }}</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        {{ __('store.warehouse') }}
                                    </label>
                                    <select wire:model="warehouse_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                        <option value="">{{ __('store.seleccione') }}</option>
                                        @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        {{ __('store.variant') }}
                                    </label>
                                    <select wire:model="variant_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                        <option value="">{{ __('store.seleccione') }}</option>
                                        @foreach($variants as $variant)
                                        <option value="{{ $variant->id }}">{{ $variant->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('variant_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        {{ __('store.vendor') }}
                                    </label>
                                    <select wire:model="vendor_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                        <option value="">{{ __('store.seleccione') }}</option>
                                        @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('vendor_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">SKU</label>
                                    <input wire:model.blur="sku" type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                        placeholder="Opcional" />
                                    @error('sku') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">Barcode</label>
                                    <input wire:model.blur="barcode" id="barcode-input" type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                        placeholder="Opcional" />
                                    @error('barcode') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </section>

                        {{-- ═══════════════════════════════════════════════════════ --}}
                        {{-- SECCIÓN 3: INVENTARIO --}}
                        {{-- ═══════════════════════════════════════════════════════ --}}
                        <section>
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-orange-500 rounded-full">3</span>
                                <h3 class="text-sm font-bold tracking-wide text-gray-700 uppercase">Inventario</h3>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        Stock inicial <span class="text-red-500">*</span>
                                    </label>
                                    <input wire:model.blur="stock" type="number" min="0" step="1"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                        placeholder="0" />
                                    @error('stock') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                                        {{ __('store.alert_stock') }}
                                    </label>
                                    <input wire:model.blur="min_stock" type="number" min="0" step="1"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                        placeholder="10 (por defecto)" />
                                    <p class="mt-1 text-xs text-gray-500">Stock mínimo para alertas</p>
                                    @error('min_stock') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- ═══════════════════════════════════════════════════════ --}}
                        {{-- SECCIÓN 4: PRECIOS (DESTACADA) --}}
                        {{-- ═══════════════════════════════════════════════════════ --}}
                        <section
                            class="relative p-5 border-2 border-indigo-300 rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50">
                            <div class="flex items-center gap-2 mb-4">
                                <span
                                    class="flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-indigo-600 rounded-full">4</span>
                                <h3 class="text-sm font-bold tracking-wide text-indigo-900 uppercase">💰 Precios</h3>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                {{-- COSTO --}}
                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-indigo-900">
                                        Costo unitario <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute font-bold text-indigo-600 transform -translate-y-1/2 left-3 top-1/2">$</span>
                                        <input wire:model.live.debounce.400ms="cost_unit" type="number" step="0.01"
                                            min="0.01"
                                            class="w-full py-2 pr-3 text-lg font-bold border-2 border-indigo-400 rounded-lg pl-7 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-600"
                                            placeholder="0.00" />
                                    </div>
                                    @error('cost_unit') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- MARGEN --}}
                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-indigo-900">
                                        Margen de ganancia <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input wire:model.live.debounce.400ms="margin" type="number" step="0.01" min="0"
                                            max="99"
                                            class="w-full py-2 pl-3 pr-8 text-lg font-bold border-2 border-indigo-400 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-600" />
                                        <span
                                            class="absolute font-bold text-indigo-600 transform -translate-y-1/2 right-3 top-1/2">%</span>
                                    </div>
                                    <p class="mt-1 text-xs text-indigo-600">Por defecto 15%</p>
                                    @error('margin') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                {{-- PRECIO CALCULADO --}}
                                <div>
                                    <label class="block mb-1 text-sm font-semibold text-indigo-900">
                                        Precio de venta
                                        <span class="text-xs font-normal text-indigo-600">(auto)</span>
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute font-bold text-green-700 transform -translate-y-1/2 left-3 top-1/2">$</span>
                                        <input wire:model="list_price" type="number" readonly
                                            class="w-full py-2 pr-3 text-lg font-bold text-green-800 bg-green-100 border-2 border-green-400 rounded-lg cursor-not-allowed pl-7" />
                                    </div>
                                    <p class="mt-1 text-xs text-indigo-600">Fórmula: costo / (1 - margen/100)</p>
                                    @error('list_price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- RESUMEN VISUAL --}}
                            @if($cost_unit > 0 && $margin >= 0 && $margin < 100) <div
                                class="grid grid-cols-1 gap-3 mt-5 md:grid-cols-2">
                                {{-- Por unidad --}}
                                <div class="p-3 bg-white border border-indigo-200 rounded-lg">
                                    <h4 class="mb-2 text-xs font-bold text-indigo-800 uppercase">📊 Por Unidad</h4>
                                    <div class="space-y-1 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Costo:</span>
                                            <strong>${{ number_format($cost_unit, 2) }}</strong>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Margen:</span>
                                            <strong class="text-blue-700">{{ number_format($margin, 2) }}%</strong>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Ganancia:</span>
                                            <strong class="text-green-700">${{ number_format($list_price - $cost_unit,
                                                2) }}</strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- Con stock --}}
                                @if($stock > 0)
                                <div class="p-3 bg-white border border-green-200 rounded-lg">
                                    <h4 class="mb-2 text-xs font-bold text-green-800 uppercase">
                                        📦 Con stock de {{ number_format($stock) }} ud.
                                    </h4>
                                    <div class="space-y-1 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Valor inventario:</span>
                                            <strong>${{ number_format($stock * $cost_unit, 2) }}</strong>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Ingreso potencial:</span>
                                            <strong class="text-blue-700">${{ number_format($stock * $list_price, 2)
                                                }}</strong>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Ganancia potencial:</span>
                                            <strong class="text-green-700">${{ number_format($stock * ($list_price -
                                                $cost_unit), 2) }}</strong>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="flex items-center p-3 bg-white border border-gray-200 rounded-lg">
                                    <p class="text-xs text-gray-500">Ingresa un stock para ver proyecciones de
                                        inventario</p>
                                </div>
                                @endif
                    </div>
                    @elseif($cost_unit <= 0) <div
                        class="flex items-start gap-2 p-3 mt-4 bg-white border border-yellow-300 rounded-lg">
                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-xs text-yellow-800">
                            <strong>Ingresa el costo unitario</strong> para calcular el precio automáticamente.
                        </p>
            </div>
            @endif
            </section>

            {{-- ═══════════════════════════════════════════════════════ --}}
            {{-- SECCIÓN 5: ESTADO --}}
            {{-- ═══════════════════════════════════════════════════════ --}}
            <section>
                <label
                    class="flex items-center gap-3 p-3 transition-colors border border-gray-200 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <input wire:model="active" type="checkbox"
                        class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500" />
                    <div>
                        <span class="font-semibold text-gray-800">{{ __('store.active') }}</span>
                        <p class="text-xs text-gray-500">Los productos inactivos no se muestran en la tienda</p>
                    </div>
                </label>
            </section>
        </div>

        {{-- FOOTER FIJO CON BOTONES --}}
        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t bg-gray-50 rounded-b-xl">
            <button type="button" wire:click="closeModal"
                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                {{ __('store.btn_cancelar') }}
            </button>
            <button type="submit" wire:loading.attr="disabled" wire:target="createProduct, image_url"
                class="px-6 py-2.5 text-sm font-semibold text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:opacity-50 transition-colors shadow-md">
                <span wire:loading.remove wire:target="createProduct" class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('store.btn_guardar') }}
                </span>
                <span wire:loading wire:target="createProduct" class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    Guardando...
                </span>
            </button>
        </div>
        </form>
    </div>
</div>
</div>
</div>
<script>
    window.addEventListener('focus-barcode', event => {
        setTimeout(() => {
            document.getElementById('barcode-input').focus();
        }, 300); // Pequeño delay para esperar a que el modal se renderice
    });
</script>