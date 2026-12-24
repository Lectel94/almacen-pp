<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="flex items-center justify-center ">
                <img src="{{ asset('img/logo3.png') }}" style="max-width: 50%;">
            </div>
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            {{ __('store.forgot_1') }}
        </div>

        @session('status')
        <div class="mb-4 text-sm font-medium text-green-600">
            {{ $value }}
        </div>
        @endsession

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="block">
                <x-label for="email" value="{{ __('store.correo') }}" />
                <x-input id="email" class="block w-full mt-1" type="email" name="email" :value="old('email')" required
                    autofocus autocomplete="username" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('store.btn_reset') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>