{{-- resources/views/livewire/admin/audit-logs.blade.php --}}
<div>
    <style>
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .details-transition {
            transition: all 0.3s ease-in-out;
        }

        /* Efectos hover mejorados */
        .audit-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 1px solid #e5e7eb;
            position: relative;
        }

        .audit-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #3b82f6;
        }

        .audit-card:active {
            transform: translateY(0);
        }

        /* Efecto de brillo suave al hover */
        .audit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #3b82f6, transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .audit-card:hover::before {
            opacity: 1;
        }

        /* Colores de borde según la acción */
        .audit-card-created:hover {
            border-color: #10b981;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.1), 0 10px 10px -5px rgba(16, 185, 129, 0.04);
        }

        .audit-card-updated:hover {
            border-color: #3b82f6;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.1), 0 10px 10px -5px rgba(59, 130, 246, 0.04);
        }

        .audit-card-deleted:hover {
            border-color: #ef4444;
            box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.1), 0 10px 10px -5px rgba(239, 68, 68, 0.04);
        }

        /* Efecto de escalado suave */
        .audit-card {
            transform-origin: center;
        }

        /* Mejora en la transición del botón de detalles */
        .details-button {
            transition: all 0.2s ease-in-out;
        }

        .details-button:hover {
            transform: scale(1.05);
        }

        /* Efecto de fondo al hover */
        .audit-card:hover .card-content {
            background-color: #f8fafc;
        }

        /* Animación suave para el ícono de expandir */
        .expand-icon {
            transition: transform 0.3s ease;
        }

        .expanded .expand-icon {
            transform: rotate(180deg);
        }

        /* Estilos adicionales para los botones de descarga */
        .download-button {
            transition: all 0.2s ease-in-out;
        }

        .download-button:hover {
            transform: translateY(-1px);
        }

        /* Modal de confirmación */
        [x-cloak] {
            display: none !important;
        }
    </style>

    <div class="container px-4 py-6 mx-auto">
        <!-- Header -->
        <div class="flex flex-col items-start justify-between gap-4 mb-6 sm:flex-row sm:items-center">
            <h1 class="text-2xl font-bold text-gray-800">Auditoría del Sistema</h1>
            <div class="flex flex-col w-full gap-2 sm:w-auto sm:flex-row">
                <button wire:click="downloadFilteredLogs"
                    class="w-full px-4 py-2 text-sm text-center text-white transition-colors duration-200 bg-green-500 rounded-lg hover:bg-green-600 sm:w-auto download-button">
                    <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Descargar Resultados
                </button>

                <!-- Botón para limpiar logs antiguos con confirmación -->
                <button x-data="{}" @click="$dispatch('open-delete-modal')"
                    class="w-full px-4 py-2 text-sm text-center text-white transition-colors duration-200 bg-red-500 rounded-lg hover:bg-red-600 sm:w-auto download-button">
                    <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Limpiar Logs Antiguos
                </button>
            </div>
        </div>

        <!-- Mensajes de éxito/error -->
        @if (session()->has('message'))
        <div
            class="p-4 mb-6 text-green-700 transition-all duration-300 bg-green-100 border border-green-300 rounded-lg">
            {{ session('message') }}
        </div>
        @endif

        @if (session()->has('error'))
        <div class="p-4 mb-6 text-red-700 transition-all duration-300 bg-red-100 border border-red-300 rounded-lg">
            {{ session('error') }}
        </div>
        @endif

        <!-- Filtros -->
        <div class="p-4 mb-6 transition-shadow duration-200 bg-white rounded-lg shadow-md sm:p-6 hover:shadow-lg">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                <!-- Búsqueda general -->
                <div class="sm:col-span-2 lg:col-span-3 xl:col-span-1">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Búsqueda</label>
                    <input type="text" wire:model.live.debounce.500ms="search"
                        placeholder="Descripción, modelo, IP, usuario..."
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Filtro por acción -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Acción</label>
                    <select wire:model.live="actionFilter"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Todas las acciones</option>
                        @foreach($actions as $action)
                        <option value="{{ $action }}">{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro por usuario -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Usuario</label>
                    <select wire:model.live="userFilter"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Todos los usuarios</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtro por fecha -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Desde</label>
                    <input type="date" wire:model.live="dateFrom"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Hasta</label>
                    <input type="date" wire:model.live="dateTo"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Indicadores de filtros activos -->
            @if($search || $actionFilter || $userFilter || $dateFrom || $dateTo)
            <div class="p-3 mt-4 border border-blue-200 rounded-lg bg-blue-50">
                <p class="text-sm text-blue-700">
                    <strong>Filtros activos:</strong>
                    @if($search) Búsqueda: "{{ $search }}" @endif
                    @if($actionFilter) | Acción: {{ ucfirst($actionFilter) }} @endif
                    @if($userFilter) | Usuario: {{ $users->firstWhere('id', $userFilter)->name ?? 'N/A' }} @endif
                    @if($dateFrom) | Desde: {{ $dateFrom }} @endif
                    @if($dateTo) | Hasta: {{ $dateTo }} @endif
                </p>
            </div>
            @endif

            <div class="flex flex-col items-center justify-between gap-4 mt-4 sm:flex-row">
                <button wire:click="resetFilters"
                    class="order-2 w-full px-4 py-2 text-sm text-center text-white transition-colors duration-200 bg-gray-500 rounded-lg hover:bg-gray-600 sm:w-auto sm:order-1">
                    Limpiar Filtros
                </button>

                <div class="flex items-center order-1 w-full sm:w-auto sm:order-2">
                    <label class="mr-2 text-sm font-medium text-gray-700 whitespace-nowrap">Mostrar:</label>
                    <select wire:model.live="perPage"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-auto">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Información de resultados -->
        <div class="mb-4">
            <p class="text-sm text-gray-600">
                Mostrando <span class="font-semibold">{{ $logs->count() }}</span>
                de <span class="font-semibold">{{ $logs->total() }}</span> registros
                @if($logs->total() > 0)
                (Página {{ $logs->currentPage() }} de {{ $logs->lastPage() }})
                @endif
            </p>
        </div>

        <!-- Cards de logs compactas -->
        <div class="space-y-3">
            @if($logs->count())
            @foreach($logs as $log)
            @php
            $cardClass = 'audit-card ';
            if (str_contains($log->action, 'created') || str_contains($log->action, 'create')) {
            $cardClass .= 'audit-card-created';
            } elseif (str_contains($log->action, 'updated') || str_contains($log->action, 'update')) {
            $cardClass .= 'audit-card-updated';
            } elseif (str_contains($log->action, 'deleted') || str_contains($log->action, 'delete')) {
            $cardClass .= 'audit-card-deleted';
            }
            @endphp

            <div @click="expanded = !expanded" x-data="{ expanded: false }" :class="expanded ? 'expanded' : ''"
                class="{{ $cardClass }} relative bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

                <!-- Contenido principal COMPACTO -->
                <div class="p-3 transition-colors duration-200 card-content">
                    <div class="flex items-center justify-between gap-2">
                        <!-- Información principal en línea -->
                        <div class="flex items-center flex-1 min-w-0 gap-3">
                            <!-- Badge de acción compacto -->
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full whitespace-nowrap transition-colors duration-200
                                        {{ $log->action === 'created' ? 'bg-green-100 text-green-800 hover:bg-green-200' : '' }}
                                        {{ $log->action === 'updated' ? 'bg-blue-100 text-blue-800 hover:bg-blue-200' : '' }}
                                        {{ $log->action === 'deleted' ? 'bg-red-100 text-red-800 hover:bg-red-200' : '' }}
                                        {{ !in_array($log->action, ['created','updated','deleted']) ? 'bg-gray-100 text-gray-800 hover:bg-gray-200' : '' }}">
                                {{ ucfirst($log->action) }}
                            </span>

                            <!-- Fecha compacta -->
                            <span class="text-xs text-gray-500 transition-colors duration-200 whitespace-nowrap">
                                {{ $log->created_at->format('d/m H:i') }}
                            </span>

                            <!-- Usuario compacto -->
                            <div class="flex-1 min-w-0">
                                <span
                                    class="block text-sm font-medium text-gray-900 truncate transition-colors duration-200">
                                    {{ $log->user->name ?? 'Sistema' }}
                                </span>
                            </div>

                            <!-- Modelo compacto -->
                            <div class="flex-1 hidden min-w-0 sm:block">
                                <span class="block text-xs text-gray-600 truncate transition-colors duration-200">
                                    {{ $log->model_type ? class_basename($log->model_type) : 'N/A' }}
                                    @if($log->model_id)
                                    #{{ $log->model_id }}
                                    @endif
                                </span>
                            </div>

                            <!-- Descripción compacta -->
                            <div class="flex-1 hidden min-w-0 md:block">
                                <span class="text-xs text-gray-700 transition-colors duration-200 line-clamp-1">
                                    {{ $log->description }}
                                </span>
                            </div>
                        </div>

                        <!-- Botón para desplegar compacto -->
                        <button @click.stop="expanded = !expanded"
                            class="flex items-center gap-1 ml-2 text-xs font-medium text-indigo-600 details-button hover:text-indigo-900 whitespace-nowrap">
                            <svg :class="{'expand-icon': true, 'rotate-180': expanded}"
                                class="w-3 h-3 transition-transform duration-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                            <span x-text="expanded ? 'Ocultar' : 'Detalles'" class="hidden sm:inline"></span>
                        </button>
                    </div>

                    <!-- Información secundaria para móviles -->
                    <div class="flex flex-wrap items-center gap-2 mt-2 sm:hidden">
                        <span class="text-xs text-gray-500 transition-colors duration-200">
                            {{ $log->model_type ? class_basename($log->model_type) : 'N/A' }}
                            @if($log->model_id)
                            #{{ $log->model_id }}
                            @endif
                        </span>
                        <span class="text-xs text-gray-400 transition-colors duration-200">•</span>
                        <span class="flex-1 text-xs text-gray-700 transition-colors duration-200 line-clamp-1">
                            {{ $log->description }}
                        </span>
                    </div>
                </div>

                <!-- Sección desplegable con detalles COMPLETOS -->
                <div x-show="expanded" x-collapse.details-transition
                    class="transition-all duration-300 border-t border-gray-100 bg-gray-50">
                    <div class="p-4 space-y-4">
                        <!-- Información básica -->
                        <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 uppercase">Fecha y Hora
                                    Completa</label>
                                <p class="mt-1 text-gray-900">{{ $log->created_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 uppercase">Usuario</label>
                                <p class="mt-1 text-gray-900">
                                    {{ $log->user->name ?? 'Sistema' }}
                                    @if($log->user)
                                    <span class="text-gray-500">({{ $log->user->email }})</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 uppercase">Acción</label>
                                <p class="mt-1 text-gray-900 capitalize">{{ $log->action }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 uppercase">Modelo</label>
                                <p class="mt-1 text-gray-900">
                                    {{ $log->model_type ? $log->model_type : 'N/A' }}
                                    @if($log->model_id)
                                    <span class="text-gray-500">(ID: {{ $log->model_id }})</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Información técnica -->
                        <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 uppercase">Dirección IP</label>
                                <p class="mt-1 font-mono text-gray-900">{{ $log->ip_address }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 uppercase">User Agent</label>
                                <p class="mt-1 text-xs text-gray-900 break-words">{{ $log->user_agent }}</p>
                            </div>
                        </div>

                        @if($log->url)
                        <div>
                            <label class="block text-xs font-medium text-gray-700 uppercase">URL</label>
                            <p class="mt-1 text-sm text-gray-900 break-words">{{ $log->url }}</p>
                        </div>
                        @endif

                        <!-- Descripción completa -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 uppercase">Descripción
                                Completa</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $log->description }}</p>
                        </div>

                        <!-- Cambios en los datos -->
                        @if($log->old_values || $log->new_values)
                        <div class="space-y-3">
                            <h4 class="text-sm font-medium text-gray-900">Cambios realizados:</h4>

                            <div class="space-y-2">
                                @php
                                $oldValues = $log->old_values ?? [];
                                $newValues = $log->new_values ?? [];
                                $allFields = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));

                                $fieldNames = [
                                'name' => 'nombre',
                                'description' => 'descripción',
                                'stock' => 'stock',
                                'list_price' => 'precio',
                                'email' => 'email',
                                'status' => 'estado',
                                'quantity' => 'cantidad',
                                'reason' => 'razón',
                                'rating' => 'calificación',
                                'title' => 'título',
                                'content' => 'contenido',
                                'code' => 'código',
                                'discount_amount' => 'monto de descuento',
                                'is_active' => 'activo',
                                'total' => 'total',
                                'address' => 'dirección',
                                'phone' => 'teléfono',
                                'city' => 'ciudad',
                                ];
                                @endphp

                                @foreach($allFields as $field)
                                <div class="overflow-hidden text-xs border border-gray-200 rounded-lg">
                                    <div class="px-2 py-1 border-b bg-gray-50">
                                        <span class="font-medium text-gray-700 capitalize">
                                            {{ $fieldNames[$field] ?? $field }}
                                        </span>
                                    </div>
                                    <div
                                        class="grid grid-cols-1 divide-y divide-gray-200 sm:grid-cols-2 sm:divide-y-0 sm:divide-x">
                                        @if(isset($oldValues[$field]))
                                        <div class="p-2 bg-red-50">
                                            <span class="font-medium text-red-700">Valor anterior:</span>
                                            <p class="mt-1 text-gray-900 break-words">
                                                @if(is_array($oldValues[$field]))
                                            <pre
                                                class="text-xs whitespace-pre-wrap">{{ json_encode($oldValues[$field], JSON_PRETTY_PRINT) }}</pre>
                                            @elseif(is_bool($oldValues[$field]))
                                            {{ $oldValues[$field] ? 'Sí' : 'No' }}
                                            @else
                                            {{ $oldValues[$field] }}
                                            @endif
                                            </p>
                                        </div>
                                        @endif
                                        @if(isset($newValues[$field]))
                                        <div class="p-2 bg-green-50">
                                            <span class="font-medium text-green-700">
                                                {{ isset($oldValues[$field]) ? 'Valor nuevo:' : 'Valor:' }}
                                            </span>
                                            <p class="mt-1 text-gray-900 break-words">
                                                @if(is_array($newValues[$field]))
                                            <pre
                                                class="text-xs whitespace-pre-wrap">{{ json_encode($newValues[$field], JSON_PRETTY_PRINT) }}</pre>
                                            @elseif(is_bool($newValues[$field]))
                                            {{ $newValues[$field] ? 'Sí' : 'No' }}
                                            @else
                                            {{ $newValues[$field] }}
                                            @endif
                                            </p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="p-3 text-center bg-gray-100 rounded-lg">
                            <p class="text-xs text-gray-500">No hay cambios específicos registrados para esta acción.
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Paginación -->
            <div
                class="px-4 py-3 mt-6 transition-shadow duration-200 bg-white border-t border-gray-200 rounded-lg shadow-sm hover:shadow-md">
                {{ $logs->links() }}
            </div>
            @else
            <!-- Estado vacío -->
            <div class="p-8 text-center transition-all duration-300 bg-white rounded-lg shadow-md hover:shadow-lg">
                <svg class="w-16 h-16 mx-auto text-gray-400 transition-colors duration-200" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900 transition-colors duration-200">No se encontraron
                    registros</h3>
                <p class="mt-2 text-gray-500 transition-colors duration-200">
                    @if($search || $actionFilter || $userFilter || $dateFrom || $dateTo)
                    Intenta ajustar los filtros para ver más resultados.
                    @else
                    No hay registros de auditoría en el sistema.
                    @endif
                </p>
                @if($search || $actionFilter || $userFilter || $dateFrom || $dateTo)
                <button wire:click="resetFilters"
                    class="px-4 py-2 mt-4 text-sm text-white transition-colors duration-200 bg-indigo-600 rounded-lg hover:bg-indigo-700">
                    Limpiar filtros
                </button>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Modal de confirmación para eliminar logs antiguos -->
    <div x-data="{ showModal: false, showSuccessModal: false, deletedCount: 0 }"
        @open-delete-modal.window="showModal = true"
        @show-success-modal.window="deletedCount = $event.detail.count; showSuccessModal = true"
        x-show="showModal || showSuccessModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;">

        <!-- Modal de confirmación -->
        <div x-show="showModal"
            class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div
                class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div
                            class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                Eliminar Logs Antiguos
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    ¿Deseas descargar una copia de seguridad antes de eliminar los logs antiguos
                                    (mayores a 3 meses)?
                                </p>
                                <p class="mt-2 text-sm text-gray-500">
                                    Se generará un archivo CSV con todos los logs antiguos para que puedas conservarlos.
                                </p>
                                <p class="mt-2 text-sm text-yellow-600">
                                    <strong>Nota:</strong> Si hay muchos logs, la descarga puede tomar varios minutos.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="deleteOldLogsWithBackup" @click="showModal = false" type="button"
                        class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Descargar y Eliminar
                    </button>
                    <button wire:click="deleteOldLogs" @click="showModal = false" type="button"
                        class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-red-700 bg-red-100 border border-transparent rounded-md shadow-sm hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Eliminar sin descargar
                    </button>
                    <button @click="showModal = false" type="button"
                        class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de éxito -->
        <div x-show="showSuccessModal"
            class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div
                class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div
                            class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-green-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                Logs Eliminados
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500"
                                    x-text="`Se eliminaron ${deletedCount} logs antiguos correctamente.`">
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button @click="showSuccessModal = false" type="button"
                        class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>