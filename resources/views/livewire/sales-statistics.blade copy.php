<div>

    <!-- Inventario - valor total (upper section en card) -->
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

                <!-- NUEVO: Selector de período para inventario -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-gray-500">Período:</span>

                    <button wire:click="setInventoryPeriod('all')"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'all' && !$showInventoryCustomRange ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        General
                    </button>

                    <button wire:click="setInventoryPeriod('today')"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'today' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Hoy
                    </button>

                    <button wire:click="setInventoryPeriod('week')"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'week' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Semana
                    </button>

                    <button wire:click="setInventoryPeriod('month')"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'month' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Mes
                    </button>

                    <button wire:click="setInventoryPeriod('quarter')"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'quarter' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Trimestre
                    </button>

                    <button wire:click="setInventoryPeriod('year')"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $inventoryPeriod === 'year' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Año
                    </button>

                    <button wire:click="toggleInventoryCustomRange"
                        class="px-3 py-1 text-xs rounded transition-colors {{ $showInventoryCustomRange ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        📅
                    </button>
                </div>
            </div>

            <!-- NUEVO: Rango personalizado para inventario -->
            @if($showInventoryCustomRange)
            <div class="flex flex-wrap items-end gap-2 pt-3 mt-3 border-t">
                <div>
                    <label class="text-xs text-gray-600">Desde</label>
                    <input type="date" wire:model="inventoryStartDate" class="p-1 text-sm border rounded">
                </div>
                <div>
                    <label class="text-xs text-gray-600">Hasta</label>
                    <input type="date" wire:model="inventoryEndDate" class="p-1 text-sm border rounded">
                </div>
                <button wire:click="applyInventoryCustomRange" class="px-3 py-1 text-sm text-white bg-green-600 rounded hover:bg-green-700">
                    Aplicar
                </button>
                <button wire:click="toggleInventoryCustomRange" class="px-3 py-1 text-sm text-gray-600 bg-gray-100 rounded hover:bg-gray-200">
                    Cancelar
                </button>
            </div>
            @endif

            <!-- NUEVO: Información del período -->
            @if($inventoryStartDate && $inventoryEndDate)
            <div class="mt-2 text-xs text-gray-500">
                Mostrando inventario con movimientos del: {{ Carbon\Carbon::parse($inventoryStartDate)->format('d/m/Y') }} al {{ Carbon\Carbon::parse($inventoryEndDate)->format('d/m/Y') }}
            </div>
            @else
            <div class="mt-2 text-xs text-gray-500">
                Mostrando inventario general (todos los productos)
            </div>
            @endif

            <br>
            <br>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-5">
                <!-- Inventario actual -->
                <div class="p-4 text-center border border-blue-100 rounded-lg bg-blue-50">
                    <h3 class="text-sm font-medium text-blue-700">{{ __('store.total_cost') }}</h3>
                    <p class="text-2xl font-bold text-blue-800">${{ number_format($inventoryValue, 2) }}</p>
                    <p class="text-xs text-gray-500">{{ __('store.total_cost_desc') }}</p>
                </div>

                <!-- Total stock de productos -->
                <div class="p-4 text-center border border-green-100 rounded-lg bg-green-50">
                    <h3 class="text-sm font-medium text-green-700">{{ __('store.total_stock') }}</h3>
                    <p class="text-2xl font-bold text-green-700">{{ number_format($totalStock) }}</p>
                    <p class="text-xs text-gray-500">{{ __('store.total_stock_desc') }}</p>
                </div>

                <!-- Stock total activo (nueva tarjeta) -->
                <div class="p-4 text-center border border-teal-100 rounded-lg bg-teal-50">
                    <h3 class="text-sm font-medium text-teal-700">{{ __('store.active_stock') }}</h3>
                    <p class="text-2xl font-bold text-teal-700">{{ number_format($stockTotalActive) }}</p>
                    <p class="text-xs text-gray-500">{{ __('store.active_stock_desc') }}</p>
                </div>

                <!-- Productos total -->
                <div class="p-4 text-center border border-red-100 rounded-lg bg-red-50">
                    <h3 class="text-sm font-medium text-red-700">{{ __('store.total_products') }}</h3>
                    <p class="text-2xl font-bold text-red-700">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-500">{{ __('store.total_products_desc') }}</p>
                </div>

                <!-- Productos activos -->
                <div class="p-4 text-center border border-yellow-100 rounded-lg bg-yellow-50">
                    <h3 class="text-sm font-medium text-yellow-700">{{ __('store.active_products') }}</h3>
                    <p class="text-2xl font-bold text-yellow-700">{{ $totalActiveProducts }}</p>
                    <p class="text-xs text-gray-500">{{ __('store.active_products_desc') }}</p>
                </div>
            </div>
        </div>
    </div>

    <br>
    <div class="p-6 bg-white rounded-lg shadow">
        <div class="grid grid-cols-1 gap-6 mb-6">
            <!-- Fila de Filtros -->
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
                            <option value="">{{ __('store.seleccione') }}</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Filtro de producto -->
                    <div wire:ignore>
                        <label class="block text-sm font-medium text-gray-700">{{ __('store.filter_by_product')
                            }}</label>

                        <select id="productsIds" multiple wire:model="productIds"
                            class="block w-full mt-1 border-gray-300 rounded-md">
                            <option value="">{{ __('store.seleccione') }}</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button wire:click="loadStats"
                            class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700"
                            wire:loading.attr="disabled" wire:target="loadStats">

                            <!-- Mostrar cuando NO está eliminando -->
                            <div wire:loading.remove wire:target="loadStats()">
                                <div class="flex items-center justify-center space-x-2">
                                    <i class="fa fa-filter"></i>
                                    <span>{{ __('store.filter') }}</span>
                                </div>
                            </div>

                            <!-- Mostrar solo cuando se está eliminando en este botón -->
                            <div wire:loading wire:target="loadStats()">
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

            <br>
            <br>

            <!-- Fila de Resumen Estadístico -->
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
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
            <!-- Top Clientes -->
            @if( count($stats['top_customers']) > 0)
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
                                <td class="px-4 py-2">{{ $customer['customer']->name }}</td>
                                <td class="px-4 py-2 text-center">{{ $customer['order_count'] }}</td>
                                <td class="px-4 py-2 text-right">${{ number_format($customer['total_spent'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Top productos -->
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
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($stats['top_products'] as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $product['product']['name'] }}</td>
                                <td class="px-4 py-2 text-center">{{ number_format($product['quantity_sold']) }}</td>
                                <td class="px-4 py-2 text-right">${{ number_format($product['revenue'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>

    <br>
    <br>


    <div class="p-6 bg-white rounded-lg shadow">
        <!-- Gráfica de registro de usuarios -->
        <div class="p-4 mb-6 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold">Registro de Usuarios</h3>
            <div wire:ignore style="height: 300px; width: 100%;">
                <canvas id="userRegistrationsChart"></canvas>
            </div>
        </div>

        <!-- Gráfica de registro de órdenes -->
        <div class="p-4 mb-6 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold">Registro de Órdenes</h3>
            <div wire:ignore style="height: 300px; width: 100%;">
                <canvas id="orderRegistrationsChart"></canvas>
            </div>
        </div>

        <!-- Gráfica de órdenes por usuario (Top 10) -->
        <div class="p-4 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-semibold">Órdenes por Usuario (Top 10)</h3>
            <div wire:ignore style="height: 300px; width: 100%;">
                <canvas id="ordersByUserChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', function () {
    let userRegistrationsChart, orderRegistrationsChart, ordersByUserChart;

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

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    };

    // Inicializar gráficos
    function initCharts() {
        // Usuarios
        const userCtx = document.getElementById('userRegistrationsChart');
        userRegistrationsChart = new Chart(userCtx, {
            type: 'line',
            data: {
                labels: Object.keys(@this.userRegistrations),
                datasets: [{
                    label: 'Usuarios Registrados',
                    data: Object.values(@this.userRegistrations),
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: chartOptions
        });

        // Órdenes
        const orderCtx = document.getElementById('orderRegistrationsChart');
        orderRegistrationsChart = new Chart(orderCtx, {
            type: 'line',
            data: {
                labels: Object.keys(@this.orderRegistrations),
                datasets: [{
                    label: 'Órdenes Creadas',
                    data: Object.values(@this.orderRegistrations),
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: chartOptions
        });

        // Órdenes por usuario
        const userOrdersCtx = document.getElementById('ordersByUserChart');
        const userLabels = @this.ordersByUser.map(item => item.user);
        const userData = @this.ordersByUser.map(item => item.order_count);

        ordersByUserChart = new Chart(userOrdersCtx, {
            type: 'bar',
            data: {
                labels: userLabels,
                datasets: [{
                    label: 'Número de Órdenes',
                    data: userData,
                    backgroundColor: userColors.slice(0, userLabels.length),
                    borderColor: userColors.slice(0, userLabels.length).map(color => color.replace('0.7', '1')),
                    borderWidth: 1
                }]
            },
            options: chartOptions
        });
    }

    // Actualizar gráficos
    function updateCharts() {
        // Actualizar gráfico de usuarios
        userRegistrationsChart.data.labels = Object.keys(@this.userRegistrations);
        userRegistrationsChart.data.datasets[0].data = Object.values(@this.userRegistrations);
        userRegistrationsChart.update();

        // Actualizar gráfico de órdenes
        orderRegistrationsChart.data.labels = Object.keys(@this.orderRegistrations);
        orderRegistrationsChart.data.datasets[0].data = Object.values(@this.orderRegistrations);
        orderRegistrationsChart.update();

        // Actualizar gráfico de órdenes por usuario
        const newUserLabels = @this.ordersByUser.map(item => item.user);
        const newUserData = @this.ordersByUser.map(item => item.order_count);

        ordersByUserChart.data.labels = newUserLabels;
        ordersByUserChart.data.datasets[0].data = newUserData;
        ordersByUserChart.data.datasets[0].backgroundColor = userColors.slice(0, newUserLabels.length);
        ordersByUserChart.data.datasets[0].borderColor = userColors.slice(0, newUserLabels.length).map(color => color.replace('0.7', '1'));
        ordersByUserChart.update();
    }

    // Inicializar al cargar
    initCharts();

    // Actualizar cuando cambien los datos
    Livewire.on('statsUpdated', () => {

        updateCharts();


    });






});










    </script>
</div>
