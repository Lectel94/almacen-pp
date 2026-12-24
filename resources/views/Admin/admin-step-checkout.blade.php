<x-app-admin>
    <!-- Libraries Stylesheet -->
    <link href="{{asset('/lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('/css/bootstrap.min.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('/css/style.css')}}">
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Store2') }}
        </h2>
    </x-slot>

    <!-- Single Page Header End -->
    <div class="py-12">

        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">


                <div class="float-end">
                    @livewire('admin-cart')
                </div>


                <livewire:admin-step-checkout />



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
                                title: '{{ __('store.problema_stock') }}',
                                html: messages,
                            });
                        } else {
                            // Otra opción si messages no existe
                            Swal.fire({
                                icon: 'warning',
                                title: '{{ __('store.problema_stock') }}',
                                text: '{{ __('store.productos_sin_stock') }}',
                            });
                        }
                    });
                </script>
                @endpush
            </div>
        </div>
    </div>
</x-app-admin>