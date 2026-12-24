<x-guest-layout>
    <style>
        /* Contenedor principal */
        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Encabezado */
        .about-header {
            text-align: center;
            padding: 2rem 0;
        }

        .about-title {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3rem);
            color: #2f8d1e;
            letter-spacing: .2px;
        }

        /* Intro */
        .about-intro {
            text-align: center;
            color: #333;
            margin-bottom: 2rem;
        }

        .intro-copy {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Tarjetas */
        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
            padding: 0 0.5rem;
        }

        .card {
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 1rem;
            background: #fff;
        }

        .card-title {
            margin: 0 0 0.5rem 0;
            color: #2f8d1e;
            font-size: 1.05rem;
        }

        .card-copy {
            margin: 0;
            color: #555;
        }

        /* Secciones informativas (misión, visión, valores, equipo, comunidad) */
        .about-section-block {
            margin-top: 2rem;
        }

        .section-title {
            color: #2f8d1e;
            text-align: center;
            margin-bottom: .75rem;
        }

        .section-copy {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1rem;
            text-align: center;
            color: #555;
        }

            {
                {

                -- h1,
                h2 {
                    color: #0d630d;
                }

                h3 {
                    color: #2f8d1e;
                }

                --
            }
        }

        /* Responsive helpers (opcional; si ya usas otro framework, adapta) */
        @media (max-width: 600px) {
            .section-copy {
                padding: 0 0.5rem;
            }
        }
    </style>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Store2') }}
        </h2>
    </x-slot>



    <!-- Page Header Start -->
    <div class="container-fluid page-header wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="mb-3 display-3 animated slideInDown">{{ __('store.footer_about_us') }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a class="text-body" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-dark active" aria-current="page">{{ __('store.footer_about_us') }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <div class="py-12">

        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg wow fadeIn" style="padding: 3%;">




                <div class="mx-auto mb-5 text-center section-header wow fadeInUp fadeIn" data-wow-delay="0.1s"
                    style="max-width: 500px;">
                    <h1 class="mb-3 display-5">{{ __('store.about_us_title') }}</h1>
                    {{-- <p>Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor
                        duo.</p> --}}
                </div>



                <!-- Sección About LatinsFlavors - profesional, estético y responsive -->
                <section class="py-12 about-section" aria-label="{{ __('store.about_us_title') }}">
                    <div class="container px-4 mx-auto">
                        <!-- Encabezado centrado -->
                        {{-- <header class="mb-10 text-center">
                            <h1 class="text-3xl font-semibold leading-tight md:text-4xl">
                                {{ __('store.about_us_title') }}
                            </h1>

                        </header> --}}


                        <div class="flex flex-col items-center mb-10 animated slideInUp md:flex-row md:items-start md:space-x-8 wow fadeIn"
                            data-wow-delay="0.2s">
                            <!-- Contenido de texto -->
                            <div class="mb-12 text-center md:text-justify md:mb-0 ">


                                <p class="max-w-full mx-auto leading-relaxed text-justify text-gray-700">
                                    {{ __('store.about_us_intro') }}
                                </p>
                                <p class="max-w-full mx-auto leading-relaxed text-justify text-gray-700">
                                    {{ __('store.about_us_location_text') }}
                                </p>
                            </div>




                        </div>

                        <div class="flex flex-col items-center mb-10 wow animated slideInUp md:space-x-8"
                            data-wow-delay="0.3s">


                            <div class="mb-12 text-center md:text-left md:mb-5 ">
                                <!-- Imagen decorativa -->
                                <div class="" aria-label="Imagen representativa de LatinsFlavors">
                                    <img src="{{ asset('img/about-us.jpg') }}"
                                        alt="Imagen representativa de LatinsFlavors"
                                        class="object-cover w-full rounded-lg shadow-md max-h-80">
                                </div>
                            </div>
                        </div>



                        <!-- Compromisos principales (tarjetas) -->
                        <div class="grid gap-6 mb-12 md:grid-cols-2 lg:grid-cols-3">
                            <!-- Autenticidad -->
                            <article data-wow-delay="0.1s"
                                class="overflow-hidden transition-shadow bg-white border border-gray-200 shadow wow animated slideInUp card rounded-xl hover:shadow-lg">
                                <div class="flex justify-center p-4 card-media" aria-hidden="true">
                                    <img src="{{ asset('img/aut.png') }}" alt="Icono de autenticidad"
                                        class="object-cover w-16 h-16 rounded-md" />
                                </div>
                                <div class="p-4 card-body">
                                    <h3 class="mb-2 text-lg font-semibold card-title">
                                        {{ __('store.about_us_authenticity_heading') }}
                                    </h3>
                                    <p class="text-gray-600 card-text">
                                        {{ __('store.about_us_authenticity_text') }}
                                    </p>
                                </div>
                            </article>

                            <!-- Calidad -->
                            <article data-wow-delay="0.3s"
                                class="overflow-hidden transition-shadow bg-white border border-gray-200 shadow wow animated slideInUp card rounded-xl hover:shadow-lg">
                                <div class="flex justify-center p-4 card-media" aria-hidden="true">
                                    <img src="{{ asset('img/c_s1.png') }}" alt="Icono de calidad"
                                        class="object-cover w-16 h-16 rounded-md" />
                                </div>
                                <div class="p-4 card-body">
                                    <h3 class="mb-2 text-lg font-semibold card-title">
                                        {{ __('store.about_us_quality_heading') }}
                                    </h3>
                                    <p class="text-gray-600 card-text">
                                        {{ __('store.about_us_quality_text_1') }} {{
                                        __('store.about_us_quality_text_2')
                                        }}
                                    </p>
                                </div>
                            </article>

                            <!-- Sostenibilidad -->
                            <article data-wow-delay="0.5s"
                                class="overflow-hidden transition-shadow bg-white border border-gray-200 shadow wow animated slideInUp card rounded-xl hover:shadow-lg">
                                <div class="flex justify-center p-4 card-media" aria-hidden="true">
                                    <img src="{{ asset('img/comp_sos.jpg') }}" alt="Icono de sostenibilidad"
                                        class="object-cover w-16 h-16 rounded-md" />
                                </div>
                                <div class="p-4 card-body">
                                    <h3 class="mb-2 text-lg font-semibold card-title">
                                        {{ __('store.about_us_sustainability_heading') }}
                                    </h3>
                                    <p class="text-gray-600 card-text">
                                        {{ __('store.about_us_sustainability_1_text') }}
                                    </p>
                                </div>
                            </article>
                        </div>

                        <!-- Oferta para negocios -->
                        <div class="mb-12">
                            <h2 class="mb-6 text-2xl font-semibold text-center">{{
                                __('store.about_us_offer_heading') }}
                            </h2>
                            <div class="grid gap-6 md:grid-cols-3">
                                <!-- Portafolio -->
                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm wow animated slideInUp"
                                    data-wow-delay="0.1s">
                                    <h3 class="mb-3 text-lg font-semibold">{{
                                        __('store.about_us_offer_portfolio_title')
                                        }}
                                    </h3>
                                    <p class="text-gray-600">{{ __('store.about_us_offer_portfolio_text') }}</p>
                                </div>

                                <!-- Precios -->
                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm wow animated slideInUp"
                                    data-wow-delay="0.3s">
                                    <h3 class="mb-3 text-lg font-semibold">{{
                                        __('store.about_us_offer_pricing_title')
                                        }}</h3>
                                    <p class="text-gray-600">{{ __('store.about_us_offer_pricing_text') }}</p>
                                </div>

                                <!-- Gestión -->
                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm wow animated slideInUp"
                                    data-wow-delay="0.5s">
                                    <h3 class="mb-3 text-lg font-semibold">{{
                                        __('store.about_us_offer_delivery_title')
                                        }}
                                    </h3>
                                    <p class="text-gray-600">{{ __('store.about_us_offer_delivery_text') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Soporte y relación con el cliente -->
                        <div class="mb-12 wow animated slideInUp">
                            <h2 class="mb-6 text-2xl font-semibold text-center">{{
                                __('store.about_us_support_heading')
                                }}
                            </h2>
                            <div class="grid gap-6 md:grid-cols-2 ">
                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                    <h3 class="mb-3 text-lg font-semibold">{{ __('store.about_us_support_1_title')
                                        }}
                                    </h3>
                                    <p class="text-gray-600">{{ __('store.about_us_support_1_text') }}</p>
                                </div>

                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                    <h3 class="mb-3 text-lg font-semibold">{{ __('store.about_us_support_2_title')
                                        }}
                                    </h3>
                                    <p class="text-gray-600">{{ __('store.about_us_support_2_text') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Sostenibilidad y comunidad -->
                        <div class="mb-12 wow animated slideInUp">
                            <h2 class="mb-6 text-2xl font-semibold text-center">{{
                                __('store.about_us_sustainability_heading')
                                }}</h2>
                            <div class="grid gap-6 md:grid-cols-2">
                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                    <h3 class="mb-3 text-lg font-semibold">{{
                                        __('store.about_us_sustainability_1_title') }}
                                    </h3>
                                    <p class="text-gray-600">{{ __('store.about_us_sustainability_1_text') }}</p>
                                </div>

                                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                    <h3 class="mb-3 text-lg font-semibold">{{
                                        __('store.about_us_sustainability_2_title') }}
                                    </h3>
                                    <p class="text-gray-600">{{ __('store.about_us_sustainability_2_text') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Llamada a la acción -->
                        <div class="p-8 text-center bg-gray-100 rounded-lg wow animated slideInUp">
                            <p class="text-lg text-gray-700">
                                {{ __('store.about_us_cta_text') }}
                            </p>
                            <div class="mt-6">
                                <a href="{{ route('dashboard') }}"
                                    class="px-6 py-3 font-semibold text-white bg-green-600 rounded-lg hover:bg-green-700">
                                    Explorar Catálogo
                                </a>
                            </div>
                        </div>
                    </div>
                </section>




                @push('js-livewire')
                <script>

                </script>
                @endpush
            </div>
        </div>
    </div>
</x-guest-layout>