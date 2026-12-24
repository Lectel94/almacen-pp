<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Store2') }}
        </h2>
    </x-slot> --}}

    <!-- Page Header Start -->
    <div class="container-fluid page-header wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="mb-3 display-3 animated slideInDown">{{ __('store.footer_checkout') }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a class="text-body" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-body" href="{{ route('step-cart') }}">{{
                            __('store.footer_shopping_cart') }}</a></li>
                    <li class="breadcrumb-item text-dark active" aria-current="page">{{
                        __('store.footer_checkout') }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->
    <div class="py-12">

        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">




                <livewire:step-checkout />



                @push('js-livewire')
                <script>
                    Livewire.on('swal', function(data) {

                        if(data[0].quantity){

                            let productId = data[0].productId;
                            let maxAllowed = data[0].quantity;
                            console.log(maxAllowed)

                            // Buscar el input correspondiente y actualizarlo

                            // Buscar el input correspondiente y actualizarlo
                            let input = document.querySelector(`input[data-product-id='${productId}']`);
                            if (input) {
                                input.value = parseInt(maxAllowed);
                            }
                        }


                        Swal.fire({
                        text: data[0].title,
                        icon: data[0].icon,
                        confirmButtonText: '{{ __('store.btn_aceptar') }}',
                        timer:data[0].timer, // en milisegundos // Tiempo en milisegundos (5 segundos)
                        timerProgressBar: true, // Muestra la barra de progreso del tiempo
                        });


                    });
                    Livewire.on('stock-problem', data => {

                        if (data[0].messages && Array.isArray(data[0].messages)) {

                            let messages = data[0].messages.join('<br>');
                            Swal.fire({
                                icon: 'warning',
                                title: "{{ __('store.problema_stock') }}",
                                html: messages,
                            });
                        } else {
                            // Otra opción si messages no existe
                            Swal.fire({
                                icon: 'warning',
                                title: "{{ __('store.problema_stock') }}",
                                text: "{{ __('store.no_hay_stock') }}",
                            });
                        }
                    });
                </script>
                @endpush
            </div>
        </div>
    </div>
    </x-app-admin>