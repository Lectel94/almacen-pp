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
        <div class="modal-dialog modal-dialog-centered" style="max-width: 95vw; width: 95vw;">
            <div class="p-4 bg-white rounded modal-content" style="max-height: 90vh; overflow-y: auto; width: 100%;">
                <!-- Contenido del modal -->
                <div class="gap-3 d-flex flex-column flex-md-row">
                    <!-- Categorías -->



                    <div class="col-lg-2 " x-data="{ open: false }">

                        <!-- Botón móvil para desplegable (desde 768px abajo) -->
                        <div class="mb-3 md:hidden">
                            <button @click="open = !open" class="w-full px-4 py-2 text-white bg-green-600 rounded">
                                {{ __('store.categorys') }} &#9662;
                            </button>
                        </div>

                        <!-- Menú fijo en desktop (desde 768px en adelante) -->
                        <div class="hidden mb-3 md:block">
                            <h4 class="mb-2 font-semibold">{{ __('store.categorys') }}</h4>
                            <ul class="list-unstyled fruite-categorie">
                                @foreach ($categories as $category)
                                <li class="mb-1">
                                    <div class="d-flex justify-content-between fruite-name">
                                        <a href="#" wire:click.prevent="selectCategory({{ $category->id }})"
                                            :class="{'bg-blue-100 font-semibold border-blue-300': {{ $category->id }} == {{ $activeCategoryId ?? 'null' }} }"
                                            class="block w-full transition rounded hover:bg-blue-100">
                                            <i class="fas fa-apple-alt me-2"></i>{{ $category->name }}
                                        </a>
                                        <span>({{ $category->product_stock_count }})</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>



                        <!-- Menú desplegable en móvil -->
                        <div x-show="open"
                            class="md:hidden mb-3 bg-white border rounded shadow max-h-[70vh] overflow-y-auto">
                            <ul class="p-2 list-unstyled fruite-categorie">
                                @foreach ($categories as $category)
                                <li class="mb-1">
                                    <div class="d-flex justify-content-between fruite-name">
                                        <a href="#" wire:click.prevent="selectCategory({{ $category->id }})"
                                            @click="open = false"
                                            class="block w-full px-4 py-2 rounded hover:bg-blue-100 transition {{ $category->id == ($activeCategoryId ?? 0) ? 'bg-blue-200 font-semibold border-blue-400' : '' }}">
                                            <i class="fas fa-apple-alt me-2"></i>{{ $category->name }}
                                        </a>
                                        <span>({{ count($category->products) }})</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Buscador y productos -->
                    <div class="col-lg-10 ">
                        <input type="text" wire:model.live="searchProduct" class="mb-3 form-control"
                            placeholder="{{ __('store.buscar') }}..." />
                        <div class="w-full bg-gray-300 rounded-full h-0.5  overflow-hidden" wire:loading
                            wire:target="searchProduct">
                            <div class="bg-blue-400 h-0.5 animate-progress" style="width: 100%;"></div>
                        </div>


                        <div class="row g-4 justify-content-center">
                            @foreach($this->getFilteredProductsProperty() as $product)

                            <div class="col-md-3 col-lg-3 col-xl-3">
                                <!-- Componente de producto con diseño personalizado -->
                                <div class="overflow-hidden bg-white rounded shadow position-relative fruite-item">
                                    <div class="fruite-img">
                                        <!-- En tu vista del componente A -->
                                        <a class="cursor-pointer">
                                            <img src="{{ asset($product->image_url ? 'storage/' .$product->image_url : '/img/logo3.png') }}"
                                                alt="{{ $product->name }}" class="img-fluid w-100 rounded-top"
                                                style="height: 100px; object-fit: contain;">
                                        </a>

                                    </div>
                                    <div class="px-3 py-1 text-white rounded bg-success position-absolute"
                                        style="top: 10px; left: 10px;">

                                        {{ $product->category->name ?? 'Categoría' }}

                                    </div>
                                    <div class="p-4 rounded-bottom">
                                        <a class="cursor-pointer">
                                            <h6 class="mb-2">{{ $product->name }}</h6>
                                        </a>
                                        <p class="mb-3 text-sm text-gray-600">{{ $product->description }}</p>

                                        <div class="d-flex justify-content-between flex-lg-wrap align-items-center">
                                            @if($product->has_offer)
                                            <div class="flex-wrap gap-2 d-flex align-items-center">
                                                <!-- Precio original -->
                                                <p class="mb-0 text-muted fs-6 text-decoration-line-through">
                                                    ${{ number_format($product->price_without_offers, 2, '.', '') }}
                                                </p>

                                                <!-- Precio con oferta -->
                                                <p class="mb-0 text-green-600 fs-5 fw-bold">
                                                    ${{ number_format($product->precio_por_rol, 2, '.', '') }}
                                                </p>

                                                <!-- Badge con tooltip -->
                                                <span class="badge bg-danger ms-2" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="{{ __('store.ahorras') }} ${{ number_format($product->price_without_offers - $product->precio_por_rol, 2, '.', '') }}">
                                                    -{{ number_format((($product->price_without_offers -
                                                    $product->precio_por_rol) /
                                                    $product->price_without_offers) * 100, 0) }}%
                                                </span>
                                            </div>
                                            @else
                                            <p class="mb-0 text-green-600 fs-5 fw-bold">
                                                ${{ number_format($product->price_without_offers, 2, '.', '') }}
                                            </p>
                                            @endif
                                        </div>

                                        <!-- Selector cantidad -->
                                        <div class="mt-2">

                                            <button wire:click="addProduct({{$product->id}})"
                                                class="btn btn-sm btn-primary w-100">
                                                {{ __('store.btn_agregar') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>


                        <!-- Paginación -->
                        <div class="mt-3 d-flex justify-content-center">
                            {{ $this->getFilteredProductsProperty()->links() }}
                        </div>
                    </div>
                </div>

                <!-- Acciones -->
                <div class="gap-2 mt-3 d-flex justify-content-end">

                    <button class="btn btn-secondary" wire:click="$set('showAddProductModal', false)">{{
                        __('store.btn_cerrar') }}</button>
                </div>
            </div>
        </div>
    </div>
    @endif
    <form wire:submit.prevent="confirmarOrden">
        <div class="row">

            <div class="col-md-12 col-lg-7 col-xl-7">

                {{-- Lista de productos en la orden --}}
                <div style="overflow-x:auto;">
                    <table style="width: 100%;border-collapse: collapse;" cellpadding="4" cellspacing="0"
                        class="table align-middle ">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('store.imagen') }}</th>
                                <th>{{ __('store.producto') }}</th>
                                <th>{{ __('store.cantidad') }}</th>
                                <th>{{ __('store.precio') }}</th>
                                <th>{{ __('store.total') }}</th>
                                <th>{{ __('store.acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($orderDetails && count($orderDetails) > 0)
                            @foreach($orderDetails as $index => $item)
                            <tr>
                                <td><img src="{{ asset( (\app\Models\Product::find($item['product_id']) && \app\Models\Product::find($item['product_id'])->image_url) ? '/storage/'.\app\Models\Product::find($item['product_id'])->image_url : '/img/logo3.png' )}}"
                                        alt="{{ \app\Models\Product::find($item['product_id'])->name }}"
                                        class="object-cover w-12 h-12 rounded" /></td>
                                <td>{{ $item['name'] }}</td>
                                <td>
                                    <input type="number" min="1" class="form-control"
                                        wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                        wire:model.number="orderDetails.{{ $index }}.quantity">
                                </td>
                                <td>${{ number_format($item['unit_price'], 2,'.', '') }}</td>

                                <td>${{ number_format($item['unit_price'] * $item['quantity'], 2,'.', '') }}</td>
                                <td style="text-align: center;">
                                    <i class="cursor-pointer text-danger fas fa-trash"
                                        wire:click="removeProduct({{ $index }})" wire:loading.attr="disabled"></i>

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
                </div>

                <div class=" text-start">
                    <h2 class=" text-dark">{{ __('store.aplicar_cupon') }}</h2>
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

            </div>

            <div class="col-lg-1 col-xl-1"></div>

            <div class="col-md-12 col-lg-4 col-xl-4">
                <h2 class="mb-4">{{ __('store.detalles_facturacion') }}</h2>
                <div class="col-md-12 col-lg-12 col-xl-12">

                    <div class="row">
                        <div class="col-md-12 col-lg-6">
                            <div class="form-item w-100">
                                <label class="my-3 form-label">{{ __('store.primer_nombre') }}<sup>*</sup></label>
                                <input type="text" class="form-control" required wire:model="firstName">
                                @error('firstName') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-6">
                            <div class="form-item w-100">
                                <label class="my-3 form-label">{{ __('store.segundo_nombre') }}<sup>*</sup></label>
                                <input type="text" class="form-control" required wire:model="lastName">
                                @error('lastName') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.empresa') }}<sup>*</sup></label>
                        <input type="text" class="form-control" wire:model="companyName">
                        @error('companyName') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.direccion') }} <sup>*</sup></label>
                        <input type="text" class="form-control" required placeholder="House Number Street Name"
                            wire:model="address">
                        @error('address') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.city') }}<sup>*</sup></label>
                        <input type="text" class="form-control" required wire:model="city">
                        @error('city') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.pais') }}<sup>*</sup></label>
                        <input type="text" class="form-control" wire:model="country">
                        @error('country') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.codigo_postal') }}<sup>*</sup></label>
                        <input type="text" class="form-control" required wire:model="postcode">
                        @error('postcode') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.phone') }}<sup>*</sup></label>
                        <input type="tel" class="form-control" required wire:model="mobile">
                        @error('mobile') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <label class="my-3 form-label">{{ __('store.correo') }}<sup>*</sup></label>
                        <input type="email" class="form-control" required wire:model="email">
                        @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-item">
                        <textarea wire:model="notes" name="text" class="form-control" spellcheck="false" cols="30"
                            rows="11" placeholder="{{ __('store.note_opcional') }}"></textarea>
                    </div>
                </div>
            </div>

        </div>


        {{-- Botón para guardar cambios --}}
        <div class="mt-4 d-flex justify-content-end">
            <button class="btn btn-success" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove>{{ __('store.btn_guardar') }}</span>
                <span wire:loading wire:target="confirmarOrden" class="spinner-border spinner-border-sm" role="status"
                    aria-hidden="true"></span>
                <span wire:loading wire:target="confirmarOrden" class="ms-2">{{ __('store.cargando') }}</span>
            </button>


        </div>
    </form>
</div>