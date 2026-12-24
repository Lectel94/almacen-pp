<!-- New Products Start -->
<div class="py-5 container-xxl">
    <div class="container">
        <div class="row g-0 gx-5 align-items-end">
            <div class="col-lg-6">
                <div class="mb-5 section-header text-start wow fadeInUp" data-wow-delay="0.1s"
                    style="max-width: 500px;">
                    <h1 class="mb-3 display-5">{{ __('store.new_products') }}</h1>
                    <p>{{ __('store.new_products_description') }}</p>
                </div>
            </div>
        </div>

        <div class="tab-content">
            <div id="new-products-tab" class="p-0 tab-pane fade show active">
                <div class="row g-4">
                    @php
                    $initialDelay = 0.0;
                    @endphp

                    @foreach ($newProducts as $i => $product)
                    @php
                    $initialDelay = number_format($initialDelay + 0.1, 1, '.', '');
                    @endphp

                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $initialDelay }}s">
                        <div class="product-item">
                            <div class="overflow-hidden bg-white position-relative">
                                <img class="img-fluid w-100"
                                    src="{{ $product['image_url'] ? asset('storage/' . $product['image_url']) : asset('/img/logo3.png') }}"
                                    alt="{{ $product['name'] }}" style="height: 250px; object-fit: cover;">

                                <!-- Badge Nuevo -->
                                <div
                                    class="top-0 px-3 py-1 m-4 text-white rounded bg-secondary position-absolute start-0">
                                    <span class="fw-bold">{{ __('store.new') }}</span>
                                    @if($product['is_new'])
                                    <small class="d-block">{{ __('store.just_arrived') }}</small>
                                    @endif
                                </div>
                            </div>

                            <div class="p-4 text-center">
                                <a class="mb-2 d-block h5" href="{{ route('dashboard') }}">
                                    {{ $product['name'] }}
                                </a>

                                @if(Auth::check())
                                {{-- <span class="text-primary me-1">${{ $product['price'] }}</span> --}}

                                <div class="d-flex justify-content-between flex-lg-wrap align-items-center">
                                    @if($product['has_offer'])
                                    <div class="flex-wrap gap-2 d-flex align-items-center">
                                        <!-- Precio original -->
                                        <p class="mb-0 text-muted fs-6 text-decoration-line-through">
                                            ${{ $product['price_sin_oferta'] }}
                                        </p>

                                        <!-- Precio con oferta -->
                                        <p class="mb-0 text-green-600 fs-5 fw-bold">
                                            ${{ $product['price'] }}
                                        </p>

                                        <!-- Badge con tooltip -->
                                        <span class="badge bg-danger ms-2" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="{{ __('store.ahorras') }} ${{  number_format($product['price_sin_oferta']  - $product['price'], 2, '.', '') }}">
                                            -{{ number_format((($product['price_sin_oferta'] - $product['price'] ) /
                                            $product['price_sin_oferta']) * 100, 0) }}%
                                        </span>
                                    </div>
                                    @else
                                    <p class="mb-0 text-green-600 fs-5 fw-bold">
                                        ${{ number_format($product['price_sin_oferta'] , 2, '.', '') }}
                                    </p>
                                    @endif
                                </div>

                                @endif

                                <!-- Rating -->
                                <div wire:key="new-product-rating-{{ $product['id'] }}" class="mt-2">
                                    @livewire('product-rating', [
                                    'productId' => $product['id'],
                                    'text' => false
                                    ], key('new-product-rating-' . $product['id']))
                                </div>
                            </div>

                            <div class="d-flex border-top">
                                <small class="py-2 text-center w-100">
                                    <a class="text-body" href="{{ route('dashboard') }}">
                                        <i class="fa fa-eye text-primary me-2"></i>{{ __('store.ver_detalles') }}
                                    </a>
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="text-center col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <a class="px-5 py-3 btn btn-primary rounded-pill" href="{{ route('dashboard') }}">
                            {{ __('store.vermas') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- New Products End -->