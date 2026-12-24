<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="flex items-center justify-center ">
                <img src="{{ asset('img/logo3.png') }}" style="max-width: 50%;">
            </div>
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            {{ __('store.confirm_1') }}
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div>
                <x-label for="password" value="{{ __('store.contrasena') }}" />
                <x-input id="password" class="block w-full mt-1" type="password" name="password" required
                    autocomplete="current-password" autofocus />
            </div>

            <div class="flex justify-end mt-4">
                <x-button class="ms-4">
                    {{ __('store.btn_confirm') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>