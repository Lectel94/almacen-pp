<x-guest-layout>
    <!-- Carousel Start -->
    <div class="p-0 mb-5 container-fluid wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/baner liquidos1.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-7">
                                    <h1 class="mb-5 display-2 animated slideInDown">{{ __('store.tc_fandtra') }}
                                    </h1>
                                    <a href="{{ route('dashboard') }}"
                                        class="btn btn-primary rounded-pill py-sm-3 px-sm-5">{{ __('store.productos')
                                        }}</a>
                                    {{-- <a href=""
                                        class="btn btn-secondary rounded-pill py-sm-3 px-sm-5 ms-3">Services</a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/baner carnicos1.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-7">
                                    <h1 class="mb-5 display-2 animated slideInDown">{{ __('store.tc_bestbusiness') }}
                                    </h1>
                                    <a href="{{ route('dashboard') }}"
                                        class="btn btn-primary rounded-pill py-sm-3 px-sm-5">{{ __('store.productos')
                                        }}</a>
                                    {{-- <a href=""
                                        class="btn btn-secondary rounded-pill py-sm-3 px-sm-5 ms-3">Services</a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->



    <!-- About Start -->
    <div class="py-5 container-xxl">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="p-5 overflow-hidden about-img position-relative pe-0">
                        <img class="img-fluid w-100" src="img/about.jpg">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <h1 class="mb-4 display-5">{{ __('store.about_start_titulo_es') }}</h1>
                    <p class="mb-4">{{ __('store.about_start_descripcion_es') }}
                    </p>
                    <p><i class="fa fa-check text-primary me-3"></i>{{ __('store.about_start_puntos_1') }}</p>
                    <p><i class="fa fa-check text-primary me-3"></i>{{ __('store.about_start_puntos_2') }}</p>
                    <p><i class="fa fa-check text-primary me-3"></i>{{ __('store.about_start_puntos_3') }}</p>
                    <p><i class="fa fa-check text-primary me-3"></i>{{ __('store.about_start_puntos_4') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Start -->
    <div class="py-6 my-5 container-fluid bg-light bg-icon">
        <div class="container">
            <div class="mx-auto mb-5 text-center section-header wow fadeInUp" data-wow-delay="0.1s"
                style="max-width: 500px;">
                <h1 class="mb-3 display-5">{{ __('store.nv_title') }}</h1>
                <p>{{ __('store.nv_intro') }}</p>
            </div>
            <div class="row g-4">
                <!-- Card 1: Sabores Auténticos -->
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="p-4 text-center bg-white h-100 p-xl-5">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="mb-3">{{ __('store.nv_authentic_flavors_title') }}</h4>
                        <p class="mb-4">{{ __('store.nv_authentic_flavors_desc') }}</p>
                    </div>
                </div>

                <!-- Card 2: Calidad Premium -->
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="p-4 text-center bg-white h-100 p-xl-5">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="mb-3">{{ __('store.nv_premium_quality_title') }}</h4>
                        <p class="mb-4">{{ __('store.nv_premium_quality_desc') }}</p>
                    </div>
                </div>

                <!-- Card 3: Entrega Puntual -->
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="p-4 text-center bg-white h-100 p-xl-5">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h4 class="mb-3">{{ __('store.timely_delivery_title') }}</h4>
                        <p class="mb-4">{{ __('store.timely_delivery_text') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature End -->



    <livewire:new-products />

    <!-- Product Start -->
    <div class="py-5 container-xxl">
        <div class="container">
            <div class="row g-0 gx-5 align-items-end">
                <div class="col-lg-6">
                    <div class="mb-5 section-header text-start wow fadeInUp" data-wow-delay="0.1s"
                        style="max-width: 500px;">
                        <h1 class="mb-3 display-5">{{ __('store.our_products_title') }}</h1>
                        <p>{{ __('store.our_products_description') }}
                        </p>
                    </div>
                </div>

            </div>
            <div class="tab-content">
                <div id="tab-1" class="p-0 tab-pane fade show active">
                    <div class="row g-4">
                        @php
                        $initialDelay = 0.0;
                        @endphp
                        @foreach ($t_ps as $i=>$p)
                        @php
                        $initialDelay = number_format($initialDelay + (0.1), 1, '.', '');
                        @endphp
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $initialDelay }}s">
                            <div class="product-item">
                                <div class="overflow-hidden bg-white position-relative">
                                    <img class="img-fluid w-100"
                                        src="{{ asset($p['p']['img'] ? 'storage/' .$p['p']['img'] : '/img/logo3.png') }}">
                                    {{-- <div
                                        class="top-0 px-3 py-1 m-4 text-white rounded bg-secondary position-absolute start-0">
                                    </div> --}}
                                </div>
                                <div class="p-4 text-center">
                                    <a class="mb-2 d-block h5" href="{{ route('dashboard') }}">{{ $p['p']['name'] }}</a>

                                    @if(Auth::check())


                                    <div class="d-flex justify-content-between flex-lg-wrap align-items-center">
                                        @if($p['p']['has_offer'])
                                        <div class="flex-wrap gap-2 d-flex align-items-center">
                                            <!-- Precio original -->
                                            <p class="mb-0 text-muted fs-6 text-decoration-line-through">
                                                ${{ $p['p']['price_sin_oferta'] }}
                                            </p>

                                            <!-- Precio con oferta -->
                                            <p class="mb-0 text-green-600 fs-5 fw-bold">
                                                ${{ $p['p']['price'] }}
                                            </p>

                                            <!-- Badge con tooltip -->
                                            <span class="badge bg-danger ms-2" data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                title="{{ __('store.ahorras') }} ${{  number_format($p['p']['price_sin_oferta']  - $p['p']['price'], 2, '.', '') }}">
                                                -{{ number_format((($p['p']['price_sin_oferta'] - $p['p']['price'] ) /
                                                $p['p']['price_sin_oferta']) * 100, 0) }}%
                                            </span>
                                        </div>
                                        @else
                                        <p class="mb-0 text-green-600 fs-5 fw-bold">
                                            ${{ number_format($p['p']['price_sin_oferta'] , 2, '.', '') }}
                                        </p>
                                        @endif
                                    </div>
                                    @endif

                                    <div wire:key="by-product-rating-{{ $p['p']['id'] }}">
                                        <!-- Componente Livewire -->
                                        @livewire('product-rating', ['productId' => $p['p']['id'],'text'=>false],
                                        key('product-rating-' .
                                        $p['p']['id']))
                                    </div>
                                </div>
                                <div class="d-flex border-top">
                                    <small class="w-full py-2 text-center ">
                                        <a class="text-body" href="{{ route('dashboard') }}"><i
                                                class="fa fa-eye text-primary me-2"></i>{{ __('store.ver_detalles')
                                            }}</a>
                                    </small>

                                </div>
                            </div>
                        </div>
                        @endforeach



                        <div class="text-center col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <a class="px-5 py-3 btn btn-primary rounded-pill" href="{{ route('dashboard') }}">{{
                                __('store.vermas') }}</a>
                        </div>
                    </div>
                </div>
                <!-- Más pestañas aquí (similares a la primera) -->
            </div>
        </div>
    </div>
    @livewire('testimonial-form')
    <!-- Product End -->

    {{--
    <!-- Visit Start -->
    <div class="py-6 mt-5 container-fluid bg-primary bg-icon">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-md-7 wow fadeIn" data-wow-delay="0.1s">
                    <h1 class="mb-3 text-white display-5">Conoce Nuestra Empresa</h1>
                    <p class="mb-0 text-white">Descubre la pasión y dedicación que hay detrás de cada producto
                        latino que ofrecemos. Visítanos y conoce más sobre nuestra misión de llevar auténticos
                        sabores latinoamericanos a tu mesa.</p>
                </div>
                <div class="col-md-5 text-md-end wow fadeIn" data-wow-delay="0.5s">
                    <a class="px-5 py-3 btn btn-lg btn-secondary rounded-pill" href="">Visítanos</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Visit End --> --}}

    {{--
    <!-- Testimonial Start -->
    <div class="py-6 mb-5 container-fluid bg-light bg-icon">
        <div class="container">
            <div class="mx-auto mb-5 text-center section-header wow fadeInUp" data-wow-delay="0.1s"
                style="max-width: 500px;">
                <h1 class="mb-3 display-5">Opiniones de Clientes</h1>
                <p>Descubre lo que nuestros clientes opinan sobre la calidad y autenticidad de nuestros productos
                    latinos.</p>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-5 mt-4 bg-white testimonial-item position-relative">
                    <i class="top-0 fa fa-quote-left fa-3x text-primary position-absolute start-0 mt-n4 ms-5"></i>
                    <p class="mb-4">"Los productos tienen un sabor auténtico que me recuerda a la cocina de mi
                        abuela. La calidad es excepcional y el servicio al cliente excelente."</p>
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 rounded-circle" src="img/testimonial-1.jpg" alt="María González">
                        <div class="ms-3">
                            <h5 class="mb-1">María González</h5>
                            <span>Restaurante "Sabor Latino"</span>
                        </div>
                    </div>
                </div>
                <div class="p-5 mt-4 bg-white testimonial-item position-relative">
                    <i class="top-0 fa fa-quote-left fa-3x text-primary position-absolute start-0 mt-n4 ms-5"></i>
                    <p class="mb-4">"Como chef, valoro mucho la autenticidad de los ingredientes. Estos productos
                        latinos han elevado la calidad de mis platos y mis clientes notan la diferencia."</p>
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 rounded-circle" src="img/testimonial-2.jpg" alt="Carlos Rodríguez">
                        <div class="ms-3">
                            <h5 class="mb-1">Carlos Rodríguez</h5>
                            <span>Chef Ejecutivo</span>
                        </div>
                    </div>
                </div>
                <div class="p-5 mt-4 bg-white testimonial-item position-relative">
                    <i class="top-0 fa fa-quote-left fa-3x text-primary position-absolute start-0 mt-n4 ms-5"></i>
                    <p class="mb-4">"He probado muchos proveedores, pero la calidad y consistencia de estos
                        productos latinos es incomparable. Mis clientes siempre preguntan por el secreto de mis
                        platillos."</p>
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 rounded-circle" src="img/testimonial-4.jpg" alt="Ana Martínez">
                        <div class="ms-3">
                            <h5 class="mb-1">Ana Martínez</h5>
                            <span>Dueña de Tienda Gourmet</span>
                        </div>
                    </div>
                </div>
                <div class="p-5 mt-4 bg-white testimonial-item position-relative">
                    <i class="top-0 fa fa-quote-left fa-3x text-primary position-absolute start-0 mt-n4 ms-5"></i>
                    <p class="mb-4">"Como dueño de food truck, necesito ingredientes que destaquen en sabores intensos y
                        auténticos. Estos productos latinos han sido un game-changer para mi negocio. Las salsas y
                        condimentos tienen esa autenticidad que hace que mis tacos y arepas sean irresistibles para mis
                        clientes."</p>
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 rounded-circle" src="img/testimonial-3.jpg"
                            alt="Jorge Miguel - Dueño de Food Truck">
                        <div class="ms-3">
                            <h5 class="mb-1">Jorge Miguel</h5>
                            <span>Dueño de "El Truck Auténtico"</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End --> --}}

    {{--
    <!-- Blog Start -->
    <div class="py-5 container-xxl">
        <div class="container">
            <div class="mx-auto mb-5 text-center section-header wow fadeInUp" data-wow-delay="0.1s"
                style="max-width: 500px;">
                <h1 class="mb-3 display-5">Blog y Recetas</h1>
                <p>Descubre consejos, recetas auténticas y noticias sobre la rica gastronomía latinoamericana.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid" src="{{ asset('/img/f1min.jpg') }}" alt="Recetas Latinas">
                    <div class="p-4 bg-light">
                        <a class="mb-4 d-block h5 lh-base" href="">5 Recetas Auténticas con Productos Latinos</a>
                        <div class="pt-4 text-muted border-top">
                            <small class="me-3"><i class="fa fa-user text-primary me-2"></i>Chef
                                Especializado</small>
                            <small class="me-3"><i class="fa fa-calendar text-primary me-2"></i>15 Mar, 2023</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <img class="img-fluid" src="{{ asset('/img/f3min.jpg') }}" alt="Tradiciones Culinarias">
                    <div class="p-4 bg-light">
                        <a class="mb-4 d-block h5 lh-base" href="">La Importancia de Preservar las Tradiciones
                            Culinarias</a>
                        <div class="pt-4 text-muted border-top">
                            <small class="me-3"><i class="fa fa-user text-primary me-2"></i>Antropólogo</small>
                            <small class="me-3"><i class="fa fa-calendar text-primary me-2"></i>28 Feb, 2023</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <img class="img-fluid" src="{{ asset('/img/lfd-baner3.png') }}" alt="Beneficios Productos Latinos">
                    <div class="p-4 bg-light">
                        <a class="mb-4 d-block h5 lh-base" href="">Beneficios de Incorporar Productos Latinos en tu
                            Menú</a>
                        <div class="pt-4 text-muted border-top">
                            <small class="me-3"><i class="fa fa-user text-primary me-2"></i>Nutricionista</small>
                            <small class="me-3"><i class="fa fa-calendar text-primary me-2"></i>10 Ene, 2023</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->
    --}}


</x-guest-layout>