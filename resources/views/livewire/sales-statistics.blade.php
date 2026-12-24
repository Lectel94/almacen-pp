<div>

    <!-- Sección de inventario -->
    <div class="mb-6">
        <div class="p-6 bg-white rounded-lg shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span
                        class="inline-flex items-center justify-center w-8 h-8 text-indigo-700 bg-indigo-100 rounded-full">
                        <i class="fas fa-box"></i>
                    </span>
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('store.inventory') }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-gray-500">{{ __('store.period') }}:</span>

                    <button wire:click="setInventoryPeriod('all')" wire:loading.attr="disabled"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'all' && !$showInventoryCustomRange ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ __('store.general') }}
                    </button>

                    <button wire:click="toggleInventoryCustomRange" wire:loading.attr="disabled"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $showInventoryCustomRange ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        📅 {{ __('store.date') }}
                    </button>

                    <button wire:click="refreshInventoryCache" wire:loading.attr="disabled"
                        class="px-2 py-1 text-xs text-gray-600 bg-gray-100 rounded hover:bg-gray-200"
                        title="{{ __('store.recalculate_inventory') }}">
                        🔄
                    </button>

                    <div wire:loading
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache"
                        class="inline-block w-4 h-4 ml-1 border-2 border-indigo-600 rounded-full border-t-transparent animate-spin">
                    </div>
                </div>
            </div>

            @if($showInventoryCustomRange)
            <div class="flex flex-wrap items-end gap-2 pt-3 mt-3 border-t">
                <div>
                    <label class="text-xs text-gray-600">{{ __('store.stock_as_of_date') }}:</label>
                    <input type="date" wire:model="inventoryDate" class="p-1 text-sm border rounded"
                        wire:loading.attr="disabled">
                </div>
                <button wire:click="applyInventoryCustomRange"
                    class="px-3 py-1 text-sm text-white bg-green-600 rounded hover:bg-green-700"
                    wire:loading.attr="disabled">
                    {{ __('store.view_historical_stock') }}
                </button>
                <button wire:click="toggleInventoryCustomRange"
                    class="px-3 py-1 text-sm text-gray-600 bg-gray-100 rounded hover:bg-gray-200"
                    wire:loading.attr="disabled">
                    {{ __('store.cancel') }}
                </button>

                <div wire:loading wire:target="applyInventoryCustomRange"
                    class="inline-block w-4 h-4 ml-1 border-2 border-green-600 rounded-full border-t-transparent animate-spin">
                </div>
            </div>
            @endif

            <div class="flex flex-wrap items-center justify-between mt-2">
                <div class="text-xs text-gray-500">
                    @if($inventoryDate && $inventoryPeriod === 'custom')
                    📊 {{ __('store.historical_inventory_as_of') }}:
                    <strong>{{ \Carbon\Carbon::parse($inventoryDate)->format('d/m/Y') }}</strong>
                    @else
                    📊 {{ __('store.current_inventory') }}
                    @endif
                </div>

                @if(isset($calculationInfo['execution_time']))
                <div class="text-xs text-gray-400">
                    ⏱ {{ $calculationInfo['execution_time'] }}s
                    | {{ __('store.products') }}: {{ $calculationInfo['products_processed'] ?? 0 }}
                    @if(isset($calculationInfo['mode']) && $calculationInfo['mode'] === 'historical')
                    | 📅 {{ __('store.historical') }}
                    @endif
                </div>
                @endif
            </div>

            <button wire:click="auditCostAnomalies"
                class="px-3 py-1 mt-3 text-xs text-white bg-red-600 rounded hover:bg-red-700">
                🔍 Auditar Costos
            </button>

            <br><br>

            <!-- Tarjetas de inventario -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-5">
                {{-- Total Costo --}}
                <div class="p-4 text-center border border-blue-100 rounded-lg bg-blue-50">
                    <h3 class="text-sm font-medium text-blue-700">{{ __('store.total_cost') }}</h3>
                    <div wire:loading.remove
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <p class="text-2xl font-bold text-blue-800">${{ number_format($inventoryValue, 2) }}</p>
                    </div>
                    <div wire:loading
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <div class="flex justify-center py-2">
                            <div
                                class="w-8 h-8 border-4 border-blue-600 rounded-full border-t-transparent animate-spin">
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('store.total_cost_desc') }}</p>
                </div>

                {{-- Stock total --}}
                <div class="p-4 text-center border border-green-100 rounded-lg bg-green-50">
                    <h3 class="text-sm font-medium text-green-700">{{ __('store.total_stock') }}</h3>
                    <div wire:loading.remove
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <p class="text-2xl font-bold text-green-700">{{ number_format($totalStock) }}</p>
                    </div>
                    <div wire:loading
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <div class="flex justify-center py-2">
                            <div
                                class="w-8 h-8 border-4 border-green-600 rounded-full border-t-transparent animate-spin">
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('store.total_stock_desc') }}</p>
                </div>

                {{-- Stock activo --}}
                <div class="p-4 text-center border border-teal-100 rounded-lg bg-teal-50">
                    <h3 class="text-sm font-medium text-teal-700">{{ __('store.active_stock') }}</h3>
                    <div wire:loading.remove
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <p class="text-2xl font-bold text-teal-700">{{ number_format($stockTotalActive) }}</p>
                    </div>
                    <div wire:loading
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <div class="flex justify-center py-2">
                            <div
                                class="w-8 h-8 border-4 border-teal-600 rounded-full border-t-transparent animate-spin">
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('store.active_stock_desc') }}</p>
                </div>

                {{-- Productos totales --}}
                <div class="p-4 text-center border border-red-100 rounded-lg bg-red-50">
                    <h3 class="text-sm font-medium text-red-700">{{ __('store.total_products') }}</h3>
                    <div wire:loading.remove
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <p class="text-2xl font-bold text-red-700">{{ $totalProducts }}</p>
                    </div>
                    <div wire:loading
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <div class="flex justify-center py-2">
                            <div class="w-8 h-8 border-4 border-red-600 rounded-full border-t-transparent animate-spin">
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('store.total_products_desc') }}</p>
                </div>

                {{-- Productos activos --}}
                <div class="p-4 text-center border border-yellow-100 rounded-lg bg-yellow-50">
                    <h3 class="text-sm font-medium text-yellow-700">{{ __('store.active_products') }}</h3>
                    <div wire:loading.remove
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <p class="text-2xl font-bold text-yellow-700">{{ $totalActiveProducts }}</p>
                    </div>
                    <div wire:loading
                        wire:target="setInventoryPeriod, applyInventoryCustomRange, toggleInventoryCustomRange, refreshInventoryCache">
                        <div class="flex justify-center py-2">
                            <div
                                class="w-8 h-8 border-4 border-yellow-600 rounded-full border-t-transparent animate-spin">
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">{{ __('store.active_products_desc') }}</p>
                </div>
            </div>
        </div>
    </div>

    <br>

    <!-- Filtros + Resumen -->
    <div class="p-6 bg-white rounded-lg shadow">
        <div class="grid grid-cols-1 gap-6 mb-6">

            {{-- ─── PRESETS DE RANGO DE FECHAS ─── --}}
            <div class="p-3 border border-gray-200 rounded bg-gray-50">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-700">
                        📅 {{ __('Rango rápido') }}:
                    </span>

                    <button wire:click="setDateRange('7d')" wire:loading.attr="disabled"
                        wire:target="setDateRange, loadStats"
                        class="px-3 py-1 text-xs rounded transition-colors
                            {{ $dateRange === '7d' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                        Últimos 7 días
                    </button>

                    <button wire:click="setDateRange('30d')" wire:loading.attr="disabled"
                        wire:target="setDateRange, loadStats"
                        class="px-3 py-1 text-xs rounded transition-colors
                            {{ $dateRange === '30d' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                        Últimos 30 días
                    </button>

                    <button wire:click="setDateRange('month')" wire:loading.attr="disabled"
                        wire:target="setDateRange, loadStats"
                        class="px-3 py-1 text-xs rounded transition-colors
                            {{ $dateRange === 'month' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                        Este mes
                    </button>

                    <button wire:click="setDateRange('year')" wire:loading.attr="disabled"
                        wire:target="setDateRange, loadStats"
                        class="px-3 py-1 text-xs rounded transition-colors
                            {{ $dateRange === 'year' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                        Este año
                    </button>

                    <button wire:click="setDateRange('all')" wire:loading.attr="disabled"
                        wire:target="setDateRange, loadStats"
                        class="px-3 py-1 text-xs rounded transition-colors font-medium
                            {{ $dateRange === 'all' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 border border-emerald-300 hover:bg-emerald-100' }}"
                        title="Carga todas las estadísticas desde {{ \Carbon\Carbon::parse(\App\Livewire\SalesStatistics::HISTORY_START)->format('d/m/Y') }} (puede tardar un poco más)">
                        🗂 Histórico completo
                    </button>

                    <div wire:loading wire:target="setDateRange, loadStats"
                        class="inline-block w-4 h-4 ml-2 border-2 border-indigo-600 rounded-full border-t-transparent animate-spin">
                    </div>

                    @if($dateRange === 'custom')
                    <span class="px-2 py-1 text-xs text-yellow-800 bg-yellow-100 border border-yellow-300 rounded">
                        Rango personalizado
                    </span>
                    @endif
                </div>

                @if($dateRange === 'all')
                <div class="mt-2 text-xs text-emerald-700">
                    ℹ️ Mostrando el histórico completo desde
                    <strong>{{ \Carbon\Carbon::parse(\App\Livewire\SalesStatistics::HISTORY_START)->format('d/m/Y')
                        }}</strong>.
                    Si la carga es lenta, considera usar un rango más corto.
                </div>
                @endif
            </div>

            {{-- ─── FECHAS + FILTROS ─── --}}
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
                    <div>
                        <label class="block mb-1 text-sm font-medium">{{ __('store.start_date') }}</label>
                        <input type="date" wire:model="startDate" class="w-full p-2 border rounded">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">{{ __('store.end_date') }}</label>
                        <input type="date" wire:model="endDate" class="w-full p-2 border rounded">
                    </div>
                    <div class="mb-4" wire:ignore>
                        <label for="customerIds" class="block mb-2 text-sm font-medium text-gray-700">
                            {{ __('store.customer') }}
                        </label>
                        <select id="customerIds" multiple wire:model="customerIds">
                            @foreach($customers as $customer)
                            <option value="{{ $customer['id'] }}">{{ $customer['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div wire:ignore>
                        <label class="block text-sm font-medium text-gray-700">{{ __('store.filter_by_product')
                            }}</label>
                        <select id="productsIds" multiple wire:model="productIds"
                            class="block w-full mt-1 border-gray-300 rounded-md">
                            @foreach($products as $product)
                            <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button wire:click="loadStats"
                            class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700"
                            wire:loading.attr="disabled" wire:target="loadStats">
                            <div wire:loading.remove wire:target="loadStats">
                                <div class="flex items-center justify-center space-x-2">
                                    <i class="fa fa-filter"></i>
                                    <span>{{ __('store.filter') }}</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="loadStats">
                                <div class="flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <br><br>

            <!-- Resumen Estadístico -->
            {{-- ... el bloque de resumen queda IDÉNTICO al del mensaje anterior ... --}}
            <!-- Resumen -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div class="p-4 text-center border border-blue-100 rounded bg-blue-50">
                    <h3 class="text-sm font-medium">{{ __('store.total_sales') }}</h3>
                    <p class="text-2xl font-bold text-blue-800">${{ number_format($stats['total_sales'], 2) }}</p>
                </div>
                <div class="p-4 text-center border border-green-100 rounded bg-green-50">
                    <h3 class="text-sm font-medium">{{ __('store.total_orders') }}</h3>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="p-4 text-center border border-yellow-100 rounded bg-yellow-50">
                    <h3 class="text-sm font-medium">{{ __('store.avg_order') }}</h3>
                    <p class="text-2xl font-bold text-yellow-700">${{ number_format($stats['avg_order'], 2) }}</p>
                </div>
                <div class="p-4 text-center border border-red-100 rounded bg-red-50">
                    <h3 class="text-sm font-medium">{{ __('store.products_sold') }}</h3>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($stats['total_products_sold']) }}</p>
                    <p class="text-sm text-gray-500">{{ __('store.total_units') }}</p>
                </div>
                <div class="p-4 text-center border border-purple-100 rounded bg-purple-50">
                    <h3 class="text-sm font-medium text-purple-700">{{ __('store.total_cost') }}</h3>
                    <p class="text-2xl font-bold text-purple-800">${{ number_format($stats['total_cost_goods_sold'] ??
                        0, 2) }}</p>
                    <p class="text-xs text-gray-500">{{ __('store.cost_of_goods_sold') }}</p>
                </div>
                <div class="p-4 text-center border border-teal-100 rounded bg-teal-50">
                    <h3 class="text-sm font-medium text-teal-700">{{ __('store.gross_margin') }}</h3>
                    @php
                    $totalSales = $stats['total_sales'] ?? 0;
                    $totalCost = $stats['total_cost_goods_sold'] ?? 0;
                    $grossMargin = $totalSales > 0 ? (($totalSales - $totalCost) / $totalSales) * 100 : 0;
                    $grossProfit = $totalSales - $totalCost;
                    @endphp
                    <p class="text-2xl font-bold text-teal-800">{{ number_format($grossMargin, 1) }}%</p>
                    <p class="text-sm font-semibold text-teal-600">${{ number_format($grossProfit, 2) }}</p>
                    <p class="mt-1 text-xs text-gray-400">{{ __('store.gross_profit') }}</p>
                </div>
            </div>
        </div>

        <!-- Top clientes / productos -->
        <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
            @if(count($stats['top_customers']) > 0)
            <div class="p-4 border rounded">
                <h3 class="mb-3 text-lg font-semibold">{{ __('store.top_customers') }}</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">{{ __('store.customer_name') }}</th>
                                <th class="px-4 py-2 text-center">{{ __('store.orders') }}</th>
                                <th class="px-4 py-2 text-right">{{ __('store.total_spent') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($stats['top_customers'] as $customer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $customer['customer']['name'] }}</td>
                                <td class="px-4 py-2 text-center">{{ $customer['order_count'] }}</td>
                                <td class="px-4 py-2 text-right">${{ number_format($customer['total_spent'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            @if(count($stats['top_products']) > 0)
            <div class="p-4 mb-6 border rounded">
                <h3 class="mb-3 text-lg font-semibold">{{ __('store.top_products') }}</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">{{ __('store.product_name') }}</th>
                                <th class="px-4 py-2 text-center">{{ __('store.units_sold') }}</th>
                                <th class="px-4 py-2 text-right">{{ __('store.total_revenue') }}</th>
                                <th class="px-4 py-2 text-right">Margen</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($stats['top_products'] as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $product['product']['name'] }}</td>
                                <td class="px-4 py-2 text-center">{{ number_format($product['quantity_sold']) }}</td>
                                <td class="px-4 py-2 text-right">${{ number_format($product['revenue'], 2) }}</td>
                                <td
                                    class="px-4 py-2 text-right font-semibold {{ ($product['margin'] ?? 0) < 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($product['margin'] ?? 0, 1) }}%
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>

    <br><br>

    <!-- Gráficas -->
    <div class="p-6 bg-white rounded-lg shadow">
        <div class="p-4 mb-6 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold">Registro de Usuarios</h3>
            <div wire:ignore style="height: 300px; width: 100%;">
                <canvas id="userRegistrationsChart"></canvas>
            </div>
        </div>

        <div class="p-4 mb-6 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold">Registro de Órdenes</h3>
            <div wire:ignore style="height: 300px; width: 100%;">
                <canvas id="orderRegistrationsChart"></canvas>
            </div>
        </div>

        <div class="p-4 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold">Órdenes por Usuario (Top 10)</h3>
            <div wire:ignore style="height: 300px; width: 100%;">
                <canvas id="ordersByUserChart"></canvas>
            </div>
        </div>
    </div>

    <!-- MODAL DE AUDITORÍA -->
    @if($showAuditModal && $auditResults)
    <div id="audit-modal" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="closeAuditModal"></div>

            <div
                class="inline-block w-full max-w-[95vw] my-8 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:align-middle">
                <div class="px-6 py-4 border-b border-red-200 bg-red-50">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-red-800">🔍 Auditoría Completa de Costos</h3>
                        <button wire:click="closeAuditModal" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="px-6 py-4 max-h-[75vh] overflow-y-auto">
                    @if(isset($auditResults['error']))
                    <div class="p-4 text-red-700 bg-red-100 rounded">
                        <strong>Error:</strong> {{ $auditResults['error'] }}
                    </div>
                    @else
                    <div class="grid grid-cols-2 gap-3 mb-5 md:grid-cols-4">
                        <div class="p-3 text-center border border-blue-200 rounded bg-blue-50">
                            <div class="text-xs text-blue-700">Ventas Totales</div>
                            <div class="text-lg font-bold text-blue-800">${{ number_format($auditResults['total_sales'],
                                2) }}</div>
                        </div>
                        <div class="p-3 text-center border border-green-200 rounded bg-green-50">
                            <div class="text-xs text-green-700">Costo Correcto</div>
                            <div class="text-lg font-bold text-green-800">${{
                                number_format($auditResults['total_cost_correct'], 2) }}</div>
                        </div>
                        <div class="p-3 text-center border border-red-200 rounded bg-red-50">
                            <div class="text-xs text-red-700">Costo Incorrecto</div>
                            <div class="text-lg font-bold text-red-800">${{
                                number_format($auditResults['total_cost_incorrect'], 2) }}</div>
                        </div>
                        <div class="p-3 text-center border border-purple-200 rounded bg-purple-50">
                            <div class="text-xs text-purple-700">Margen Real</div>
                            <div
                                class="text-lg font-bold {{ $auditResults['real_margin'] < 0 ? 'text-red-700' : 'text-green-700' }}">
                                {{ number_format($auditResults['real_margin'], 1) }}%
                            </div>
                        </div>
                    </div>

                    <div class="p-3 mb-5 border border-indigo-200 rounded bg-indigo-50">
                        <div class="mb-1 text-sm font-semibold text-indigo-800">📋 Cobertura de costos históricos:</div>
                        <div class="grid grid-cols-1 gap-2 text-xs text-indigo-700 md:grid-cols-2">
                            <div>
                                Órdenes con costo histórico exacto:
                                <strong>{{ number_format($auditResults['orders_with_history'] ?? 0) }}</strong>
                                de {{ number_format($auditResults['total_orders'] ?? 0) }}
                                ({{ number_format($auditResults['history_coverage'] ?? 0, 1) }}%)
                            </div>
                            <div>
                                <span class="text-gray-600">El resto usa <strong>ratio</strong> (aproximación
                                    adaptable)</span>
                            </div>
                        </div>
                        <div class="w-full h-2 mt-2 bg-indigo-200 rounded">
                            <div class="h-2 bg-indigo-600 rounded"
                                style="width: {{ min($auditResults['history_coverage'] ?? 0, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="p-3 mb-5 border border-teal-200 rounded bg-teal-50">
                        <div class="mb-1 text-sm font-semibold text-teal-800">📊 Si corriges todas las anomalías:</div>
                        <div class="grid grid-cols-3 gap-3 text-sm">
                            <div><span class="text-teal-700">Ventas (limpios):</span>
                                <strong class="text-teal-900">${{ number_format($auditResults['clean_sales'], 2)
                                    }}</strong>
                            </div>
                            <div><span class="text-teal-700">Costo (limpios):</span>
                                <strong class="text-teal-900">${{ number_format($auditResults['clean_cost'], 2)
                                    }}</strong>
                            </div>
                            <div><span class="text-teal-700">Margen (limpios):</span>
                                <strong
                                    class="{{ $auditResults['clean_margin'] < 0 ? 'text-red-700' : 'text-green-700' }}">
                                    {{ number_format($auditResults['clean_margin'], 1) }}%
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-5 gap-2 mb-5">
                        @foreach(['CRITICAL' => ['🔴', 'red'], 'HIGH' => ['🟠', 'orange'], 'MEDIUM' => ['🟡', 'yellow'],
                        'LOW' => ['🔵', 'blue'], 'OK' => ['✅', 'green']] as $sev => $meta)
                        <div class="p-2 text-center bg-{{ $meta[1] }}-100 border-2 border-{{ $meta[1] }}-400 rounded">
                            <div class="text-xs font-bold text-{{ $meta[1] }}-800">{{ $meta[0] }} {{ $sev }}</div>
                            <div class="text-xl font-bold text-{{ $meta[1] }}-900">{{
                                $auditResults['stats_by_severity'][$sev] }}</div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mb-5">
                        <h4 class="mb-2 text-sm font-bold">📋 Anomalías por tipo (ordenadas por impacto)</h4>
                        <div class="grid grid-cols-1 gap-1 text-xs md:grid-cols-2">
                            @foreach($auditResults['stats_by_type'] as $type => $data)
                            <div class="flex justify-between p-2 border rounded bg-gray-50">
                                <span class="font-medium">{{ $data['label'] }}</span>
                                <span class="font-bold text-red-600">
                                    {{ $data['count'] }} productos · ${{ number_format($data['impact'], 0) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <h4 class="mb-2 text-sm font-bold">
                        ⚠️ Productos con anomalías ({{ $auditResults['anomalies_count'] }} de {{
                        $auditResults['total_products'] }})
                    </h4>

                    @if(empty($auditResults['anomalies']))
                    <div class="p-4 text-center text-green-700 rounded bg-green-50">✅ No se detectaron anomalías</div>
                    @else
                    <div class="overflow-x-auto max-h-[400px]">
                        <table class="min-w-full text-xs border border-gray-200">
                            <thead class="sticky top-0 bg-gray-100">
                                <tr>
                                    <th class="px-2 py-1">Sev.</th>
                                    <th class="px-2 py-1 text-left">ID</th>
                                    <th class="px-2 py-1 text-left">Producto</th>
                                    <th class="px-2 py-1 text-left">Anomalías</th>
                                    <th class="px-2 py-1 text-right">Costo</th>
                                    <th class="px-2 py-1 text-right">Precio</th>
                                    <th class="px-2 py-1 text-right">Ratio</th>
                                    <th class="px-2 py-1 text-right">Vendidos</th>
                                    <th class="px-2 py-1 text-right">Ventas</th>
                                    <th class="px-2 py-1 text-right">Costo OK</th>
                                    <th class="px-2 py-1 text-right">Costo ❌</th>
                                    <th class="px-2 py-1 text-right">Diferencia</th>
                                    <th class="px-2 py-1 text-right">Margen</th>
                                    <th class="px-2 py-1 text-right">Sugerido</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($auditResults['anomalies'] as $item)
                                <tr class="hover:bg-gray-50
                                    {{ $item['severity'] === 'CRITICAL' ? 'bg-red-50' : '' }}
                                    {{ $item['severity'] === 'HIGH' ? 'bg-orange-50' : '' }}
                                    {{ $item['severity'] === 'MEDIUM' ? 'bg-yellow-50' : '' }}
                                    {{ $item['severity'] === 'LOW' ? 'bg-blue-50' : '' }}">
                                    <td class="px-2 py-1 text-center">
                                        @if($item['severity'] === 'CRITICAL') 🔴
                                        @elseif($item['severity'] === 'HIGH') 🟠
                                        @elseif($item['severity'] === 'MEDIUM') 🟡
                                        @else 🔵
                                        @endif
                                    </td>
                                    <td class="px-2 py-1">{{ $item['id'] }}</td>
                                    <td class="px-2 py-1">{{ \Illuminate\Support\Str::limit($item['name'], 30) }}</td>
                                    <td class="px-2 py-1 text-xs">
                                        @foreach($item['anomaly_labels'] as $label)
                                        <div class="text-red-700">• {{ $label }}</div>
                                        @endforeach
                                    </td>
                                    <td class="px-2 py-1 font-bold text-right text-red-600">${{
                                        number_format($item['cost_unit'], 2) }}</td>
                                    <td class="px-2 py-1 text-right">${{ number_format($item['list_price'], 2) }}</td>
                                    <td class="px-2 py-1 text-right">{{ number_format($item['unit_ratio'], 2) }}x</td>
                                    <td class="px-2 py-1 text-right">{{ number_format($item['total_quantity']) }}</td>
                                    <td class="px-2 py-1 text-right">${{ number_format($item['total_sales'], 0) }}</td>
                                    <td class="px-2 py-1 font-bold text-right text-green-600">${{
                                        number_format($item['total_cost_correct'], 0) }}</td>
                                    <td class="px-2 py-1 text-right text-red-600">${{
                                        number_format($item['total_cost_incorrect'], 0) }}</td>
                                    <td class="px-2 py-1 font-bold text-right text-red-700">${{
                                        number_format($item['cost_difference'], 0) }}</td>
                                    <td
                                        class="px-2 py-1 text-right font-bold {{ $item['margin'] < 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ number_format($item['margin'], 1) }}%
                                    </td>
                                    <td class="px-2 py-1 font-bold text-right text-blue-600">
                                        @if($item['suggested_cost']) ${{ number_format($item['suggested_cost'], 2) }}
                                        @else - @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($auditResults['anomalies_count'] > 300)
                    <div class="mt-2 text-xs text-center text-gray-500">
                        Mostrando las 300 anomalías de mayor impacto de {{ $auditResults['anomalies_count'] }} totales
                    </div>
                    @endif
                    @endif
                    @endif
                </div>

                <div class="px-6 py-3 text-right border-t border-gray-200 bg-gray-50">
                    <button wire:click="closeAuditModal"
                        class="px-4 py-2 text-sm text-white bg-gray-600 rounded hover:bg-gray-700">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- SCRIPT DE GRÁFICAS (Livewire 3) --}}
    @script
    <script>
        (function () {
            if (typeof Chart === 'undefined') {
                console.warn('Chart.js no está cargado');
                return;
            }

            const userColors = [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)',
                'rgba(255, 159, 64, 0.7)',
                'rgba(201, 203, 207, 0.7)',
                'rgba(0, 162, 235, 0.7)',
                'rgba(255, 106, 86, 0.7)',
                'rgba(75, 172, 192, 0.7)'
            ];

            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            };

            let userChart = null, orderChart = null, ordersByUserChart = null;

            function renderUserChart(data) {
                const el = document.getElementById('userRegistrationsChart');
                if (!el) return;
                const labels = Object.keys(data || {});
                const values = Object.values(data || {});
                if (userChart) {
                    userChart.data.labels = labels;
                    userChart.data.datasets[0].data = values;
                    userChart.update();
                } else {
                    userChart = new Chart(el, {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Usuarios Registrados',
                                data: values,
                                borderColor: 'rgb(75, 192, 192)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                tension: 0.1,
                                fill: true
                            }]
                        },
                        options: baseOptions
                    });
                }
            }

            function renderOrderChart(data) {
                const el = document.getElementById('orderRegistrationsChart');
                if (!el) return;
                const labels = Object.keys(data || {});
                const values = Object.values(data || {});
                if (orderChart) {
                    orderChart.data.labels = labels;
                    orderChart.data.datasets[0].data = values;
                    orderChart.update();
                } else {
                    orderChart = new Chart(el, {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Órdenes Creadas',
                                data: values,
                                borderColor: 'rgb(255, 99, 132)',
                                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                tension: 0.1,
                                fill: true
                            }]
                        },
                        options: baseOptions
                    });
                }
            }

            function renderOrdersByUserChart(data) {
                const el = document.getElementById('ordersByUserChart');
                if (!el) return;
                const list = Array.isArray(data) ? data : [];
                const labels = list.map(i => i.user);
                const values = list.map(i => i.order_count);
                if (ordersByUserChart) {
                    ordersByUserChart.data.labels = labels;
                    ordersByUserChart.data.datasets[0].data = values;
                    ordersByUserChart.data.datasets[0].backgroundColor = userColors.slice(0, labels.length);
                    ordersByUserChart.data.datasets[0].borderColor = userColors.slice(0, labels.length).map(c => c.replace('0.7', '1'));
                    ordersByUserChart.update();
                } else {
                    ordersByUserChart = new Chart(el, {
                        type: 'bar',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Número de Órdenes',
                                data: values,
                                backgroundColor: userColors.slice(0, labels.length),
                                borderColor: userColors.slice(0, labels.length).map(c => c.replace('0.7', '1')),
                                borderWidth: 1
                            }]
                        },
                        options: baseOptions
                    });
                }
            }

            // Carga inicial: lee de $wire (props públicas de Livewire 3)
            function renderAll(data) {
                renderUserChart(data.userRegistrations || {});
                renderOrderChart(data.orderRegistrations || {});
                renderOrdersByUserChart(data.ordersByUser || []);
            }

            renderAll({
                userRegistrations:  $wire.userRegistrations  || {},
                orderRegistrations: $wire.orderRegistrations || {},
                ordersByUser:       $wire.ordersByUser       || [],
            });

            // Actualización: recibe payload del dispatch o relee de $wire
            $wire.on('statsUpdated', (payload) => {
                const data = (payload && payload.data) ? payload.data
                           : (Array.isArray(payload) ? (payload[0] || {}) : (payload || {}));

                renderAll({
                    userRegistrations:  data.userRegistrations  || $wire.userRegistrations  || {},
                    orderRegistrations: data.orderRegistrations || $wire.orderRegistrations || {},
                    ordersByUser:       data.ordersByUser       || $wire.ordersByUser       || [],
                });
            });
        })();
    </script>
    @endscript
</div>