{{-- //navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn
fixed top-0 z-50 w-full bg-white border-b border-gray-100 wow fadeIn --}}

<nav x-data="{ open: false }" id="nav_ray" class="z-50 w-full wow fadeIn navbar-light navbar-expand-lg">
    <!-- Primary Navigation Menu -->
    <div class="px-4 mx-auto max-w-10xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex items-center shrink-0 ">
                    <a href="{{ route('home') }}" class="">
                        <x-application-mark class="block " />

                    </a>
                </div>


            </div>





            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex" style="padding-right: 10px;">
                    {{-- <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                        {{ __('Store') }}
                    </x-nav-link> --}}


                    @hasanyrole('Admin|Vendedor|Almacen')
                    <x-nav-link href="{{ route('admin') }}" :active="request()->routeIs('admin')">
                        {{ __('Admin') }}
                    </x-nav-link>
                    @endhasanyrole

                    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('admin')">
                        {{ __('store.home') }}
                    </x-nav-link>


                    @auth
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('admin')">
                        {{ __('store.productos') }}
                    </x-nav-link>

                    @endauth



                    <x-nav-link href="{{ route('about_us') }}" :active="request()->routeIs('admin')">
                        {{ __('store.footer_about_us') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('admin')">
                        {{ __('store.contact') }}
                    </x-nav-link>


                    @auth



                    @else

                    <x-nav-link href="{{ route('login') }}" :active="request()->routeIs('admin')">
                        {{ __('store.login') }}
                    </x-nav-link>
                    <x-nav-link href="{{ route('register') }}" :active="request()->routeIs('admin')">
                        {{ __('store.register') }}
                    </x-nav-link>

                    @endauth




                </div>

                @auth
                <!-- Teams Dropdown -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                <div class="relative ms-3">
                    <x-dropdown align="right" width="60">
                        <x-slot name="trigger">
                            <span class="inline-flex rounded-md">
                                <button type="button"
                                    class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out bg-white border border-transparent rounded-md hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50">
                                    {{ Auth::user()->currentTeam->name }}

                                    <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                    </svg>
                                </button>
                            </span>
                        </x-slot>

                        <x-slot name="content">
                            <div class="w-60">
                                {{--
                                <!-- Team Management -->
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Manage Team') }}
                                </div> --}}

                                <!-- Team Settings -->
                                <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                    {{ __('Team Settings') }}
                                </x-dropdown-link>

                                @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                <x-dropdown-link href="{{ route('teams.create') }}">
                                    {{ __('Create New Team') }}
                                </x-dropdown-link>
                                @endcan

                                <!-- Team Switcher -->
                                @if (Auth::user()->allTeams()->count() > 1)
                                <div class="border-t border-gray-200"></div>

                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Switch Teams') }}
                                </div>

                                @foreach (Auth::user()->allTeams() as $team)
                                <x-switchable-team :team="$team" />
                                @endforeach
                                @endif
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
                @endif

                <style>
                    /* En un archivo CSS o en la sección de estilos */
                    .flag-img {
                        transition: filter 0.3s;
                    }

                    .flag-img.grayscale {
                        filter: grayscale(100%);
                    }

                    .flag-img.grayscale:hover {
                        filter: none;
                    }
                </style>

                @endauth
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('change-lang', ['lang' => 'es']) }}" style="display:inline-block;">
                        <img src="{{ asset('banderas/es.png') }}" alt="Español" width="24" height="16"
                            class="flag-img {{ app()->getLocale() != 'es' ? 'grayscale' : '' }}">
                    </a>
                    <a href="{{ route('change-lang', ['lang' => 'en']) }}" style="display:inline-block;">
                        <img src="{{ asset('banderas/en.png') }}" alt="English" width="24" height="16"
                            class="flag-img {{ app()->getLocale() != 'en' ? 'grayscale' : '' }}">
                    </a>
                </div>
                @auth

                <!-- En la cabecera (o donde quieras el botón) -->

                @livewire('cart')





                <!-- En un lugar accesible para el modal (por ejemplo, en el main) -->
                {{-- @livewire('cart') --}}

                <!-- Settings Dropdown -->
                <div class="relative ms-3">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                            <button
                                class="flex text-sm transition border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300">
                                <img class="object-cover rounded-full size-8"
                                    src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                            </button>
                            @else
                            <span class="inline-flex rounded-md">
                                <button type="button"
                                    class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out bg-white border border-transparent rounded-md hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50">
                                    {{ Auth::user()->name }}

                                    <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                            </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            {{--
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div> --}}

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('store.perfil') }}
                            </x-dropdown-link>

                            <x-dropdown-link href="{{ route('my-orders') }}">
                                {{ __('store.mis_ordenes') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                            <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                {{ __('API Tokens') }}
                            </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                    {{ __('store.cerrar_sesion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>



                @endauth
            </div>

            <!-- Hamburger -->
            <div class="flex items-center space-x-2 -me-2 sm:hidden">

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('change-lang', ['lang' => 'es']) }}" style="display:inline-block;">
                        <img src="{{ asset('banderas/es.png') }}" alt="Español" width="24" height="16"
                            class="flag-img {{ app()->getLocale() != 'es' ? 'grayscale' : '' }}">
                    </a>
                    <a href="{{ route('change-lang', ['lang' => 'en']) }}" style="display:inline-block;">
                        <img src="{{ asset('banderas/en.png') }}" alt="English" width="24" height="16"
                            class="flag-img {{ app()->getLocale() != 'en' ? 'grayscale' : '' }}">
                    </a>
                </div>
                @auth
                @livewire('cart')
                @endauth
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 text-gray-400 transition duration-150 ease-in-out rounded-md hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">
            {{-- <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link> --}}

            @auth
            @hasanyrole('Admin|Vendedor|Almacen')
            <x-responsive-nav-link href="{{ route('admin') }}" :active="request()->routeIs('admin')">
                {{ __('Admin') }}
            </x-responsive-nav-link>
            @endrole
            @endauth

            <x-responsive-nav-link href="{{ route('home') }}" :active="request()->routeIs('admin')">
                {{ __('store.home') }}
            </x-responsive-nav-link>

            @auth
            <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('admin')">
                {{ __('store.productos') }}
            </x-responsive-nav-link>
            @endauth

            <x-responsive-nav-link href="{{ route('about_us') }}" :active="request()->routeIs('admin')">
                {{ __('store.footer_about_us') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('contact') }}" :active="request()->routeIs('admin')">
                {{ __('store.contact') }}
            </x-responsive-nav-link>


        </div>

        @auth
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div class="shrink-0 me-3">
                    <img class="object-cover rounded-full size-10" src="{{ Auth::user()->profile_photo_url }}"
                        alt="{{ Auth::user()->name }}" />
                </div>
                @endif

                <div>
                    <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                    {{ __('store.perfil') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link href="{{ route('my-orders') }}">
                    {{ __('store.mis_ordenes') }}
                </x-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                <x-responsive-nav-link href="{{ route('api-tokens.index') }}"
                    :active="request()->routeIs('api-tokens.index')">
                    {{ __('API Tokens') }}
                </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                        {{ __('store.cerrar_sesion') }}
                    </x-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                <div class="border-t border-gray-200"></div>

                {{-- <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('Manage Team') }}
                </div> --}}

                <!-- Team Settings -->
                <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}"
                    :active="request()->routeIs('teams.show')">
                    {{ __('Team Settings') }}
                </x-responsive-nav-link>

                @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                    {{ __('Create New Team') }}
                </x-responsive-nav-link>
                @endcan

                <!-- Team Switcher -->
                @if (Auth::user()->allTeams()->count() > 1)
                <div class="border-t border-gray-200"></div>

                <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('Switch Teams') }}
                </div>

                @foreach (Auth::user()->allTeams() as $team)
                <x-switchable-team :team="$team" component="responsive-nav-link" />
                @endforeach
                @endif
                @endif
            </div>
        </div>
        @else
        <x-responsive-nav-link href="{{ route('login') }}" :active="request()->routeIs('admin')">
            {{ __('store.login') }}
        </x-responsive-nav-link>

        <x-responsive-nav-link href="{{ route('register') }}" :active="request()->routeIs('admin')">
            {{ __('store.register') }}
        </x-responsive-nav-link>


        @endauth
    </div>
</nav>