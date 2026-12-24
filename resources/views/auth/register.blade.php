<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            {{-- <div style="display: flex;justify-content: center;align-items: center;"> --}}
                <div class="flex items-center justify-center ">
                    <img src="{{ asset('img/logo3.png') }}" style="max-width: 50%;">
                </div>

        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name" value="{{ __('store.name') }}" />
                <x-input id="name" class="block w-full mt-1" type="text" name="name" :value="old('name')" required
                    autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="{{ __('store.correo') }}" />
                <x-input id="email" class="block w-full mt-1" type="email" name="email" :value="old('email')" required
                    autocomplete="username" />
            </div>

            <!-- Business Name -->
            <div class="mt-4">
                <x-label for="business_name" value="{{ __('store.empresa') }}" />
                <x-input id="business_name" class="block w-full mt-1" type="text" name="business_name" required
                    :value="old('business_name')" />
            </div>

            <!-- Address -->
            <div class="mt-4">
                <x-label for="address" value="{{ __('store.direccion') }}" />
                <x-input id="address" class="block w-full mt-1" type="text" name="address" required
                    :value="old('address')" />
            </div>

            <!-- Phone -->
            <div class="mt-4">
                <x-label for="phone" value="{{ __('store.phone') }}" />
                <x-input id="phone" class="block w-full mt-1" type="text" name="phone" required :value="old('phone')" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('store.contrasena') }}" />
                <x-input id="password" class="block w-full mt-1" type="password" name="password" required
                    autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('store.confirm_pass') }}" />
                <x-input id="password_confirmation" class="block w-full mt-1" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
            <div class="mt-4">
                <x-label for="terms">
                    <div class="flex items-center">
                        <x-checkbox name="terms" id="terms" required />

                        <div class="ms-2">
                            {!! __('I agree to the :terms_of_service and :privacy_policy', [
                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'"
                                class="text-sm text-gray-600 underline rounded-md hover:text-green-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('store.terminos').'</a>',
                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'"
                                class="text-sm text-gray-600 underline rounded-md hover:text-green-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('store.politica').'</a>',
                            ]) !!}
                        </div>
                    </div>
                </x-label>
            </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="text-sm text-gray-600 underline rounded-md hover:text-green -900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    {{ __('store.login') }}
                </a>

                <x-button class="bg-green-600 ms-4 focus:bg-green-900">
                    {{ __('store.register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>