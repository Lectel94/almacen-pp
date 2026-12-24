<div>

    <h2>{{ __('store.editar_orden_admin') }}: {{ $orderNumber ?? 'N/A' }}</h2>
    <p>{{ __('store.usuario') }}: {{ $userId ? app\Models\User::find($userId)->name : 'Desconocido' }}</p>

    {{-- Botón para abrir modal y agregar producto --}}
    <button class="mb-3 btn btn-primary" wire:click="$set('showAddProductModal', true)">{{ __('store.agregar_producto')
        }}</button>

    {{-- Modal para agregar producto --}}



    @if($showAddProductModal)
    <div class="modal fade show"
        style="display:flex; background: rgba(0,0,0,0.5); z-index: 1050; height:100%; align-items:center; justify-content:center;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="p-4 bg-white rounded modal-content">
                <!-- Campo de búsqueda -->
                <input type="text" wire:model.live="searchProduct" class="form-control"
                    placeholder="{{ __('store.buscar') }}..." />

                <br>


                <!-- Lista de productos filtrados -->
                <select wire:model="newProductId" wire:change='SelectProduct()' class="mt-2 form-control"
                    style="width: 300px;">
                    <option value="">-- {{ __('store.seleccione') }} --</option>
                    @foreach($this->getFilteredProductsProperty() as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
                <div class="w-full bg-gray-300 rounded-full h-0.5 mt-2 overflow-hidden" wire:loading
                    wire:target="searchProduct">
                    <div class="bg-blue-400 h-0.5 animate-progress" style="width: 100%;"></div>
                </div>
                <br><br>
                <div class="gap-2 d-flex justify-content-end">
                    <button class="btn btn-success" wire:click="addProduct({{$newProductId}})" @if(!$newProductId)
                        disabled @endif>
                        {{ __('store.btn_aceptar') }}
                    </button>
                    <button class="btn btn-secondary" wire:click="$set('showAddProductModal', false)">{{
                        __('store.btn_cerrar') }}</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Lista de productos en la orden --}}
    <table class="table align-middle table-bordered">
        <thead class="table-light">
            <tr>
                <th>{{ __('store.producto') }}</th>
                <th>{{ __('store.cantidad') }}</th>
                <th>{{ __('store.precio') }}</th>
                <th>{{ __('store.precio_personalizado') }}</th>
                <th>{{ __('store.total') }}</th>
                <th>{{ __('store.acciones') }}</th>
            </tr>
        </thead>
        <tbody>
            @if($orderDetails && count($orderDetails) > 0)
            @foreach($orderDetails as $index => $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>
                    <input type="number" min="1" class="form-control"
                        wire:change="updateQuantity({{ $index }}, $event.target.value)"
                        wire:model.number="orderDetails.{{ $index }}.quantity">
                </td>
                <td>${{ number_format($item['unit_price'], 2,'.', '') }}</td>
                <td>
                    <input type="number" step="0.01" min="0" class="form-control"
                        wire:change="changePrice({{ $index }}, $event.target.value)"
                        wire:model.number="orderDetails.{{ $index }}.custom_price">
                </td>
                <td>${{ number_format($item['custom_price'] * $item['quantity'], 2,'.', '') }}</td>
                <td style="text-align: center">


                    <i class="cursor-pointer text-danger fas fa-trash" wire:click="removeProduct({{ $index }})"
                        wire:loading.attr="disabled"></i>
                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan="6" class="text-center">{{ __('store.no_hay_productos_orden') }}</td>
            </tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end"><strong>{{ __('store.total') }}:</strong></td>
                <td colspan="2">${{ number_format($total, 2,'.', '') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="form-check text-start">
        <p class="py-4 mb-0 text-dark">{{ __('store.aplicar_cupon') }}</p>
        <div class="mb-3 d-flex align-items-center">
            @if(!$appliedCoupon)
            <input type="text" class="form-control" placeholder="{{ __('store.entre_code') }}"
                wire:model.lazy="couponCode" />
            <i class="cursor-pointer fas fa-paper-plane ms-2 text-success" wire:click="applyCoupon"></i>
            @endif

        </div>
        @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
        <div class="mb-4 d-flex justify-content-between">
            @if($discountAmount > 0)
            <p class="text-success"> -${{
                number_format($discountAmount, 2,'.', '') }}</p>
            @endif
            @if($appliedCoupon)
            <i wire:click="removeCoupon()" class="cursor-pointer text-danger fas fa-trash"></i>
            @endif
        </div>


    </div>

    {{-- Botón para guardar cambios --}}
    <div class="mt-4 d-flex justify-content-end">
        <button class="btn btn-success" wire:click="confirmarOrden" wire:loading.attr="disabled">
            <span wire:loading.remove>{{ __('store.btn_guardar') }}</span>
            <span wire:loading wire:target="confirmarOrden" class="spinner-border spinner-border-sm" role="status"
                aria-hidden="true"></span>
            <span wire:loading wire:target="confirmarOrden" class="ms-2">{{ __('store.cargando') }}</span>
        </button>
    </div>


</div>