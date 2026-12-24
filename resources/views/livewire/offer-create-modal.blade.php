<div>
    <!-- Botón para abrir modal -->
    <div class="flex justify-end mb-4">
        <button wire:click="openModal"
            class="px-4 py-2 text-sm font-medium text-white transition-colors duration-200 bg-gray-600 rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 sm:text-base">
            {{ __('store.offer_new_button') }}
        </button>
    </div>

    <!-- Modal -->
    @if($isOpen)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:key="create-modal">
        <!-- Overlay con backdrop blur para mejor contraste -->
        <div class="fixed inset-0 transition-opacity bg-black bg-opacity-50 backdrop-blur-sm"></div>

        <!-- Contenedor principal responsive -->
        <div class="flex items-center justify-center min-h-full p-3 sm:p-4">
            <!-- Panel del modal -->
            <div
                class="relative w-full max-w-2xl bg-white rounded-xl shadow-2xl transform transition-all flex flex-col max-h-[95vh] sm:max-h-[90vh]">

                <!-- Header sticky -->
                <div
                    class="sticky top-0 z-10 flex-shrink-0 px-4 py-4 bg-white border-b border-gray-200 rounded-t-xl sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 sm:text-xl">
                                {{ __('store.offer_create_title') }}
                            </h3>
                            <p class="hidden mt-1 text-sm text-gray-500 sm:block">
                                {{ __('store.offer_create_subtitle') }}
                            </p>
                        </div>
                        <button wire:click="closeModal"
                            class="p-2 text-gray-400 transition-colors duration-200 rounded-lg hover:text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Contenido desplazable -->
                <div class="flex-1 overflow-y-auto">
                    <form wire:submit.prevent="save">
                        <div class="p-4 space-y-6 sm:p-6">
                            <!-- Información Básica -->
                            <div class="space-y-6">
                                <!-- Nombre -->
                                <div>
                                    <label for="name" class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                        {{ __('store.offer_name') }} *
                                    </label>
                                    <input type="text" wire:model="name" id="name"
                                        class="w-full px-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 sm:text-base @error('name') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                        placeholder="{{ __('store.offer_name_placeholder') }}">
                                    @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Descripción -->
                                <div>
                                    <label for="description"
                                        class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                        {{ __('store.offer_description') }}
                                    </label>
                                    <textarea wire:model="description" id="description" rows="3"
                                        class="block w-full px-3 py-3 text-sm transition-colors duration-200 border border-gray-300 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-base"
                                        placeholder="{{ __('store.offer_description_placeholder') }}"></textarea>
                                </div>

                                <!-- Grid responsive para campos relacionados -->
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                                    <!-- Tipo de Descuento -->
                                    <div>
                                        <label for="discount_type"
                                            class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                            {{ __('store.offer_discount_type') }} *
                                        </label>
                                        <select wire:model="discount_type" id="discount_type"
                                            class="w-full px-3 py-3 text-sm transition-colors duration-200 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-base">
                                            <option value="percentage">{{ __('store.offer_discount_type_percentage') }}
                                            </option>
                                            <option value="fixed">{{ __('store.offer_discount_type_fixed') }}</option>
                                        </select>
                                    </div>

                                    <!-- Valor del Descuento -->
                                    <div>
                                        <label for="discount_value"
                                            class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                            {{ __('store.offer_discount_value') }} *
                                            <span class="block mt-1 text-xs text-gray-500 sm:inline sm:ml-2">
                                                @if($discount_type === 'percentage')
                                                {{ __('store.offer_percentage_range') }}
                                                @else
                                                {{ __('store.offer_fixed_amount') }}
                                                @endif
                                            </span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" wire:model="discount_value" id="discount_value"
                                                step="0.01" min="0" @if($discount_type==='percentage' ) max="100" @endif
                                                class="w-full px-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 pr-10 sm:text-base @error('discount_value') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                                placeholder="0.00">
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">
                                                    @if($discount_type === 'percentage') % @else $ @endif
                                                </span>
                                            </div>
                                        </div>
                                        @error('discount_value')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Grid responsive para fechas -->
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                                    <!-- Fecha de Inicio -->
                                    <div>
                                        <label for="start_date"
                                            class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                            {{ __('store.offer_start_date') }} *
                                        </label>
                                        <input type="datetime-local" wire:model="start_date" id="start_date"
                                            class="w-full px-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 sm:text-base @error('start_date') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                                        @error('start_date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Fecha de Fin -->
                                    <div>
                                        <label for="end_date"
                                            class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                            {{ __('store.offer_end_date') }} *
                                        </label>
                                        <input type="datetime-local" wire:model="end_date" id="end_date"
                                            class="w-full px-3 py-3 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 sm:text-base @error('end_date') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                                        @error('end_date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Grid responsive para alcance y estado -->
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                                    <!-- Alcance -->
                                    <div>
                                        <label for="scope"
                                            class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                            {{ __('store.offer_scope_label') }} *
                                        </label>
                                        <select wire:model="scope" id="scope"
                                            class="w-full px-3 py-3 text-sm transition-colors duration-200 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-base">
                                            <option value="specific">{{ __('store.offer_scope_specific') }}</option>
                                            <option value="category">{{ __('store.offer_scope_category') }}</option>
                                            <option value="all">{{ __('store.offer_scope_all') }}</option>
                                        </select>
                                    </div>

                                    <!-- Estado Activo -->
                                    <div class="flex items-center justify-start sm:justify-end">
                                        <div class="flex items-center h-14">
                                            <div class="flex items-center">
                                                <input wire:model="is_active" id="is_active" type="checkbox"
                                                    class="w-5 h-5 text-blue-600 transition-colors duration-200 border-gray-300 rounded focus:ring-blue-500">
                                                <label for="is_active"
                                                    class="block ml-3 text-sm text-gray-900 sm:text-base">
                                                    {{ __('store.offer_is_active') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sección Dinámica Basada en el Alcance -->
                            @if($scope === 'specific')
                            <!-- Selección de Productos -->
                            <div class="pt-6 border-t border-gray-200">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-lg font-medium text-gray-900">
                                        {{ __('store.offer_selected_products') }}
                                    </h4>
                                    <span class="px-3 py-1 text-sm font-medium text-blue-700 bg-blue-100 rounded-full">
                                        {{ count($selectedProducts) }} {{ __('store.offer_selected') }}
                                    </span>
                                </div>

                                <!-- Búsqueda de Productos -->
                                <div class="mb-4">
                                    <label for="productSearch"
                                        class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                        {{ __('store.offer_search_products') }}
                                    </label>
                                    <input type="text" wire:model.live="productSearch" id="productSearch"
                                        placeholder="{{ __('store.offer_search_products_placeholder') }}"
                                        class="w-full px-3 py-3 text-sm transition-colors duration-200 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-base">

                                    <!-- Resultados de búsqueda -->
                                    @if(count($availableProducts) > 0)
                                    <div
                                        class="mt-2 overflow-y-auto border border-gray-200 rounded-lg shadow-sm max-h-40">
                                        @foreach($availableProducts as $product)
                                        <div wire:click="addProduct({{ $product->id }})"
                                            class="px-4 py-3 text-sm transition-colors duration-200 border-b border-gray-100 cursor-pointer hover:bg-blue-50 last:border-b-0 sm:text-base">
                                            <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                            <div class="text-xs text-gray-500 sm:text-sm">
                                                SKU: {{ $product->sku }} - ${{ number_format($product->list_price, 2) }}
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @elseif(strlen($productSearch) >= 2)
                                    <div
                                        class="px-4 py-3 mt-2 text-sm text-gray-500 rounded-lg bg-gray-50 sm:text-base">
                                        {{ __('store.offer_no_products_found') }}
                                    </div>
                                    @endif
                                </div>

                                <!-- Productos Seleccionados -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                        {{ __('store.offer_products_list') }}
                                    </label>
                                    @if(count($selectedProductsData) > 0)
                                    <div
                                        class="overflow-y-auto border border-gray-200 divide-y divide-gray-200 rounded-lg shadow-sm max-h-48">
                                        @foreach($selectedProductsData as $index => $product)
                                        <div
                                            class="flex items-center justify-between px-4 py-3 text-sm transition-colors duration-200 hover:bg-gray-50 sm:text-base">
                                            <div class="flex-1 min-w-0">
                                                <div class="font-medium text-gray-900 truncate">{{ $product->name }}
                                                </div>
                                                <div class="text-xs text-gray-500 sm:text-sm">
                                                    ${{ number_format($product->list_price, 2) }}
                                                </div>
                                            </div>
                                            <button type="button" wire:click="removeProduct({{ $index }})"
                                                class="flex-shrink-0 p-2 text-red-600 transition-colors duration-200 rounded-lg hover:text-red-800 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                title="{{ __('store.offer_remove') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <div
                                        class="py-8 text-center border-2 border-gray-300 border-dashed rounded-lg bg-gray-50">
                                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4">
                                            </path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500 sm:text-base">
                                            {{ __('store.offer_no_products_selected') }}
                                        </p>
                                        <p class="text-xs text-gray-400 sm:text-sm">
                                            {{ __('store.offer_select_products_instruction') }}
                                        </p>
                                    </div>
                                    @endif
                                    @error('selectedProducts')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            @elseif($scope === 'category')
                            <!-- Selección de Categorías -->
                            <div class="pt-6 border-t border-gray-200">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-lg font-medium text-gray-900">
                                        {{ __('store.offer_selected_categories') }}
                                    </h4>
                                    <span class="px-3 py-1 text-sm font-medium text-blue-700 bg-blue-100 rounded-full">
                                        {{ count($selectedCategories) }} {{ __('store.offer_selected') }}
                                    </span>
                                </div>

                                <!-- Búsqueda de Categorías -->
                                <div class="mb-4">
                                    <label for="categorySearch"
                                        class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                        {{ __('store.offer_search_categories') }}
                                    </label>
                                    <input type="text" wire:model.live="categorySearch" id="categorySearch"
                                        placeholder="{{ __('store.offer_search_categories_placeholder') }}"
                                        class="w-full px-3 py-3 text-sm transition-colors duration-200 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-base">

                                    <!-- Resultados de búsqueda -->
                                    @if(count($availableCategories) > 0)
                                    <div
                                        class="mt-2 overflow-y-auto border border-gray-200 rounded-lg shadow-sm max-h-40">
                                        @foreach($availableCategories as $category)
                                        <div wire:click="addCategory({{ $category->id }})"
                                            class="px-4 py-3 text-sm transition-colors duration-200 border-b border-gray-100 cursor-pointer hover:bg-blue-50 last:border-b-0 sm:text-base">
                                            <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @elseif(strlen($categorySearch) >= 2)
                                    <div
                                        class="px-4 py-3 mt-2 text-sm text-gray-500 rounded-lg bg-gray-50 sm:text-base">
                                        {{ __('store.offer_no_categories_found') }}
                                    </div>
                                    @endif
                                </div>

                                <!-- Categorías Seleccionadas -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-700 sm:text-base">
                                        {{ __('store.offer_categories_list') }}
                                    </label>
                                    @if(count($selectedCategoriesData) > 0)
                                    <div
                                        class="overflow-y-auto border border-gray-200 divide-y divide-gray-200 rounded-lg shadow-sm max-h-48">
                                        @foreach($selectedCategoriesData as $index => $category)
                                        <div
                                            class="flex items-center justify-between px-4 py-3 text-sm transition-colors duration-200 hover:bg-gray-50 sm:text-base">
                                            <span class="font-medium text-gray-900">{{ $category->name }}</span>
                                            <button type="button" wire:click="removeCategory({{ $index }})"
                                                class="flex-shrink-0 p-2 text-red-600 transition-colors duration-200 rounded-lg hover:text-red-800 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                title="{{ __('store.offer_remove') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <div
                                        class="py-8 text-center border-2 border-gray-300 border-dashed rounded-lg bg-gray-50">
                                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                            </path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500 sm:text-base">
                                            {{ __('store.offer_no_categories_selected') }}
                                        </p>
                                        <p class="text-xs text-gray-400 sm:text-sm">
                                            {{ __('store.offer_select_categories_instruction') }}
                                        </p>
                                    </div>
                                    @endif
                                    @error('selectedCategories')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            @else
                            <!-- Alcance: Todos los Productos -->
                            <div class="pt-6 border-t border-gray-200">
                                <div class="p-6 text-center border border-blue-200 rounded-xl bg-blue-50">
                                    <svg class="w-16 h-16 mx-auto text-blue-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                    <h4 class="mt-4 text-lg font-medium text-blue-800 sm:text-xl">
                                        {{ __('store.offer_scope_all_info_title') }}
                                    </h4>
                                    <p class="mt-2 text-blue-700 sm:text-lg">
                                        {{ __('store.offer_all_products_info') }}
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Espacio para evitar que el footer tape contenido -->
                        <div class="h-6 sm:h-4"></div>

                        <!-- Footer sticky -->
                        <div
                            class="sticky bottom-0 z-10 flex-shrink-0 px-4 py-4 border-t border-gray-200 bg-gray-50 rounded-b-xl sm:px-6">
                            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end sm:items-center sm:gap-4">
                                <button type="button" wire:click="closeModal" wire:loading.attr="disabled"
                                    class="order-2 w-full px-6 py-3 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 sm:order-1 sm:w-auto sm:text-base">
                                    {{ __('store.offer_cancel') }}
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="order-1 w-full px-6 py-3 text-sm font-medium text-white transition-colors duration-200 bg-blue-600 border border-transparent rounded-lg shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed sm:order-2 sm:w-auto sm:text-base">
                                    <span class="flex items-center justify-center">
                                        <span wire:loading.remove>
                                            {{ __('store.offer_save') }}
                                        </span>
                                        <span wire:loading class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 -ml-1 text-white animate-spin" fill="none"
                                                viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                            {{ __('store.offer_creating') }}
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>