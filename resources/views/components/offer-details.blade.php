@props(['offer'])

<div class="w-full" x-data="{ open: false }">
    <!-- Botón para abrir el modal -->
    <button @click="open = true"
        class="px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 border border-blue-300 rounded-lg hover:bg-blue-200 hover:text-blue-800 transition-colors duration-200 sm:px-4 sm:py-2 sm:text-sm">
        <i class="mr-1 fas fa-eye"></i>
        {{ __('store.offer_view_details') }}
    </button>

    <!-- Modal -->
    <div x-show="open" style="display: none;" x-on:keydown.escape.window="open = false"
        class="fixed inset-0 z-50 overflow-y-auto">
        <!-- Overlay -->
        <div class="fixed inset-0 transition-opacity bg-black bg-opacity-50 backdrop-blur-sm"></div>

        <!-- Contenedor del modal -->
        <div class="flex items-center justify-center min-h-full p-3 sm:p-4">
            <div
                class="relative w-full max-w-4xl bg-white rounded-xl shadow-2xl transform transition-all flex flex-col max-h-[95vh] sm:max-h-[90vh]">

                <!-- Header sticky -->
                <div
                    class="sticky top-0 z-10 flex-shrink-0 px-4 py-4 bg-white border-b border-gray-200 rounded-t-xl sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 sm:text-xl">
                                {{ __('store.offer_details_title') }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $offer->name }}
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Botón de estado -->
                            <span
                                class="px-3 py-1 text-xs font-medium rounded-full {{ $offer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $offer->is_active ? __('store.offer_active') : __('store.offer_inactive') }}
                            </span>
                            <button @click="open = false"
                                class="p-2 text-gray-400 transition-colors duration-200 rounded-lg hover:text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Contenido desplazable -->
                <div class="flex-1 overflow-y-auto">
                    <div class="p-4 space-y-6 sm:p-6">
                        <!-- Información General -->
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Columna Izquierda -->
                            <div class="space-y-4">
                                <!-- Información Básica -->
                                <div class="p-4 border border-gray-200 rounded-lg">
                                    <h4 class="mb-3 text-lg font-medium text-gray-900">
                                        <i class="mr-2 text-blue-500 fas fa-info-circle"></i>
                                        {{ __('store.offer_basic_info') }}
                                    </h4>
                                    <div class="space-y-3">
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{ __('store.offer_name')
                                                }}:</span>
                                            <span class="text-sm text-gray-900">{{ $offer->name }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_discount_type') }}:</span>
                                            <span class="text-sm text-gray-900">
                                                {{ $offer->discount_type === 'percentage' ?
                                                __('store.offer_discount_type_percentage') :
                                                __('store.offer_discount_type_fixed') }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_discount_value') }}:</span>
                                            <span class="text-sm font-medium text-blue-600">
                                                {{ $offer->discount_value }}
                                                @if($offer->discount_type === 'percentage') % @else $ @endif
                                            </span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_scope_label') }}:</span>
                                            <span class="text-sm text-gray-900">
                                                @if($offer->scope === 'specific')
                                                {{ __('store.offer_scope_specific') }}
                                                @elseif($offer->scope === 'category')
                                                {{ __('store.offer_scope_category') }}
                                                @else
                                                {{ __('store.offer_scope_all') }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fechas -->
                                <div class="p-4 border border-gray-200 rounded-lg">
                                    <h4 class="mb-3 text-lg font-medium text-gray-900">
                                        <i class="mr-2 text-green-500 fas fa-calendar-alt"></i>
                                        {{ __('store.offer_dates') }}
                                    </h4>
                                    <div class="space-y-3">
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_start_date') }}:</span>
                                            <span class="text-sm text-gray-900">{{ $offer->start_date->format('d/m/Y
                                                H:i') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_end_date') }}:</span>
                                            <span class="text-sm text-gray-900">{{ $offer->end_date->format('d/m/Y H:i')
                                                }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_duration') }}:</span>
                                            <span class="text-sm text-gray-900">{{
                                                $offer->start_date->diffInDays($offer->end_date) }} días</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Columna Derecha -->
                            <div class="space-y-4">
                                <!-- Estado Actual -->
                                <div class="p-4 border border-gray-200 rounded-lg">
                                    <h4 class="mb-3 text-lg font-medium text-gray-900">
                                        <i class="mr-2 text-purple-500 fas fa-chart-line"></i>
                                        {{ __('store.offer_current_status') }}
                                    </h4>
                                    <div class="space-y-3">
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{ __('store.offer_status')
                                                }}:</span>
                                            <span
                                                class="text-sm font-medium {{ $offer->isActive() ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $offer->isActive() ? __('store.offer_status_active') :
                                                __('store.offer_status_inactive') }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_time_remaining') }}:</span>
                                            <span
                                                class="text-sm font-medium {{ $offer->end_date->isPast() ? 'text-red-600' : 'text-green-600' }}">
                                                @if($offer->end_date->isPast())
                                                {{ __('store.offer_expired') }}
                                                @else
                                                {{ $offer->end_date->diffForHumans() }}
                                                @endif
                                            </span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_created_at') }}:</span>
                                            <span class="text-sm text-gray-900">{{ $offer->created_at->format('d/m/Y
                                                H:i') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-medium text-gray-500">{{
                                                __('store.offer_updated_at') }}:</span>
                                            <span class="text-sm text-gray-900">{{ $offer->updated_at->format('d/m/Y
                                                H:i') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Descripción -->
                                @if($offer->description)
                                <div class="p-4 border border-gray-200 rounded-lg">
                                    <h4 class="mb-3 text-lg font-medium text-gray-900">
                                        <i class="mr-2 text-orange-500 fas fa-file-alt"></i>
                                        {{ __('store.offer_description') }}
                                    </h4>
                                    <p class="text-sm text-gray-700">{{ $offer->description }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Aplicaciones de la Oferta -->
                        <div class="p-4 border border-gray-200 rounded-lg">
                            <h4 class="mb-4 text-lg font-medium text-gray-900">
                                <i class="mr-2 text-indigo-500 fas fa-bullseye"></i>
                                {{ __('store.offer_applicables') }}
                            </h4>

                            @if($offer->scope === 'all')
                            <div class="p-4 text-center border-2 border-green-300 border-dashed rounded-lg bg-green-50">
                                <svg class="w-12 h-12 mx-auto text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                                <p class="mt-2 text-green-700 sm:text-lg">
                                    {{ __('store.offer_applies_to_all_products') }}
                                </p>
                            </div>
                            @elseif($offer->scope === 'specific')
                            <div>
                                <h5 class="mb-3 font-medium text-gray-700 text-md">
                                    {{ __('store.offer_products_list') }}
                                    <span
                                        class="px-2 py-1 ml-2 text-xs font-medium text-blue-700 bg-blue-100 rounded-full">
                                        {{ $offer->products->count() }} {{ __('store.offer_selected') }}
                                    </span>
                                </h5>
                                @if($offer->products->count() > 0)
                                <div
                                    class="overflow-y-auto border border-gray-200 divide-y divide-gray-200 rounded-lg max-h-60">
                                    @foreach($offer->products as $product)
                                    <div
                                        class="flex items-center justify-between px-4 py-3 text-sm transition-colors duration-200 hover:bg-gray-50">
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ asset($product->image_url ? '/storage/'.$product->image_url : '/img/logo3.png') }}"
                                                alt="{{ $product->name }}" class="object-cover w-10 h-10 rounded">
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                                <div class="text-xs text-gray-500">SKU: {{ $product->sku }}</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-medium text-gray-900">${{
                                                number_format($product->list_price, 2) }}</div>
                                            <div class="text-xs text-blue-600">
                                                @if($offer->discount_type === 'percentage')
                                                -{{ $offer->discount_value }}%
                                                @else
                                                -${{ number_format($offer->discount_value, 2) }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div
                                    class="py-8 text-center border-2 border-gray-300 border-dashed rounded-lg bg-gray-50">
                                    <p class="text-sm text-gray-500">{{ __('store.offer_no_products_selected') }}</p>
                                </div>
                                @endif
                            </div>
                            @elseif($offer->scope === 'category')
                            <div>
                                <h5 class="mb-3 font-medium text-gray-700 text-md">
                                    {{ __('store.offer_categories_list') }}
                                    <span
                                        class="px-2 py-1 ml-2 text-xs font-medium text-blue-700 bg-blue-100 rounded-full">
                                        {{ $offer->categories->count() }} {{ __('store.offer_selected') }}
                                    </span>
                                </h5>
                                @if($offer->categories->count() > 0)
                                <div
                                    class="overflow-y-auto border border-gray-200 divide-y divide-gray-200 rounded-lg max-h-60">
                                    @foreach($offer->categories as $category)
                                    <div
                                        class="flex items-center justify-between px-4 py-3 text-sm transition-colors duration-200 hover:bg-gray-50">
                                        <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $category->product_stock_count ?? 0 }} {{
                                            __('store.offer_products_count') }}
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div
                                    class="py-8 text-center border-2 border-gray-300 border-dashed rounded-lg bg-gray-50">
                                    <p class="text-sm text-gray-500">{{ __('store.offer_no_categories_selected') }}</p>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Footer sticky -->
                <div
                    class="sticky bottom-0 z-10 flex-shrink-0 px-4 py-4 border-t border-gray-200 bg-gray-50 rounded-b-xl">
                    <div class="flex justify-end">
                        <button @click="open = false"
                            class="px-6 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 sm:text-base">
                            {{ __('store.offer_close') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>