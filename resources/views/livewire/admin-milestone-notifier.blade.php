<div>
    @if(count($notifications) > 1)
    <div class="fixed z-50 bottom-4 right-4">
        <button wire:click="markAllAsShown"
            class="px-4 py-2 text-sm text-white bg-gray-500 rounded-lg hover:bg-gray-600">
            Limpiar todas las notificaciones ({{ count($notifications) }})
        </button>
    </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Pasar las notificaciones a JavaScript de forma segura
            const notifications = @json($notifications);

            notifications.forEach((notification, index) => {
                setTimeout(() => {
                    showNotification(notification);
                }, index * 800); // Delay entre notificaciones
            });

            function showNotification(notification) {
                const totalOrders = notification.total_orders || 0;
                const milestone = notification.milestone || 0;
                const order = notification.order || {};
                const orderNumber = order.number || 'N/A';
                const firstName = order.first_name || 'N/A';
                const lastName = order.last_name || '';
                const orderId = notification.order_id;

                const htmlContent =
                    '<strong>Se han alcanzado las ' + totalOrders + ' órdenes en total</strong><br>' +
                    '<span style="text-align: left; margin-top: 10px; font-size: 0.9em;">' +
                    '<strong>Hito:</strong> ' + milestone + ' órdenes<br>' +
                    '<strong>Orden:</strong> #' + orderNumber + '<br>' +
                    '<strong>Cliente:</strong> ' + firstName + ' ' + lastName +
                    '</span>';

                Swal.fire({
                    icon: 'success',
                    title: '🎉 ¡Hito Alcanzado! 🎉',
                    html: htmlContent,
                    showCancelButton: true,
                    confirmButtonText: '👁️ Ver Orden',
                    cancelButtonText: '❌ Cerrar',
                    showDenyButton: true,
                    denyButtonText: '✅ Entendido',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    denyButtonColor: '#3b82f6',
                    width: 600
                }).then((result) => {
                    // Siempre marcar como vista
                    markAsShown(notification.id);

                    if (result.isConfirmed && orderId) {
                        window.location.href = `/Admin/Orders/`;
                    }
                });
            }

            function markAsShown(notificationId) {
                // Método 1: Livewire dispatch (preferido)
                if (window.Livewire) {
                    Livewire.dispatch('markAsShown', { notificationId: notificationId });
                    return;
                }

                // Método 2: Fetch fallback
                fetch('/livewire/message/admin-milestone-notifier', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        updates: [{
                            type: 'callMethod',
                            payload: {
                                method: 'markAsShown',
                                params: [notificationId]
                            }
                        }]
                    })
                }).catch(error => {
                    console.error('Error marcando notificación:', error);
                });
            }
        });
    </script>
</div>