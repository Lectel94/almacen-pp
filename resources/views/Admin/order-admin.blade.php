<x-app-admin>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Orders Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">
                <h1>{{ __('store.ordenes') }}</h1>

                <div class="flex justify-end mb-4">
                    <a href="{{ route('admin-by-order') }}"
                        class="px-4 py-2 font-semibold text-white bg-gray-500 rounded hover:bg-gray-700">
                        {{ __('store.new_orden') }}
                    </a>


                </div>


                <livewire:order-table />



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
                                Livewire.dispatch('dell')
                            }
                        });

                    });

                    Livewire.on('verif_swal_cancelar', function(data) {

                        Swal.fire({
                            title: '{{ __('store.estas_seguro') }}',
                            text: '{{ __('store.no_revertir') }}',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444', // color rojo
                            cancelButtonColor: '#6b7280',   // color gris
                            confirmButtonText: '{{ __('store.si_continuar') }}',
                            cancelButtonText: '{{ __('store.btn_cancelar') }}'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Aquí ejecutas la acción de eliminación
                                // Ejemplo: emitir a Livewire, hacer una petición fetch, etc.
                                Livewire.dispatch('status_cancel')
                            }
                        });

                    });




                    function imprimirOrden(codigoOrden) {
                        // Obtener el contenido del div que quieres imprimir
                        const contenido = document.getElementById('contenidoImprimir' + codigoOrden);
                        if (!contenido) {
                            alert('No se encontró el contenido para la orden ' + codigoOrden);
                            return;
                        }

                        // Crear un div temporal y limpiar contenido no deseado
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = contenido.innerHTML;

                        // Eliminar imágenes si no quieres que se impriman
                        tempDiv.querySelectorAll('img').forEach(img => img.remove());

                        // Crear una nueva ventana para la impresión
                        const ventanaImprimir = window.open('', '', 'height=600,width=800');

                        // Escribir en la nueva ventana
                        ventanaImprimir.document.write('<html><head><title>Imprimir Orden</title>');
                        ventanaImprimir.document.write('<style>');
                        ventanaImprimir.document.write(`
                            table { width: 100%; border-collapse: collapse; }
                            th, td { border: 1px solid #ccc; padding: 8px; }
                        `);
                        ventanaImprimir.document.write('</style>');
                        ventanaImprimir.document.write('</head><body>');
                        // Agregar solo el contenido limpio
                        ventanaImprimir.document.write(tempDiv.innerHTML);
                        {{--  ventanaImprimir.document.write('</body></html>');  --}}

                        // Cerrar y mandar a imprimir
                        ventanaImprimir.document.close();
                        ventanaImprimir.print();
                        }

                </script>
                @endpush
            </div>
        </div>
    </div>
</x-app-admin>