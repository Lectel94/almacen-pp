<div class="p-4 bg-white rounded-lg shadow-sm md:p-6">
    <h3 class="mb-4 text-lg font-semibold text-gray-900"> {{ __('store.repo_orden') }} #{{ $order->id }} </h3>

    <div class="mb-4 row">
        <div class="mt-4 d-flex justify-content-end" style="text-align: end;">
            <a href="{{ route('admin-order') }}"
                class="px-4 py-2 text-white bg-green-500 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                {{ __('store.volver_list_orders') }}
            </a>
        </div>
    </div>
    <!-- Lista de productos de la orden -->
    <section class="mb-6">
        <h4 class="mb-3 text-sm font-semibold tracking-wide text-gray-700 uppercase">{{ __('store.products_orden') }}
        </h4>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.producto') }}</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.cantidad') }}</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->orderDetails as $item)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-700 ">{{ $item->product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700 ">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-sm ">
                            <button wire:click="startReplacement({{ $item->product_id }})"
                                class="px-4 py-2 text-white bg-gray-600 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                {{ __('store.btn_generar_repo') }}
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>


    <section class="mt-4">
        <h4 class="mb-3 text-sm font-semibold text-gray-700">{{ __('store.repo_realizadas') }}</h4>
        @if($replacements->isEmpty())
        <p class="text-sm text-gray-600">{{ __('store.orden_sin_repo') }}</p> @else <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.product_original') }}</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.product_remplazo') }}</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.cantidad') }}</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.reason') }}</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {{ __('store.acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200"> @foreach($replacements as $replacement) <tr>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $replacement->original_product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $replacement->replacement_product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $replacement->quantity }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $replacement->reason }}</td>
                        <td class="px-6 py-4 text-sm">
                            <button wire:click="confirmDelete({{ $replacement->id }})" aria-label="Eliminar reposición"
                                class="p-2 text-red-600 rounded-md hover:text-red-800 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr> @endforeach </tbody>
            </table>
        </div> @endif
    </section>

    <!-- Formulario de reposición -->
    @if($showForm)
    <!-- Modal Overlay y Contenedor -->
    <div class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6 bg-black bg-opacity-50" role="dialog"
        aria-modal="true" aria-label="Formulario de reposición">
        <div class="w-full max-w-2xl overflow-hidden bg-white border border-gray-200 rounded-lg shadow-xl">
            <!-- Cabecera del modal -->
            <div class="flex items-start justify-between p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('store.reponer') }}: {{
                    $selectedProduct->product->name }}</h3>
                <button type="button" aria-label="Cerrar" class="text-gray-500 hover:text-gray-700"
                    wire:click="resetForm"> <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg> </button>
            </div> <!-- Cuerpo del modal: formulario -->
            <div class="p-4">
                <form wire:submit.prevent="submitReplacement" class="space-y-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">
                            {{ __('store.product_remplazo') }}
                        </label>
                        <select wire:model="replacementProduct"
                            class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                            autofocus>
                            <option value="">{{ __('store.seleccione_producto') }}</option> @foreach($availableProducts
                            as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock }})
                            </option> @endforeach
                        </select> @error('replacementProduct') <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div> <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('store.cant_repo') }} (máx
                            {{
                            $selectedProduct->quantity }})</label> <input type="number" wire:model="quantity" min="1"
                            max="{{ $selectedProduct->quantity }}"
                            class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                        @error('quantity') <span class="text-sm text-red-600">{{ $message }}</span> @enderror </div>
                    <div> <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('store.motivo_repo')
                            }}</label>
                        <textarea wire:model="reason" rows="3"
                            class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                        @error('reason') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end space-x-2"> <button type="button" wire:click="resetForm"
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            {{ __('store.btn_cancelar') }} </button> <button type="submit"
                            class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('store.btn_generar_repo') }} </button> </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Agrega esto al final de tu componente, antes del último </div> -->
    @if($confirmingDeletion)
    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
        <div class="p-6 bg-white rounded-lg">
            <h4 class="mb-4 text-lg font-medium">{{ __('store.confirma_dell') }}</h4>
            <p>{{ __('store.seguro_dell') }}</p>
            <div class="flex justify-end mt-4 space-x-2">
                <button wire:click="$set('confirmingDeletion', false)" class="px-4 py-2 bg-gray-300 rounded">
                    {{ __('store.btn_cancelar') }}
                </button>
                <button wire:click="deleteReplacement" class="px-4 py-2 text-white bg-red-500 rounded">
                    {{ __('store.btn_eliminar') }}
                </button>
            </div>
        </div>
    </div>
    @endif
</div>