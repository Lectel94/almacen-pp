<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" href="{{ asset('img/logo3.png') }}">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])



    <!-- Libraries Stylesheet -->
    <link href="{{asset('/lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

    <link href="{{asset('/lib/lib/animate/animate.min.css')}}" rel="stylesheet">

    {{--
    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet"> --}}


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('/css/bootstrap.min.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('/css/style-organic.css')}}">

    <!-- Styles -->
    @livewireStyles
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="bg-white show position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <div class="px-0 container-fluid fixed-top wow fadeIn" data-wow-delay="0.1s">
        <div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
            <div class="px-5 col-lg-6 text-start">
                <small><i class="fa fa-map-marker-alt me-2"></i>15600 Marsha St, Austin, TX 78728</small>
                <small class="ms-4"><i class="fa fa-envelope me-2"></i>cubangroceries@gmail.com</small>
            </div>
            <div class="px-5 col-lg-6 text-end">
                <small>{{ __('store.follow_us') }}:</small>
                {{-- <a class="text-body ms-3" href=""><i class="fab fa-facebook-f"></i></a>
                <a class="text-body ms-3" href=""><i class="fab fa-twitter"></i></a>
                <a class="text-body ms-3" href=""><i class="fab fa-linkedin-in"></i></a> --}}
                <a class="text-body ms-3"
                    href="https://www.instagram.com/lat.flavors?utm_source=qr&igsh=NnQydW95Nng1bDR0"><i
                        class="fab fa-instagram"></i></a>
            </div>
        </div>
        @livewire('navigation-menu')
    </div>
    <!-- Navbar End -->





    <div class="font-sans antialiased text-gray-900">
        {{ $slot }}
    </div>
    <iframe
        src="https://clicb2b.cu/embed/widget/2d049fed96bcb8c68d10e241fd0d611822e8c8f3f4daa95902c5bc643a6225d4?expires=1793634474&signature=5ea645f90402c6c58b1f78bfce0a23c4ff4b202cbe1e7db089d2dee90f7d7525"
        loading="lazy" sandbox="allow-scripts allow-same-origin allow-popups allow-forms" width="100%" height="600"
        style="border:none;background:#fafafa;border-radius:12px;" title="ClicB2B Widget - home">
    </iframe>

    <!-- Footer Start -->
    <div class="pt-5 mt-5 container-fluid bg-dark text-white-50 footer">
        <div class="container py-5">
            <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5) ;">
                <div class="row g-4">
                    <div class="col-lg-3">
                        <a href="#">
                            <h4 class="mb-0 text-primary">Latins Flavors Distributors</h4>
                            <p class="mb-0 text-secondary">{{ __('store.footer_fresh_products') }}</p>
                        </a>
                    </div>
                    <div class="col-lg-6">
                        {{-- <div class="mx-auto position-relative">
                            <input class="px-4 py-3 border-0 form-control w-100 rounded-pill" type="number"
                                placeholder="Your Email">
                            <button type="submit"
                                class="px-4 py-3 text-white border-0 btn btn-primary border-secondary position-absolute rounded-pill"
                                style="top: 0; right: 0;">Subscribe Now</button>
                        </div> --}}
                    </div>
                    <div class="col-lg-3">
                        <div class="pt-3 d-flex justify-content-end">
                            {{-- <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-linkedin-in"></i></a> --}}
                            <a class="btn btn-outline-secondary btn-md-square rounded-circle"
                                href="https://www.instagram.com/lat.flavors?utm_source=qr&igsh=NnQydW95Nng1bDR0"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="mb-3 text-light">{{ __('store.footer_why_people_like_us') }}</h4>
                        <p class="mb-1">
                            {{ __('store.main_headline') }}
                        </p>
                        <pclass="mb-4">
                            {{ __('store.main_subtitle') }}
                            </p class=>
                            <a href="{{ route('why') }}"
                                class="px-4 py-2 btn border-secondary rounded-pill text-primary">{{
                                __('store.footer_read_more') }}</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="mb-3 text-light">{{ __('store.footer_shop_info') }}</h4>
                        <a class="btn-link" href="{{ route('about_us') }}">{{ __('store.footer_about_us') }}</a>
                        <a class="btn-link" href="{{ route('contact') }}">{{ __('store.footer_contact_us') }}</a>
                        <a class="btn-link" href="{{ route('policy.show') }}">{{ __('store.footer_privacy_policy')
                            }}</a>
                        <a class="btn-link" href="{{ route('terms.show') }}">{{ __('store.footer_terms_conditions')
                            }}</a>
                        {{-- <a class="btn-link" href="">{{ __('store.footer_return_policy') }}</a>
                        <a class="btn-link" href="">{{ __('store.footer_faqs_help') }}</a> --}}
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="mb-3 text-light">{{ __('store.footer_account') }}</h4>
                        <a class="btn-link" href="{{ route('profile.show') }}">{{ __('store.footer_my_account') }}</a>
                        <a class="btn-link" href="{{ route('my-orders') }}">{{ __('store.footer_order_history') }}</a>
                        @if(Auth::check() && Auth::user()->hasAnyRole(['Admin', 'Vendedor', 'Almacen']))
                        {{-- Si el usuario tiene alguno de los roles (Admin, Vendedor o Almacen), muestra este enlace
                        --}}
                        <a href="{{ route('admin-step-checkout') }}" class="btn-link">
                            {{ __('store.footer_shopping_cart') }}
                        </a>
                        @else
                        {{-- De lo contrario, muestra este otro enlace --}}
                        <a href="{{ route('step-cart') }}" class="btn-link">
                            {{ __('store.footer_shopping_cart') }}
                        </a>

                        @endif

                        {{-- <a class="btn-link" href="">Wishlist</a> --}}


                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="mb-3 text-light">{{ __('store.footer_contact') }}</h4>
                        <p>{{ __('store.direccion') }}: 15600 Marsha St, Austin, TX 78728</p>
                        <p>{{ __('store.correo') }}: cubangroceries@gmail.com</p>
                        <p>{{ __('store.phone') }}: 8328979411</p>
                        {{-- <p>Payment Accepted</p>
                        <img src="img/payment.png" class="img-fluid" alt=""> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="py-4 container-fluid copyright bg-dark">
        <div class="container">
            <div class="row">
                <div class="mb-3 text-center col-md-6 text-md-start mb-md-0">
                    <span class="text-light"><a href="#" class="text-secondary"><i
                                class="fas fa-copyright text-light me-2"></i>Latins Flavors Distributors</a>,
                        {{__('store.footer_all_rights_reserved')}}</span>
                </div>
                <!-- Simplemente llama al componente donde quieras que aparezca el botón -->
                @if(Auth::check())
                <div style="width: auto;">
                    @livewire('bug-report-form')
                </div>
                @endif

            </div>
        </div>
    </div>
    <!-- Copyright End -->



    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i
            class="fa fa-arrow-up"></i></a>


    @stack('modals')

    @livewireScripts

    @stack('js-livewire')
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- <script src="{{asset('/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('/lib/lightbox/js/lightbox.min.js')}}"></script>
    <script src="{{asset('/lib/owlcarousel/owl.carousel.min.js')}}"></script> --}}


    <script src="{{asset('/lib/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset('/lib/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('/lib/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('/lib/lib/owlcarousel/owl.carousel.min.js')}}"></script>


    <!-- Template Javascript -->

    {{-- <script type="text/javascript" src="{{asset('/js/main.js')}}"></script> --}}
    <script type="text/javascript" src="{{asset('/js/main-organic.js')}}"></script>
</body>

</html>