<x-form-section submit="updatePassword">
    <x-slot name="title">
        {{ __('store.update_pass') }}
    </x-slot>

    <x-slot name="description">
        {{ __('store.pass_text_1') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="current_password" value="{{ __('store.actual_pass') }}" />
            <x-input id="current_password" type="password" class="block w-full mt-1" wire:model="state.current_password"
                autocomplete="current-password" />
            <x-input-error for="current_password" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="password" value="{{ __('store.new_pass') }}" />
            <x-input id="password" type="password" class="block w-full mt-1" wire:model="state.password"
                autocomplete="new-password" />
            <x-input-error for="password" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="password_confirmation" value="{{ __('store.confirm_pass') }}" />
            <x-input id="password_confirmation" type="password" class="block w-full mt-1"
                wire:model="state.password_confirmation" autocomplete="new-password" />
            <x-input-error for="password_confirmation" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3" on="saved">
            {{ __('store.guardado') }}
        </x-action-message>

        <x-button>
            {{ __('store.btn_guardar') }}
        </x-button>
    </x-slot>
</x-form-section>