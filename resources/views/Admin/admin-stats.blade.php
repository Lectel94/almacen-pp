<x-app-admin>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">

        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg p-[3%]">

                <!-- Título principal -->
                <h1 class="mb-4 text-3xl font-bold"> {{ __('store.panel_admin_stats') }} </h1>



                <livewire:sales-statistics />


                @push('js-livewire')
                <script>
                    console.log('siiiiiiii')


                </script>
                @endpush


            </div>
        </div>
    </div>


</x-app-admin>