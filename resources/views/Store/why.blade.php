<x-guest-layout>
    <style>
        {
                {

                -- h1,
                h2 {
                    color: #0d630d;
                }

                h3,
                strong {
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
        <h2 class="text-xl font-semibold leading-tight ">
            {{ __('Store2') }}
        </h2>
    </x-slot>

    <!-- Page Header Start -->
    <div class="container-fluid page-header wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="mb-3 display-3 animated slideInDown">{{ __('store.footer_why_people_like_us') }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a class="text-body" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-dark active" aria-current="page">{{
                        __('store.footer_why_people_like_us') }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->
    <div class="py-12">

        <div class="mx-auto max-w-10xl sm:px-6 lg:px-12">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg" style="padding: 3%;">







                <!-- Opción 1: Tarjetas con iconos -->
                <section class="py-16 bg-white">
                    <div class="container px-4 mx-auto">
                        <div class="mb-12 text-center">
                            <div class="mx-auto mb-5 text-center section-header wow fadeInUp fadeIn"
                                data-wow-delay="0.1s" style="max-width: 500px;">
                                <h1 class="mb-3 display-5">{{ __('store.why_people_like_us_title') }}</h1>
                                <p>{{ __('store.why_people_like_us_subtitle') }}</p>
                            </div>
                            {{-- <h2 class="mb-4 text-3xl font-bold text-gray-800">
                            </h2>
                            <p class="max-w-2xl mx-auto text-gray-600"></p> --}}
                        </div>

                        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                            <!-- Tarjeta 1 -->
                            <div data-wow-delay="0.1s"
                                class="p-6 text-center transition-all duration-300 rounded-lg wow fadeInUp bg-gray-50 hover:bg-white hover:shadow-lg">
                                <div
                                    class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="mb-2 text-xl font-semibold">{{ __('store.quality_guaranteed_title') }}</h3>
                                <p class="text-gray-600">{{ __('store.quality_guaranteed_text') }}</p>
                            </div>

                            <!-- Tarjeta 2 -->
                            <div data-wow-delay="0.3s"
                                class="p-6 text-center transition-all duration-300 rounded-lg wow fadeInUp bg-gray-50 hover:bg-white hover:shadow-lg">
                                <div
                                    class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="mb-2 text-xl font-semibold">{{ __('store.competitive_prices_title') }}</h3>
                                <p class="text-gray-600">{{ __('store.competitive_prices_text') }}</p>
                            </div>

                            <!-- Tarjeta 3 -->
                            <div data-wow-delay="0.5s"
                                class="p-6 text-center transition-all duration-300 rounded-lg wow fadeInUp bg-gray-50 hover:bg-white hover:shadow-lg">
                                <div
                                    class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-yellow-100 rounded-full">
                                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="mb-2 text-xl font-semibold">{{ __('store.timely_delivery_title') }}</h3>
                                <p class="text-gray-600">{{ __('store.timely_delivery_text') }}</p>
                            </div>

                            <!-- Tarjeta 4 -->
                            <div data-wow-delay="0.7s"
                                class="p-6 text-center transition-all duration-300 rounded-lg wow fadeInUp bg-gray-50 hover:bg-white hover:shadow-lg">
                                <div
                                    class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
                                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="mb-2 text-xl font-semibold">{{ __('store.authenticity_title') }}</h3>
                                <p class="text-gray-600">{{ __('store.authenticity_text') }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Opción 2: Diseño con estadísticas -->
                <section class="py-16 bg-gray-50">
                    <div class="container px-4 mx-auto">
                        <div class="flex flex-col items-center lg:flex-row">
                            <div class="mb-10 lg:w-1/2 lg:mb-0 lg:pr-10 wow fadeInLeft">
                                {{-- <h2 class="mb-4 text-3xl font-bold text-gray-800">{{
                                    __('store.why_businesses_choose_us_title') }}</h2> --}}
                                <h5 class="mb-6 text-gray-600">{{ __('store.why_businesses_choose_us_text') }}</h5>

                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <p class="ml-3 text-gray-700">{{ __('store.businesses_stat_1') }}</p>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <p class="ml-3 text-gray-700">{{ __('store.businesses_stat_2') }}</p>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <p class="ml-3 text-gray-700">{{ __('store.businesses_stat_3') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-6 lg:w-1/2 wow fadeInRight">
                                <div class="p-6 text-center bg-white rounded-lg shadow-sm">
                                    <div class="mb-2 text-3xl font-bold text-blue-600">{{
                                        __('store.satisfied_clients_percentage') }}</div>
                                    <p class="text-gray-600">{{ __('store.satisfied_clients_text') }}</p>
                                </div>
                                <div class="p-6 text-center bg-white rounded-lg shadow-sm">
                                    <div class="mb-2 text-3xl font-bold text-green-600">{{
                                        __('store.support_availability') }}</div>
                                    <p class="text-gray-600">{{ __('store.support_availability_text') }}</p>
                                </div>
                                <div class="p-6 text-center bg-white rounded-lg shadow-sm">
                                    <div class="mb-2 text-3xl font-bold text-yellow-600">{{ __('store.years_experience')
                                        }}</div>
                                    <p class="text-gray-600">{{ __('store.years_experience_text') }}</p>
                                </div>
                                <div class="p-6 text-center bg-white rounded-lg shadow-sm">
                                    <div class="mb-2 text-3xl font-bold text-red-600">{{ __('store.business_partners')
                                        }}</div>
                                    <p class="text-gray-600">{{ __('store.business_partners_text') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Opción 3: Testimonios de clientes -->
                <section class="py-16 bg-white">
                    <div class="container px-4 mx-auto">
                        <div class="mb-12 text-center wow fadeInUp">
                            <h2 class="mb-4 text-3xl font-bold text-gray-800">{{ __('store.client_testimonials_title')
                                }}</h2>
                            {{-- <p class="max-w-2xl mx-auto text-gray-600">{{ __('store.client_testimonials_subtitle')
                                }}
                            </p> --}}
                        </div>

                        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                            <!-- Testimonio 1 -->
                            <div class="p-6 rounded-lg bg-gray-50 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="flex items-center justify-center w-12 h-12 mr-4 bg-blue-100 rounded-full">
                                        <span class="font-bold text-blue-600">{{ __('store.testimonial_1_initials')
                                            }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold">{{ __('store.testimonial_1_name') }}</h4>
                                        <p class="text-sm text-gray-500">{{ __('store.testimonial_1_position') }}</p>
                                    </div>
                                </div>
                                <p class="italic text-gray-700">"{{ __('store.testimonial_1_quote') }}"</p>
                                <div class="flex mt-3 text-yellow-400">
                                    ★★★★★
                                </div>
                            </div>

                            <!-- Testimonio 2 -->
                            <div class="p-6 rounded-lg bg-gray-50 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="flex items-center justify-center w-12 h-12 mr-4 bg-green-100 rounded-full">
                                        <span class="font-bold text-green-600">{{ __('store.testimonial_2_initials')
                                            }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold">{{ __('store.testimonial_2_name') }}</h4>
                                        <p class="text-sm text-gray-500">{{ __('store.testimonial_2_position') }}</p>
                                    </div>
                                </div>
                                <p class="italic text-gray-700">"{{ __('store.testimonial_2_quote') }}"</p>
                                <div class="flex mt-3 text-yellow-400">
                                    ★★★★★
                                </div>
                            </div>

                            <!-- Testimonio 3 -->
                            <div class="p-6 rounded-lg bg-gray-50 wow fadeInUp" data-wow-delay="0.5s">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="flex items-center justify-center w-12 h-12 mr-4 bg-purple-100 rounded-full">
                                        <span class="font-bold text-purple-600">{{ __('store.testimonial_3_initials')
                                            }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold">{{ __('store.testimonial_3_name') }}</h4>
                                        <p class="text-sm text-gray-500">{{ __('store.testimonial_3_position') }}</p>
                                    </div>
                                </div>
                                <p class="italic text-gray-700">"{{ __('store.testimonial_3_quote') }}"</p>
                                <div class="flex mt-3 text-yellow-400">
                                    ★★★★★
                                </div>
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