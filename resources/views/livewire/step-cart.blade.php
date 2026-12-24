<div>
    <!-- Cart Page Start -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <div class="mx-auto mb-5 text-center section-header wow fadeInUp fadeIn" data-wow-delay="0.1s"
                style="max-width: 500px;">
                <h1 class="mb-3 display-5">{{ __('store.footer_shopping_cart') }}</h1>
                {{-- <p>Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor
                    duo.</p> --}}
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead class="wow fadeInUp">
                        <tr>
                            <th scope="col">{{ __('store.productos') }}</th>
                            <th scope="col">{{ __('store.name') }}</th>
                            <th scope="col">{{ __('store.precio') }}</th>
                            <th scope="col">{{ __('store.cantidad') }}</th>
                            <th scope="col">{{ __('store.total') }}</th>
                            <th scope="col">{{ __('store.acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $productId => $item)
                        <tr class="wow fadeInUp">
                            <th scope="row">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset($item['product']->image_url ?  '/storage/'.$item['product']->image_url : 'img/logo3.png' )}}"
                                        class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;" alt="">
                                </div>
                            </th>
                            <td>
                                <p class="mt-4 mb-0">{{ $item['product']->name }}</p>
                            </td>
                            <td>
                                <p class="mt-4 mb-0">{{ number_format($item['product']->precio_por_rol, 2,'.', '') }} $
                                </p>
                            </td>
                            <td>
                                <div class="mt-4 input-group quantity" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button
                                            wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] - 1 }})"
                                            class="border btn btn-sm btn-minus rounded-circle bg-light">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="text-center border-0 form-control form-control-sm"
                                        value="{{ $item['quantity'] }}" readonly data-product-id="{{ $productId }}"
                                        data-original-quantity="{{ $item['quantity'] }}">
                                    <div class="input-group-btn">
                                        <button
                                            wire:click="updateQuantity({{ $productId }}, {{ $item['quantity'] + 1 }})"
                                            class="border btn btn-sm btn-plus rounded-circle bg-light">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mt-4 mb-0">{{
                                    number_format(number_format($item['product']->precio_por_rol,2,'.', '')
                                    *
                                    $item['quantity'],
                                    2,'.', '') }} $</p>
                            </td>
                            <td>
                                <button wire:click="removeFromCart({{ $productId }})"
                                    class="mt-4 border btn btn-md rounded-circle bg-light">
                                    <i class="fa fa-times text-danger"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-5 wow fadeInUp">
                <div class="mb-3 d-flex align-items-center">
                    <input type="text" wire:model.defer="couponCode" placeholder="{{ __('store.entre_code') }}"
                        class="py-3 mb-4 border-0 rounded border-bottom me-3" style="width: auto;">
                    <button class="px-4 py-3 btn border-secondary rounded-pill text-primary" type="button"
                        wire:click="applyCoupon">
                        {{ __('store.aplicar_cupon') }}
                    </button>
                </div>

                @if(session()->has('error'))
                <div style="color:red;">{{ session('error') }}</div>
                @endif

                @if($discountAmount > 0)
                <div class="alert alert-success">
                    <p>{{ __('store.descuento_aplicado') }}: {{ number_format($discountAmount, 2,'.', '') }} $</p>
                </div>
                @endif


                @if($appliedCoupon)
                <div class="mt-2">
                    <button class="btn btn-danger btn-sm" wire:click="removeCoupon">{{ __('store.quitar_cupon')
                        }}</button>
                </div>
                @endif
            </div>
            <div class="row g-4 justify-content-end wow fadeInUp">
                <div class="col-8"></div>
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                    <div class="rounded bg-light">
                        <div class="p-4">
                            <h1 class="mb-4 display-6">{{ __('store.carrito') }} <span class="fw-normal">{{
                                    __('store.total') }}</span></h1>
                            <!-- Subtotal -->
                            <div class="mb-4 d-flex justify-content-between">
                                <h5 class="mb-0 me-4">{{ __('store.subtotal') }}:</h5>
                                <p class="mb-0">{{ number_format($subtotal, 2,'.', '') }}</p>
                            </div>
                            <!-- Descuento del cupón -->
                            @if($appliedCoupon && $discountAmount > 0)
                            <div class="mb-4 d-flex justify-content-between">
                                <h5 class="mb-0 me-4">{{ __('store.descuento_aplicado') }}:</h5>
                                <i wire:click="removeCoupon()" class="cursor-pointer text-danger fas fa-trash"></i>
                                <p class="mb-0">{{ number_format($discountAmount, 2,'.', '') }}</p>
                            </div>
                            @endif


                            <!-- Shipping -->
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0 me-4">{{ __('store.shipping') }}</h5>
                                <div>
                                    <p class="mb-0">Flat rate: {{ number_format($shippingCost, 2,'.', '') }}</p>
                                </div>
                            </div>
                            <!-- Destino -->
                            <p class="mb-0 text-end">{{ __('store.shipping_to') }} {{ $shippingDestination }}.</p>
                        </div>
                        <!-- Total -->
                        <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                            <h5 class="mb-0 ps-4 me-4">{{ __('store.total') }}</h5>
                            <p class="mb-0 pe-4">{{ number_format($total, 2,'.', '') }}</p>
                        </div>
                        <!-- Botón -->
                        {{-- <a
                            class="px-4 py-3 mb-4 btn border-secondary rounded-pill text-primary text-uppercase ms-4"
                            href="{{ route('step-checkout') }}">
                            Proceed Checkout
                        </a> --}}
                        <a wire:click="proceedToCheckout" wire:loading.attr="disabled"
                            class="px-4 py-3 mb-4 btn border-secondary rounded-pill text-primary text-uppercase ms-4"
                            style="cursor:pointer;">
                            <span wire:loading.remove>{{ __('store.procede_orden') }}</span>
                            <span wire:loading wire:target="proceedToCheckout" class="spinner-border spinner-border-sm"
                                role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="proceedToCheckout" class="ms-2">{{ __('store.cargando')
                                }}</span>
                        </a>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart Page End -->
</div>