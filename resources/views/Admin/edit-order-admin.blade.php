<x-app-admin>
    <!-- Libraries Stylesheet -->
    <link href="{{asset('/lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('/css/bootstrap.min.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('/css/style.css')}}">
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('store.editar_orden_admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">

                <livewire:admin-edit-order />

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


                    

                    Livewire.on('swal-edit-same', function(data) {
                    Swal.fire({
                        text: data[0].title,
                        icon: data[0].icon,
                        confirmButtonText: '{{ __('store.btn_aceptar') }}',
                        timer: data[0].timer, // en milisegundos
                        timerProgressBar: true,
                        allowOutsideClick: false, // opcional, para que no cierre clickeando fuera

                        // Esto se ejecuta cuando la alerta termina, ya sea por tiempo o cierre
                    }).then((result) => {
                        // Cuando la alerta se cierra o el usuario hace clic en aceptar
                        window.location.href = "{{ route('admin-order') }}"; // Cambia por tu ruta
                    });
                });


                    Livewire.on('swal-redirect', function(data) {
                    Swal.fire({
                        text: data[0].title,
                        icon: data[0].icon,
                        confirmButtonText: '{{ __('store.btn_aceptar') }}',
                        timer: data[0].timer, // en milisegundos
                        timerProgressBar: true,
                        allowOutsideClick: false, // opcional, para que no cierre clickeando fuera

                        // Esto se ejecuta cuando la alerta termina, ya sea por tiempo o cierre
                    }).then((result) => {
                        // Cuando la alerta se cierra o el usuario hace clic en aceptar
                        window.location.href = "{{ route('admin-order') }}"; // Cambia por tu ruta
                    });
                });




                </script>
                // En tu vista admin-edit-order.blade.php, agrega este script
                
                @endpush
            </div>
        </div>
    </div>
</x-app-admin>