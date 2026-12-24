<x-app-layout>
    <!-- Page Header Start -->
    <div class="container-fluid page-header wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="mb-3 display-3 animated slideInDown">{{ __('store.editar_orden_admin') }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a class="text-body" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-dark active" aria-current="page">{{
                        __('store.editar_orden_admin') }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->
    <div class="py-12">

        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">


                <livewire:edit-order :orderId="$orderId" />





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
                        window.location.href = "{{ route('my-orders') }}"; // Cambia por tu ruta
                    });
                });



                Livewire.on('swal_no_modif', function(data) {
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
                        window.location.href = "{{ route('my-orders') }}"; // Cambia por tu ruta
                    });
                });







                </script>
                @endpush
            </div>
        </div>
    </div>
    </x-app-admin>