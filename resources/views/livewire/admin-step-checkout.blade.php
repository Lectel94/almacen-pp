<div>
    <!-- Checkout Page Start -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <h1 class="mb-4">{{ __('store.detalles_facturacion') }}</h1>
            <form wire:submit.prevent="proceedToCheckout">
                <div class="row g-5">
                    <!-- Datos de facturación -->
                    <div class="col-md-12 col-lg-6 col-xl-7">
                        @if(Auth::check() && Auth::user()->hasAnyRole(['Admin', 'Vendedor', 'Almacen']))
                        <div class="mb-4" x-data="customerSelector()" @keydown.escape="open = false"
                            x-on:click.away="open = false">
                            <label class="form-label">{{ __('store.seleccione_usuario') }}</label>

                            <div class="relative">
                                <!-- Input de búsqueda -->
                                <input id="error_user" name="error_user" type="text" x-model="query" @input="filter()"
                                    @focus="open = true; filter()" placeholder="{{ __('store.seleccione_usuario') }}"
                                    class="w-full p-2 border rounded form-control" x-ref="searchInput">

                                <!-- Select oculto para Livewire -->
                                <select id="user-select" wire:model="selectedCustomerId"
                                    wire:change="$dispatch('inputChanged')" class="hidden">
                                    <option value="">-- {{ __('store.seleccione') }} --</option>
                                    @foreach($customers as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>

                                <!-- Dropdown de resultados -->
                                <ul x-show="open" x-transition
                                    class="absolute z-10 w-full mt-1 overflow-auto bg-white border rounded shadow max-h-60"
                                    style="display: none;">
                                    <template x-for="customer in results" :key="customer.id">
                                        <li @click="select(customer)" class="px-2 py-1 cursor-pointer hover:bg-gray-200"
                                            x-text="customer.name"></li>
                                    </template>
                                </ul>
                            </div>

                            @error('selectedCustomerId')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                            @enderror
                        </div>

                        <script>
                            function customerSelector() {
                                        const initialCustomers = @json($customers->map(function($u) {
                                            return ['id' => $u->id, 'name' => $u->name];
                                        }));

                                        return {
                                            query: '',
                                            open: false,
                                            results: initialCustomers,


                                            init() {
                                                // Sincronizar con el valor seleccionado en Livewire si existe
                                                 const selectedId= @json(isset($selectedCustomerId) ? $selectedCustomerId : null);
                                                if (selectedId) {
                                                    const found = initialCustomers.find(c => c.id == selectedId);
                                                    if (found) {
                                                        this.query = found.name;
                                                    }
                                                }
                                                this.open = false;

                                            },



                                            filter() {
                                            const q = this.query.trim().toLowerCase();
                                            if (!q) {
                                                this.results = initialCustomers;
                                            } else {
                                                this.results = initialCustomers.filter(u => u.name.toLowerCase().includes(q));
                                            }
                                            },

                                            select(customer) {
                                                this.query = customer.name;
                                                this.selectedId = customer.id;
                                                this.open = false;

                                                this.$nextTick(() => {
                                                    // Actualizar Livewire
                                                    @this.set('selectedCustomerId', customer.id);
                                                    // Disparar evento
                                                    this.$dispatch('input-changed');
                                                });
                                            }




                                        }
                                    }
                        </script>
                        @endif
                        <div class="row">
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="my-3 form-label">{{ __('store.primer_nombre') }}<sup>*</sup></label>
                                    <input type="text" class="form-control" wire:model="firstName">
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="my-3 form-label">{{ __('store.segundo_nombre') }}<sup>*</sup></label>
                                    <input type="text" class="form-control" wire:model="lastName">
                                </div>
                            </div>
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.business') }}<sup>*</sup></label>
                            <input type="text" class="form-control" required wire:model="companyName">
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.direccion') }} <sup>*</sup></label>
                            <input type="text" class="form-control" required placeholder="House Number Street Name"
                                wire:model="address">
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.city') }}<sup>*</sup></label>
                            <input type="text" class="form-control" wire:model="city">
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.pais') }}<sup>*</sup></label>
                            <input type="text" class="form-control" wire:model="country">
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.codigo_postal') }}<sup>*</sup></label>
                            <input type="text" class="form-control" wire:model="postcode">
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.phone') }}<sup>*</sup></label>
                            <input type="tel" class="form-control" wire:model="mobile">
                        </div>
                        <div class="form-item">
                            <label class="my-3 form-label">{{ __('store.correo') }}<sup>*</sup></label>
                            <input type="email" class="form-control" required wire:model="email">
                        </div>
                        <div class="form-item">
                            <textarea wire:model="notes" name="text" class="form-control" spellcheck="false" cols="30"
                                rows="11" placeholder="{{ __('store.note_opcional') }}"></textarea>
                        </div>
                    </div>

                    <!-- Resumen y Totales -->
                    <div class="col-md-12 col-lg-6 col-xl-5">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('store.productos') }}</th>
                                        <th scope="col">{{ __('store.name') }}</th>
                                        <th scope="col">{{ __('store.precio') }}</th>
                                        <th scope="col">{{ __('store.cantidad') }}</th>
                                        <th scope="col">{{ __('store.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cartItems as $index => $item)
                                    <tr>
                                        <th scope="row">
                                            <div class="mt-2 d-flex align-items-center">
                                                <img src="{{ asset($item['product']->image_url ?  '/storage/'.$item['product']->image_url : 'img/logo3.png' )}}"
                                                    class="img-fluid rounded-circle" style="width: 90px; height: 90px;"
                                                    alt="">
                                            </div>
                                        </th>
                                        <td class="py-5">{{ $item['product']->name }}</td>
                                        <td class="py-5">${{
                                            number_format($this->PrecioProductoParaUsuario($item['product']), 2,'.', '')
                                            }}</td>
                                        <td class="py-5">
                                            <input type="number" wire:model.number="cartItems.{{ $index }}.quantity"
                                                value="{{ $item['quantity'] }}"
                                                data-product-id="{{ $item['product']->id }}"
                                                data-original-quantity="{{ $item['quantity'] }}"
                                                wire:change="updateQuantity({{ $item['product']->id }}, $event.target.value)"
                                                min="1" class="form-control form-control-sm" style="width:80px;">
                                        </td>
                                        <td class="py-5">
                                            ${{ number_format($this->PrecioProductoParaUsuario($item['product']), 2,'.',
                                            '') *
                                            $item['quantity']
                                            }}
                                        </td>
                                    </tr>
                                    @endforeach
                                    <!-- Subtotal -->
                                    <tr>

                                        <td class="py-5"></td>
                                        <td class="py-5"></td>
                                        <td class="py-5">
                                            <p class="py-3 mb-0 text-dark">{{ __('store.subtotal') }}</p>
                                        </td>
                                        <td class="py-5">
                                            <div class="py-3 border-bottom border-top">
                                                <p class="mb-0 text-dark">${{ number_format($subtotal, 2,'.', '') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Shipping -->
                                    <tr>

                                        <td class="py-5">
                                            <p class="py-4 mb-0 text-dark">{{ __('store.shipping') }}</p>
                                        </td>
                                        <td colspan="3" class="py-5">
                                            <div class="form-check text-start">

                                                <label class="form-check-label" for="Shipping-1">{{
                                                    __('store.pendiente') }}</label>
                                            </div>

                                        </td>
                                    </tr>
                                    <!-- Sección del cupón -->

                                    <tr>

                                        <td class="py-5">
                                            <p class="py-4 mb-0 text-dark">{{ __('store.aplicar_cupon') }}</p>
                                        </td>
                                        <td colspan="3" class="py-5">
                                            <div class="form-check text-start">
                                                <div class="mb-3 d-flex align-items-center">
                                                    @if(!$appliedCoupon)
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ __('store.entre_code') }}"
                                                        wire:model.lazy="couponCode" />
                                                    <i class="cursor-pointer fas fa-paper-plane ms-2 text-success"
                                                        wire:click="applyCoupon"></i>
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
                                                    <i wire:click="removeCoupon()"
                                                        class="cursor-pointer text-danger fas fa-trash"></i>
                                                    @endif
                                                </div>


                                            </div>

                                        </td>
                                    </tr>


                                    <!-- Total -->
                                    <tr>

                                        <td class="py-5">
                                            <p class="py-3 mb-0 text-dark text-uppercase">{{ __('store.total') }}</p>
                                        </td>
                                        <td class="py-5"></td>
                                        <td class="py-5"></td>
                                        <td class="py-5">
                                            <div class="py-3 border-bottom border-top">
                                                <p class="mb-0 text-dark">${{ number_format($total, 2,'.', '') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>





                        <!-- Botón de finalizar pedido -->
                        <div class="pt-4 text-center row g-4 align-items-center justify-content-center">
                            <button type="submit"
                                class="px-4 py-3 btn border-secondary text-uppercase w-100 text-primary">
                                {{ __('store.place_orden') }}
                            </button>


                        </div>
                    </div>

                    <div class="row">
                        <div class="mt-4 d-flex justify-content-start">
                            <button type="button" class="btn btn-secondary" wire:click="goBack">
                                {{ __('store.volver_atras') }}
                            </button>
                        </div>
                    </div>

            </form>
        </div>
    </div>
    <!-- Checkout Page End -->
</div>