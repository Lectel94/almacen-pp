<style>
    /* Ejemplo si el icono tiene clase 'powergrid-search-icon' */
    .h-5 w-5 text-pg-primary-300 {
        display: none;
    }
</style>
<x-app-admin>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Users Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-10">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">
                <h1>{{ __('store.usuarios') }}</h1>
                {{-- Botón para abrir el reporte (solo Admin) --}}
                @role('Admin')
                <div class="flex justify-end mb-4">
                    <button type="button" onclick="Livewire.dispatch('open-vendedor-sales-modal')"
                        class="px-4 py-2 text-white bg-green-600 rounded hover:bg-green-700">
                        <i class="mr-1 fas fa-chart-line"></i>
                        {{ __('Ventas por Vendedor') }}
                    </button>
                </div>
                @endrole
                {{-- @livewire('users') --}}
                <livewire:add-user />
                <livewire:user-table />
                <livewire:assign-clients-modal />
                <livewire:vendedor-sales-modal />
                <div id="editModal"
                    class="fixed inset-0 flex items-center justify-center hidden bg-gray-600 bg-opacity-50">
                    <div class="p-4 bg-white rounded">
                        <h2 class="mb-4 text-lg font-semibold">Editar usuario</h2>
                        <form {{-- aquí tu formulario --}}>
                            <input type="text" id="editName" class="w-full p-2 mb-4 border" placeholder="Nombre">
                            <button type="button" onclick="saveUser()"
                                class="px-4 py-2 text-white bg-blue-500 rounded">Guardar</button>
                            <button type="button" onclick="closeModal()"
                                class="px-4 py-2 ml-2 bg-gray-300 rounded">Cancelar</button>
                        </form>
                    </div>
                </div>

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
                    // Logo del ejemplo
                    let currentUserId = null;

                    window.addEventListener('edit-user', event => {
                        currentUserId = event.detail.id;
                        document.getElementById('editName').value = event.detail.name;
                        document.getElementById('editModal').classList.remove('hidden');
                    });

                    function saveUser() {
                        const name = document.getElementById('editName').value;
                        // Aquí puedes hacer una llamada AJAX o emitir un evento para guardar
                        alert('Guardando ' + name);
                        closeModal();
                    }

                    function closeModal() {
                        document.getElementById('editModal').classList.add('hidden');
                    }
                </script>
                @endpush
            </div>
        </div>
    </div>
</x-app-admin>