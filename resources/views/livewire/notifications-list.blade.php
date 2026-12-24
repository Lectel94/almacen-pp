{{-- resources/views/livewire/notifications-list.blade.php --}}
<div class="min-h-screen py-4 bg-gray-50 sm:py-6">
    <div class="px-3 mx-auto max-w-7xl sm:px-4 lg:px-6">
        <!-- Header Principal -->
        <div class="mb-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <!-- Título y descripción -->
                <div class="text-center sm:text-left">
                    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">{{ __('store.all_notifications') }}</h1>
                    <p class="mt-1 text-sm text-gray-600 sm:text-base">{{ __('store.manage_notifications') }}</p>
                </div>

                <!-- Contadores -->
                <div class="flex justify-center gap-3 sm:justify-start">
                    <div class="flex items-center px-3 py-2 text-blue-700 border border-blue-200 rounded-lg bg-blue-50">
                        <span class="w-2 h-2 mr-2 bg-blue-500 rounded-full"></span>
                        <span class="text-sm font-medium">{{ $unreadCount }} {{ __('store.unread_count') }}</span>
                    </div>
                    <div class="flex items-center px-3 py-2 text-gray-700 border border-gray-200 rounded-lg bg-gray-50">
                        <span class="text-sm font-medium">{{ $totalCount }} {{ __('store.total') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de Control - Filtros y Acciones -->
        <div class="p-4 mb-6 bg-white border border-gray-200 shadow-sm rounded-xl">
            <div class="space-y-4 lg:space-y-0 lg:grid lg:grid-cols-12 lg:gap-4 lg:items-end">
                <!-- Columna 1: Filtros -->
                <div class="lg:col-span-8">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Filtro por estado -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">
                                <i class="mr-1 text-gray-400 fas fa-filter"></i>
                                {{ __('store.filter_by_status') }}
                            </label>
                            <select wire:model.live="filter"
                                class="w-full text-sm border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-base">
                                <option value="all">{{ __('store.filter_all') }}</option>
                                <option value="unread">{{ __('store.filter_unread') }}</option>
                                <option value="read">{{ __('store.filter_read') }}</option>
                            </select>
                        </div>

                        <!-- Búsqueda -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">
                                <i class="mr-1 text-gray-400 fas fa-search"></i>
                                {{ __('store.search') }}
                            </label>
                            <div class="relative">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    placeholder="{{ __('store.search_placeholder') }}"
                                    class="w-full py-2 pl-10 pr-3 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-base">
                                <div class="absolute inset-y-0 flex items-center pl-3 pointer-events-none right-2">
                                    <i class="text-gray-400 fas fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna 2: Acciones -->
                <div class="lg:col-span-4">
                    <div class="flex flex-col gap-2 sm:flex-row">
                        @if($unreadCount > 0)
                        <button wire:click="markAllAsRead" wire:confirm="{{ __('store.mark_all_read_confirm') }}"
                            class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors text-sm font-medium">
                            <i class="mr-2 text-sm fas fa-check-double"></i>
                            <span class="hidden xs:inline">{{ __('store.mark_all_read') }}</span>
                            <span class="xs:hidden">{{ __('store.mark_all') }}</span>
                        </button>
                        @endif

                        @if($filter === 'read' || $filter === 'all')
                        <button wire:click="clearAllRead" wire:confirm="{{ __('store.clear_read_confirm') }}"
                            class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors text-sm font-medium">
                            <i class="mr-2 text-sm fas fa-trash"></i>
                            <span class="hidden xs:inline">{{ __('store.clear_read') }}</span>
                            <span class="xs:hidden">{{ __('store.delete') }}</span>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Notificaciones - VERSIÓN ULTRA COMPACTA -->
        <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">
            @forelse($notifications as $notification)
            <div
                class="border-b border-gray-100 last:border-b-0 hover:bg-gray-50 transition-colors duration-150 {{ $notification->unread() ? 'bg-blue-50 border-l-2 border-l-blue-500' : 'border-l-2 border-l-transparent' }}">
                <div class="p-2 sm:p-3">
                    <!-- Línea 1: Tipo, estado, usuario, fecha y acciones -->
                    <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
                        <!-- Información izquierda -->
                        <div class="flex flex-wrap items-center flex-1 min-w-0 gap-2">
                            <!-- Tipo y estado -->
                            <div class="flex items-center gap-1">
                                @if($notification->unread())
                                <div class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse flex-shrink-0"></div>
                                @else
                                <div class="w-1.5 h-1.5 bg-green-500 rounded-full flex-shrink-0"></div>
                                @endif
                                <span class="text-sm font-medium text-gray-900 truncate max-w-[120px] sm:max-w-none">
                                    {{ $notification->data['action'] ?? __('store.system_notification') }}
                                </span>
                            </div>

                            <!-- Usuario -->
                            <div class="flex items-center text-xs text-gray-500">
                                <i class="w-3 h-3 mr-1 text-gray-400 fas fa-user"></i>
                                <span class="truncate max-w-[80px] sm:max-w-none">
                                    {{ $notification->data['user_name'] ?? __('store.system') }}
                                </span>
                            </div>

                            <!-- Fecha -->
                            <div class="flex items-center text-xs text-gray-500">
                                <i class="w-3 h-3 mr-1 text-gray-400 fas fa-clock"></i>
                                <span class="whitespace-nowrap">{{ $notification->created_at->format('d/m H:i')
                                    }}</span>
                            </div>
                        </div>

                        <!-- Acciones derecha -->
                        <div class="flex items-center flex-shrink-0 gap-1">
                            @if($notification->unread())
                            <button wire:click="markAsRead('{{ $notification->id }}')"
                                class="inline-flex items-center p-1 text-green-600 transition-colors rounded bg-green-50 hover:bg-green-100 focus:outline-none focus:ring-1 focus:ring-green-500"
                                title="{{ __('store.mark_as_read') }}">
                                <i class="text-xs fas fa-check"></i>
                            </button>
                            @endif

                            <button wire:click="deleteNotification('{{ $notification->id }}')"
                                wire:confirm="{{ __('store.delete_confirm') }}"
                                class="inline-flex items-center p-1 text-red-600 transition-colors rounded bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-1 focus:ring-red-500"
                                title="{{ __('store.delete') }}">
                                <i class="text-xs fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Línea 2: Descripción -->
                    <div class="flex items-start">
                        <p class="text-xs leading-relaxed text-gray-600 line-clamp-2 sm:text-sm">
                            {{ $notification->data['description'] ?? __('store.no_description') }}
                        </p>
                    </div>
                </div>
            </div>
            @empty
            <!-- Estado vacío -->
            <div class="py-12 text-center sm:py-16">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full">
                    <i class="text-2xl text-gray-400 fas fa-bell-slash"></i>
                </div>
                <h3 class="mb-2 text-lg font-medium text-gray-900 sm:text-xl">{{ __('store.no_notifications') }}</h3>
                <p class="max-w-md mx-auto text-sm text-gray-500 sm:text-base">{{ __('store.no_notifications_filtered')
                    }}</p>
            </div>
            @endforelse
        </div>

        <!-- Paginación -->
        @if($notifications->hasPages())
        <div class="mt-6 sm:mt-8">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>