<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Store2') }}
        </h2>
    </x-slot> --}}


    <!-- Page Header Start -->
    <div class="container-fluid page-header wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="mb-3 display-3 animated slideInDown">{{ __('store.orden_succes') }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a class="text-body" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-dark active" aria-current="page">{{ __('store.orden_succes')
                        }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="py-12">

        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">



                <h1 class="alert-info">{{ __('store.text_ordenes_1') }} {{ $order->number }} {{
                    __('store.text_ordenes_2') }}
                </h1>

                <a href="{{ route('my-orders') }}"
                    class="block w-full px-4 py-2 font-semibold text-center text-white bg-green-600 rounded hover:bg-green-700">
                    {{ __('store.mis_ordenes') }}
                </a>


                @push('js-livewire')
                <script>

                </script>
                @endpush
            </div>
        </div>
    </div>
</x-app-layout>