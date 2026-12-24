{{-- resources/views/livewire/notification-bell.blade.php --}}
<div class="relative" x-data="{ open: @entangle('showDropdown') }">
    <style>
        .notification-dropdown {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-height: 70vh;
        }

        .notification-list {
            max-height: 50vh;
            overflow-y: auto;
        }

        .notification-list::-webkit-scrollbar {
            width: 6px;
        }

        .notification-list::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .notification-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .notification-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .pagination-container {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 640px) {
            .notification-dropdown-mobile {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 90vw;
                max-width: 350px;
                max-height: 80vh;
            }

            .notification-list-mobile {
                max-height: 60vh;
            }
        }

        .unread-dot {
            width: 8px;
            height: 8px;
            background: #3b82f6;
            border-radius: 50%;
            margin-right: 8px;
            margin-top: 8px;
        }

        .notification-unread {
            background: #f0f9ff;
        }

        .notification-read {
            background: white;
        }

        .notification-title-unread {
            color: #1e40af;
        }

        .notification-title-read {
            color: #4b5563;
        }

        .notification-time-unread {
            color: #6b7280;
        }

        .notification-time-read {
            color: #9ca3af;
        }
    </style>

    <button wire:click="toggleDropdown"
        class="relative p-3 text-gray-600 transition duration-200 ease-in-out rounded-full hover:text-blue-600 focus:outline-none hover:bg-blue-50">
        <i class="text-xl fas fa-bell"></i>
        @if($unreadCount > 0)
        <span
            class="absolute flex items-center justify-center w-6 h-6 text-xs text-white bg-red-500 rounded-full -top-1 -right-1 animate-pulse">
            {{ $unreadCount }}
        </span>
        @endif
    </button>

    @if($showDropdown)
    <div class="absolute right-0 z-50 mt-2 bg-white border border-gray-200 shadow-xl rounded-xl notification-dropdown sm:w-96 w-80 notification-dropdown-mobile"
        x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95" @click.away="open = false" x-cloak>

        <!-- Header -->
        <div
            class="sticky top-0 z-10 p-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="mr-2 text-blue-600 fas fa-bell"></i>
                    <h3 class="font-bold text-gray-800">{{ __('store.notifications') }}</h3>
                    @if($unreadCount > 0)
                    <span class="px-2 py-1 ml-2 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                        {{ $unreadCount }} {{ __('store.unread_count') }}
                    </span>
                    @endif
                </div>
                @if($unreadCount > 0)
                <button wire:click="markAllAsRead"
                    class="text-sm font-semibold text-blue-600 transition duration-150 ease-in-out hover:text-blue-800"
                    title="{{ __('store.mark_all_read') }}" wire:confirm="{{ __('store.mark_all_read_confirm') }}">
                    <i class="mr-1 fas fa-check-double"></i>
                    <span class="hidden sm:inline">{{ __('store.mark_all_read') }}</span>
                    <span class="sm:hidden">{{ __('store.mark_all') }}</span>
                </button>
                @endif
            </div>
        </div>

        <!-- Lista de notificaciones -->
        <div class="notification-list notification-list-mobile">
            @forelse($notifications as $notification)
            <div class="p-3 border-b border-gray-100 cursor-pointer transition-all duration-200 ease-in-out {{ $notification->unread() ? 'notification-unread' : 'notification-read' }}"
                wire:click="markAsRead('{{ $notification->id }}')">
                <div class="flex items-start">
                    @if($notification->unread())
                    <div class="flex-shrink-0 mt-1 unread-dot"></div>
                    @else
                    <div class="flex-shrink-0 w-2 mr-2"></div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-2">
                            <span
                                class="{{ $notification->unread() ? 'notification-title-unread' : 'notification-title-read' }} text-sm font-semibold truncate">
                                {{ $notification->data['action'] ?? __('store.system_notification') }}
                            </span>
                            <span
                                class="{{ $notification->unread() ? 'notification-time-unread' : 'notification-time-read' }} text-xs font-medium whitespace-nowrap ml-2">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <p class="mb-2 text-sm leading-relaxed text-gray-600 line-clamp-2">
                            {{ $notification->data['description'] ?? __('store.no_description') }}
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-gray-500">
                                <i class="mr-1 fas fa-user"></i>
                                <span class="truncate max-w-20 sm:max-w-24">{{ $notification->data['user_name'] ??
                                    __('store.system') }}</span>
                            </div>

                            @if($notification->unread())
                            <span
                                class="flex-shrink-0 px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">
                                {{ __('store.new') }}
                            </span>
                            @else
                            <span class="flex-shrink-0 text-xs text-gray-400">
                                <i class="mr-1 text-green-500 fas fa-check"></i>
                                <span class="hidden sm:inline">{{ __('store.read') }}</span>
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <div class="flex flex-col items-center">
                    <i class="mb-3 text-3xl text-gray-300 fas fa-bell-slash sm:text-4xl"></i>
                    <p class="text-sm font-medium text-gray-400 sm:text-base">{{ __('store.no_notifications') }}</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Footer con link para ver todas -->
        <div class="p-3 border-t border-gray-100 pagination-container rounded-b-xl">
            <div class="flex items-center justify-between">
                <!-- Link para ver todas las notificaciones -->
                <a href="{{ route('notifications.index') }}"
                    class="flex items-center px-3 py-2 text-sm font-medium text-blue-600 transition duration-150 ease-in-out rounded-lg bg-blue-50 hover:bg-blue-100 hover:text-blue-800">
                    <i class="mr-2 fas fa-list"></i>
                    {{ __('store.view_all_notifications') }}
                </a>

                <!-- Paginación -->
                @if($notifications->hasPages())
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-500">
                        {{ __('store.page') }} {{ $notifications->currentPage() }}
                    </span>
                    <div class="flex space-x-1">
                        @if($notifications->onFirstPage())
                        <span class="px-2 py-1 text-xs text-gray-400 bg-gray-100 rounded">{{ __('store.previous')
                            }}</span>
                        @else
                        <button wire:click="previousPage"
                            class="px-2 py-1 text-xs text-blue-600 rounded bg-blue-50 hover:bg-blue-100">
                            {{ __('store.previous') }}
                        </button>
                        @endif

                        @if($notifications->hasMorePages())
                        <button wire:click="nextPage"
                            class="px-2 py-1 text-xs text-blue-600 rounded bg-blue-50 hover:bg-blue-100">
                            {{ __('store.next') }}
                        </button>
                        @else
                        <span class="px-2 py-1 text-xs text-gray-400 bg-gray-100 rounded">{{ __('store.next') }}</span>
                        @endif
                    </div>
                </div>
                @else
                <span class="text-xs text-gray-500">
                    {{ $notifications->count() }} {{ __('store.notifications_count') }}
                </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>