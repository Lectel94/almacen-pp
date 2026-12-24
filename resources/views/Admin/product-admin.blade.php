<x-app-admin>
    <style>
        @keyframes progress {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        .animate-progress {
            animation: progress 1.5s linear infinite;
            width: 100%;
        }

        /* Agregar en tu archivo CSS */
        .swal-wide {
            max-width: 95% !important;
            width: 95% !important;
        }

        .swal-html-container {
            overflow: visible !important;
            padding: 0 !important;
        }

        .history-row:hover {
            background-color: rgba(0, 0, 0, 0.02) !important;
            transition: background-color 0.2s;
        }
    </style>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Produts Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 2%;">
                <h1>{{ __('store.productos') }}</h1>



                @if(!auth()->user()->hasRole('Almacen'))
                <div class="flex justify-end mb-4">
                    <a href="{{ route('offer.index') }}"
                        class="px-4 py-2 font-semibold text-white bg-blue-500 rounded hover:bg-blue-700">
                        {{ __('store.gest_offer') }}
                    </a>
                </div>
                <br>
                <br>
                <livewire:add-product />
                @endif

                <livewire:product-table />

                @if(!auth()->user()->hasRole('Almacen'))
                <livewire:edit-product />
                @endif







                @push('js-livewire')
                <script>
                    Livewire.on('swal', function(data) {

                        Swal.fire({
                        text: data[0].title,
                        icon: data[0].icon,
                        confirmButtonText: '{{ __('store.btn_aceptar') }}',
                        timer:data[0].timer, // en milisegundos // Tiempo en milisegundos (5 segundos)
                        timerProgressBar: true, // Muestra la barra de progreso del tiempo
                        });


                    });


                    Livewire.on('show_history', function(data) {
                    // Asegúrate que data[0].p tenga los datos
                    const productName = data[0].p.name;
                    const productStock = data[0].p.stock;
                    const history = data[0].history;

                    function formatearFecha(fechaStr) {
                        const fecha = new Date(fechaStr);
                        return fecha.toLocaleString(undefined, {
                            day: 'numeric', month: 'long', year: 'numeric',
                            hour: '2-digit', minute: '2-digit'
                        });
                    }

                    function capitalize(str) {
                        return str.charAt(0).toUpperCase() + str.slice(1);
                    }

                    // Función para obtener el color del texto basado en el color de fondo
                    function getTextColor(hexColor) {
                        if (!hexColor) return '#ffffff';
                        // Convertir hex a rgb
                        let r, g, b;
                        if (hexColor.startsWith('#')) {
                            const hex = hexColor.replace('#', '');
                            if (hex.length === 3) {
                                r = parseInt(hex[0] + hex[0], 16);
                                g = parseInt(hex[1] + hex[1], 16);
                                b = parseInt(hex[2] + hex[2], 16);
                            } else {
                                r = parseInt(hex.substr(0, 2), 16);
                                g = parseInt(hex.substr(2, 2), 16);
                                b = parseInt(hex.substr(4, 2), 16);
                            }
                        } else {
                            return '#ffffff';
                        }
                        // Calcular luminosidad
                        const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
                        return luminance > 0.5 ? '#000000' : '#ffffff';
                    }

                    // Encabezado con el nombre y stock
                    var html = `
                    <h3>📦 ${productName}</h3>
                    <p><strong>Stock actual:</strong> ${productStock} unidades</p>
                    <hr>
                    <div style="overflow-x:auto; max-height: 500px; overflow-y: auto;">
                    <table style="width:100%; border-collapse: collapse; font-size: 14px;" border="1" cellpadding="6" cellspacing="0">
                    <thead style="position: sticky; top: 0; background: #f8f9fa; z-index: 10;">
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Cant</th>
                            <th>Stock Actual</th>
                            <th>Stock Después</th>
                            <th>Estado Orden</th>
                        </tr>
                    </thead>
                    <tbody>`;

                    // Añadir filas
                    history.forEach(item => {
                        // Color del status
                        const statusColor = item.status_color || '#6c757d';
                        const textColor = getTextColor(statusColor);

                        // Badge de estado
                        let statusBadge = `<span style="background: #e2e3e5; color: #383d41; padding: 2px 8px; border-radius: 4px; font-size: 11px;">Sin orden</span>`;
                        if (item.has_order) {
                            const statusName = item.status_name || 'Sin estado';
                            let icon = '';
                            if (item.is_pending) icon = ' ';
                            else if (item.is_completed) icon = ' ';
                            else if (item.is_cancelled) icon = ' ';

                            statusBadge = `
                                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 2px;">
                                    <span style="background: ${statusColor}; color: ${textColor}; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 500;">
                                        ${icon}${statusName}
                                    </span>
                                    <span style="font-size: 10px; color: #6c757d;">
                                        Orden: ${item.order_number}
                                    </span>
                                </div>
                            `;
                        }

                        // Tipo de movimiento con color
                        let movementType = item.movement_type;
                        let typeColor = '#6c757d';
                        if (movementType === 'entrada') typeColor = '#28a745';
                        else if (movementType === 'salida') typeColor = '#dc3545';
                        else if (movementType === 'devolucion') typeColor = '#ffc107';
                        else if (movementType === 'ajuste') typeColor = '#17a2b8';

                        html += `
                        <tr >
                            <td style="white-space: nowrap;">${formatearFecha(item.created_at)}</td>
                            <td><span style="background: ${typeColor}; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px; display: inline-block;">${capitalize(movementType)}</span></td>
                            <td style="max-width: 200px; word-wrap: break-word; font-size: 12px;">${item.description || '-'}</td>
                            <td style="text-align: center; font-weight: bold;">${item.quantity}</td>
                            <td style="text-align: center;">${item.stock_actual}</td>
                            <td style="text-align: center;">${item.stock_despues}</td>
                            <td style="text-align: center;">${statusBadge}</td>
                        </tr>`;
                    });

                    html += `
                    </tbody>
                    </table>
                    </div>
                    <br>
                    <div style="font-size: 12px; color: #6c757d; text-align: center;">
                        Total de movimientos: ${history.length}
                    </div>`;

                    Swal.fire({
                        html: html,
                        icon: 'success',
                        confirmButtonText: '{{ __('store.btn_aceptar') }}',
                        width: '95%',
                        showCloseButton: true,
                        confirmButtonColor: '#3085d6',
                        customClass: {
                            popup: 'swal-wide',
                            htmlContainer: 'swal-html-container'
                        }
                    });
                });






                    Livewire.on('verif_swal', function(data) {

                        Swal.fire({
                            title: '{{ __('store.estas_seguro') }}',
                            text: '{{ __('store.no_revertir') }}',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444', // color rojo
                            cancelButtonColor: '#6b7280',   // color gris
                            confirmButtonText: '{{ __('store.si_eliminar') }}',
                            cancelButtonText: '{{ __('store.btn_cancelar') }}'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Aquí ejecutas la acción de eliminación
                                // Ejemplo: emitir a Livewire, hacer una petición fetch, etc.
                                Livewire.dispatch('dell');
                            }
                        });

                    });
                    // Logo del ejemplo
                    let currentProductId = null;



                    function DellSelect(){
                        Livewire.dispatch('bulkDelete', { tableName: 'product-table-24zj6z-table' });
                    }





                    // Escucha el evento

                        Livewire.on('updateBulkCounter', ({count}) => {
                            document.getElementById('count_check').innerHTML  = count;
                        });



                </script>
                @endpush
            </div>
        </div>
    </div>
</x-app-admin>