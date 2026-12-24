<style>
    /* Ejemplo si el icono tiene clase 'powergrid-search-icon' */
    .h-5 w-5 text-pg-primary-300 {
        display: none;
    }
</style>
<x-app-admin>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">

        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-10">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">
                <h1>{{ __('store.roles') }}</h1>
                {{-- @livewire('users') --}}
                <livewire:add-role />
                <livewire:role-table />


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
                                Livewire.dispatch('dell');
                            }
                        });

                    });

                </script>
                @endpush
            </div>
        </div>
    </div>
</x-app-admin>