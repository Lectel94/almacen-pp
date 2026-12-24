<div>



    <!-- Modal -->



    <livewire:admin-products-by-category />

    <livewire:product-card />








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
    </script>
    @endpush

</div>