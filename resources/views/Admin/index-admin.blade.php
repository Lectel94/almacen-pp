<x-app-admin>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800"></h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-10xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg p-[3%]">
                <h1 class="mb-4 text-3xl font-bold">{{ __('store.panel_admin_stats') }}</h1>

                <div class="p-6 bg-white border-b border-gray-200">
                    <livewire:sales-statistics />
                </div>
            </div>
        </div>
    </div>

    @push('js-livewire')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // TomSelect en los filtros multi-select.
            // Nota: los <select> están dentro de contenedores con wire:ignore,
            // por lo que Livewire no re-renderiza el DOM.
            // Los valores se sincronizan al cambiar via wire:model (Livewire escucha 'change').
            const customerEl = document.getElementById('customerIds');
            if (customerEl && !customerEl.tomselect) {
                new TomSelect(customerEl, { maxItems: 10, plugins: ['remove_button'] });
            }

            const productEl = document.getElementById('productsIds');
            if (productEl && !productEl.tomselect) {
                new TomSelect(productEl, { maxItems: 10, plugins: ['remove_button'] });
            }
        });
    </script>
    @endpush
</x-app-admin>