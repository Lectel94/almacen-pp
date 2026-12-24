<x-app-admin>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Auditoría: {{ $product->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Verificación de consistencia
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.simple-audit.index') }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    ← Volver
                </a>
                @if(!$audit['summary']['is_consistent'])
                <a href="{{ route('admin.simple-audit.fix', $product) }}"
                    onclick="return confirm('¿Corregir inconsistencias automáticamente?')"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-lg bg-amber-600 hover:bg-amber-700">
                    🔧 Corregir
                </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert de correcciones -->
            @if(session('success'))
            <div class="p-4 mb-6 border-l-4 border-green-400 rounded-r bg-green-50">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">{{ session('success') }}</h3>
                        @if(session('corrections'))
                        <ul class="mt-2 text-sm text-green-700 list-disc list-inside">
                            @foreach(session('corrections') as $correction)
                            <li>
                                @if($correction['type'] === 'movimiento_creado')
                                Movimiento creado para orden #{{ $correction['order'] }} ({{ $correction['quantity'] }}
                                unidades)
                                @elseif($correction['type'] === 'stock_ajustado')
                                Stock ajustado: {{ $correction['old_stock'] }} → {{ $correction['new_stock'] }}
                                @endif
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Resumen del producto -->
            <div class="p-6 mb-6 bg-white rounded-lg shadow">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                        <div class="mt-1 text-sm text-gray-500">
                            @if($product->sku) SKU: {{ $product->sku }} • @endif
                            ID: {{ $product->id }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold {{ $product->stock > 0 ? 'text-gray-900' : 'text-red-600' }}">
                            {{ $product->stock }} unidades
                        </div>
                        <div class="text-sm text-gray-500">Stock actual</div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mt-4">
                    <div class="p-3 text-center rounded bg-gray-50">
                        <div class="text-xl font-bold text-gray-900">{{ $audit['summary']['total_movements'] }}</div>
                        <div class="text-sm text-gray-600">Movimientos</div>
                    </div>
                    <div class="p-3 text-center rounded bg-gray-50">
                        <div class="text-xl font-bold text-gray-900">{{ $audit['summary']['total_orders'] }}</div>
                        <div class="text-sm text-gray-600">Órdenes</div>
                    </div>
                    <div class="p-3 text-center rounded bg-gray-50">
                        <div
                            class="text-xl font-bold {{ $audit['summary']['is_consistent'] ? 'text-green-600' : 'text-red-600' }}">
                            {{ $audit['summary']['inconsistency_count'] }}
                        </div>
                        <div class="text-sm text-gray-600">Inconsistencias</div>
                    </div>
                </div>

                <!-- Estado -->
                <div class="mt-6 p-4 {{ $audit['summary']['is_consistent'] ? 'bg-green-50' : 'bg-red-50' }} rounded">
                    <div class="flex items-center">
                        @if($audit['summary']['is_consistent'])
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="ml-2 text-sm font-medium text-green-800">
                            ✅ Todo correcto. El stock está consistente con las órdenes.
                        </span>
                        @else
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        <span class="ml-2 text-sm font-medium text-red-800">
                            ⚠️ Se encontraron {{ $audit['summary']['inconsistency_count'] }} inconsistencias
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Lista de inconsistencias -->
            @if(!$audit['summary']['is_consistent'])
            <div class="p-6 bg-white rounded-lg shadow">
                <h3 class="mb-4 text-lg font-medium text-gray-900">Problemas encontrados</h3>

                <div class="space-y-4">
                    @foreach($audit['inconsistencies'] as $issue)
                    <div class="p-4 border border-red-200 rounded bg-red-50">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-medium text-red-800">
                                    @switch($issue['type'])
                                    @case('orden_no_existe')
                                    Orden no existe
                                    @break
                                    @case('producto_falta_en_orden')
                                    Producto falta en orden
                                    @break
                                    @case('cantidad_no_coincide')
                                    Cantidad no coincide
                                    @break
                                    @case('movimiento_faltante')
                                    Movimiento faltante
                                    @break
                                    @case('stock_inconsistente')
                                    Stock inconsistente
                                    @break
                                    @default
                                    Inconsistencia
                                    @endswitch
                                </h4>
                                <p class="mt-1 text-sm text-red-700">{{ $issue['message'] }}</p>

                                <div class="mt-2 text-sm text-gray-600">
                                    @if(isset($issue['movement_id']))
                                    <div>Movimiento ID: {{ $issue['movement_id'] }}</div>
                                    @endif
                                    @if(isset($issue['order_number']))
                                    <div>Orden: #{{ $issue['order_number'] }}</div>
                                    @endif
                                    @if(isset($issue['quantity']))
                                    <div>Cantidad: {{ $issue['quantity'] }}</div>
                                    @endif
                                    @if(isset($issue['movement_quantity']) && isset($issue['order_quantity']))
                                    <div>Movimiento: {{ $issue['movement_quantity'] }} | Orden: {{
                                        $issue['order_quantity'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Acción recomendada -->
                <div class="p-4 mt-6 border border-blue-200 rounded bg-blue-50">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Solución recomendada</h3>
                            <p class="mt-1 text-sm text-blue-700">
                                Haz clic en el botón "Corregir" para solucionar automáticamente estas inconsistencias.
                                Esto creará los movimientos faltantes y ajustará el stock según sea necesario.
                            </p>
                            <div class="mt-3">
                                <a href="{{ route('admin.simple-audit.fix', $product) }}"
                                    onclick="return confirm('¿Corregir inconsistencias automáticamente?')"
                                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-amber-600 hover:bg-amber-700">
                                    🔧 Corregir automáticamente
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Estadísticas -->
            <div class="p-6 mt-6 bg-white rounded-lg shadow">
                <h3 class="mb-4 text-lg font-medium text-gray-900">Estadísticas</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-600">Entradas totales</div>
                        <div class="text-xl font-bold text-gray-900">{{ $audit['stats']['total_entradas'] ?? 0 }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600">Salidas totales</div>
                        <div class="text-xl font-bold text-gray-900">{{ $audit['stats']['total_salidas'] ?? 0 }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600">Stock calculado</div>
                        <div class="text-xl font-bold text-gray-900">{{ $audit['stats']['stock_calculado'] ?? 0 }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600">Diferencia</div>
                        <div
                            class="text-xl font-bold {{ ($audit['stats']['stock_calculado'] ?? 0) == $product->stock ? 'text-green-600' : 'text-red-600' }}">
                            {{ ($audit['stats']['stock_calculado'] ?? 0) - $product->stock }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-admin>