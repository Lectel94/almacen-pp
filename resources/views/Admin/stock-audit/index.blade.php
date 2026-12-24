<x-app-admin>
    <x-slot name="header">

    </x-slot>


    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <!-- Filtro simple -->
            <div class="mb-6">
                <form method="GET" action="{{ route('admin.simple-audit.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar producto..."
                        class="flex-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Buscar
                    </button>
                </form>
            </div>

            <!-- Resumen -->
            @php
            $withIssues = $products->filter(fn($p) => $p->audit_status === 'error')->count();
            @endphp
            <div class="p-4 mb-6 bg-white rounded-lg shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Resumen</h3>
                        <p class="text-sm text-gray-600">
                            {{ $products->total() }} productos auditables
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $products->total() - $withIssues }}</div>
                            <div class="text-sm text-gray-600">Correctos</div>
                        </div>
                        @if($withIssues > 0)
                        <div class="text-center">
                            <div class="text-2xl font-bold text-red-600">{{ $withIssues }}</div>
                            <div class="text-sm text-gray-600">Con errores</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabla de productos -->
            <div class="overflow-hidden bg-white shadow sm:rounded-md">
                <ul class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <li class="hover:bg-gray-50">
                        <a href="{{ route('admin.simple-audit.show', $product) }}" class="block">
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <!-- Estado -->
                                        @if($product->audit_status === 'ok')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-3">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            OK
                                        </span>
                                        @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mr-3">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                            </svg>
                                            {{ $product->issue_count }} error(es)
                                        </span>
                                        @endif

                                        <!-- Info del producto -->
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ $product->name }}
                                            </p>
                                            <div class="flex text-sm text-gray-500">
                                                @if($product->sku)
                                                <span class="mr-3">SKU: {{ $product->sku }}</span>
                                                @endif
                                                <span>Stock: {{ $product->stock }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contadores -->
                                    <div class="flex items-center space-x-4">
                                        <div class="text-sm text-center">
                                            <div class="font-medium text-gray-900">{{ $product->stock_movements_count }}
                                            </div>
                                            <div class="text-gray-500">Movimientos</div>
                                        </div>
                                        <div class="text-sm text-center">
                                            <div class="font-medium text-gray-900">{{ $product->order_details_count }}
                                            </div>
                                            <div class="text-gray-500">Órdenes</div>
                                        </div>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </li>
                    @empty
                    <li class="px-4 py-12 text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No hay productos</h3>
                        <p class="mt-1 text-sm text-gray-500">No se encontraron productos para auditar.</p>
                    </li>
                    @endforelse
                </ul>
            </div>

            <!-- Paginación -->
            @if($products->hasPages())
            <div class="mt-4">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function runQuickAudit() {
        const button = event.target.closest('button');
        const originalText = button.innerHTML;

        button.disabled = true;
        button.innerHTML = `
            <svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Ejecutando...
        `;

        fetch('{{ route("admin.simple-audit.quick") }}')
            .then(response => response.json())
            .then(data => {
                button.disabled = false;
                button.innerHTML = originalText;

                if (data.products_with_issues > 0) {
                    showAlert('warning',
                        `Se encontraron ${data.products_with_issues} productos con inconsistencias.`,
                        `Total auditados: ${data.total_checked}`);

                    // Actualizar la página para reflejar cambios
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showAlert('success',
                        '¡Auditoría completada!',
                        'No se encontraron inconsistencias.');
                }
            })
            .catch(error => {
                button.disabled = false;
                button.innerHTML = originalText;
                showAlert('error', 'Error en la auditoría', error.message);
            });
    }

    function showAlert(type, title, message) {
        // Crear alerta temporal
        const alert = document.createElement('div');
        alert.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm border-l-4 ${
            type === 'success' ? 'bg-green-50 border-green-400 text-green-800' :
            type === 'warning' ? 'bg-yellow-50 border-yellow-400 text-yellow-800' :
            'bg-red-50 border-red-400 text-red-800'
        }`;

        alert.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    ${type === 'success' ? '✅' : type === 'warning' ? '⚠️' : '❌'}
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium">${title}</h3>
                    <div class="mt-1 text-sm">${message}</div>
                </div>
            </div>
        `;

        document.body.appendChild(alert);

        setTimeout(() => alert.remove(), 5000);
    }
    </script>
    @endpush
</x-app-admin>