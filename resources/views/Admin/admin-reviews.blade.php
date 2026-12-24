<x-app-admin>

    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Reviews Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <link rel="stylesheet" href="{{asset('/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('/css/style-organic.css')}}">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">
                <h1>{{ __('store.reviews') }}</h1>
                <livewire:review-manager />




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
                    let currentCategoryId = null;

                    window.addEventListener('edit-category', event => {
                        currentCategoryId = event.detail.id;
                        document.getElementById('editName').value = event.detail.name;
                        document.getElementById('editModal').classList.remove('hidden');
                    });

                    function saveCategory() {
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