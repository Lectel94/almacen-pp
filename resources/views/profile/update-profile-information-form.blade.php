<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        {{ __('store.info_perfil') }}
    </x-slot>

    <x-slot name="description">
        {{ __('store.text_perfil_1') }}
    </x-slot>

    <x-slot name="form">
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
        <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4">
            <!-- Profile Photo File Input -->
            <input type="file" id="photo" class="hidden" wire:model.live="photo" x-ref="photo" x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

            <x-label for="photo" value="{{ __('store.imagen') }}" />

            <!-- Current Profile Photo -->
            <div class="mt-2" x-show="! photoPreview">
                <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}"
                    class="object-cover rounded-full size-20">
            </div>

            <!-- New Profile Photo Preview -->
            <div class="mt-2" x-show="photoPreview" style="display: none;">
                <span class="block bg-center bg-no-repeat bg-cover rounded-full size-20"
                    x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                </span>
            </div>

            <x-secondary-button class="mt-2 me-2" type="button" x-on:click.prevent="$refs.photo.click()">
                {{ __('store.select_new_imagen') }}
            </x-secondary-button>

            @if ($this->user->profile_photo_path)
            <x-secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                {{ __('store.remove_imagen') }}
            </x-secondary-button>
            @endif

            <x-input-error for="photo" class="mt-2" />
        </div>
        @endif

        <!-- Name -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="name" value="{{ __('store.name') }}" />
            <x-input id="name" type="text" class="block w-full mt-1" wire:model="state.name" required
                autocomplete="name" />
            <x-input-error for="name" class="mt-2" />
        </div>



        <!-- Email -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="email" value="{{ __('store.correo') }}" />
            <x-input id="email" type="email" class="block w-full mt-1" wire:model="state.email" required
                autocomplete="username" />
            <x-input-error for="email" class="mt-2" />

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && !
            $this->user->hasVerifiedEmail())
            <p class="mt-2 text-sm">
                {{ __('store.correo_text_1') }}

                <button type="button"
                    class="text-sm text-gray-600 underline rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    wire:click.prevent="sendEmailVerification">
                    {{ __('store.correo_text_2') }}
                </button>
            </p>

            @if ($this->verificationLinkSent)
            <p class="mt-2 text-sm font-medium text-green-600">
                {{ __('store.correo_text_3') }}
            </p>
            @endif
            @endif
        </div>

        <!-- Business Name -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="business_name" value="{{ __('store.empresa') }}" />
            <x-input id="business_name" type="text" class="block w-full mt-1" wire:model="state.business_name"
                required />
            <x-input-error for="business_name" class="mt-2" />
        </div>

        <!-- Address -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="address" value="{{ __('store.direccion') }}" />
            <x-input id="address" type="text" class="block w-full mt-1" wire:model="state.address" required />
            <x-input-error for="address" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="phone" value="{{ __('store.phone') }}" />
            <x-input id="phone" type="text" class="block w-full mt-1" wire:model="state.phone" required />
            <x-input-error for="phone" class="mt-2" />
        </div>

        <!-- City -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="city" value="{{ __('store.city') }}" />
            <x-input id="city" type="text" class="block w-full mt-1" wire:model="state.city" />
            <x-input-error for="city" class="mt-2" />
        </div>

        <!-- State -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="state" value="{{ __('store.state') }}" />
            <x-input id="state" type="text" class="block w-full mt-1" wire:model="state.state" />
            <x-input-error for="state" class="mt-2" />
        </div>

        <!-- Zip Code -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="zip_code" value="{{ __('store.codigo_postal') }}" />
            <x-input id="zip_code" type="text" class="block w-full mt-1" wire:model="state.zip_code" />
            <x-input-error for="zip_code" class="mt-2" />
        </div>

        <!-- Business Type (Sole, Owner, Partnership, Corporation) -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="business_type" value="{{ __('store.tipo_negocio') }}" />
            <select id="business_type" class="block w-full mt-1" wire:model="state.business_type">
                <option value="Sole">{{ __('Sole') }}</option>
                <option value="Owner">{{ __('Owner') }}</option>
                <option value="Partnership">{{ __('Partnership') }}</option>
                <option value="Corporation">{{ __('Corporation') }}</option>
            </select>
            <x-input-error for="business_type" class="mt-2" />
        </div>

        <!-- Tax ID No -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="tax_id_no" value="{{ __('store.num_id_fis') }}" />
            <x-input id="tax_id_no" type="text" class="block w-full mt-1" wire:model="state.tax_id_no" />
            <x-input-error for="tax_id_no" class="mt-2" />
        </div>

        <!-- Receiving Hours -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="receiving_hours" value="{{ __('store.horario_recep') }}" />
            {{--
            <x-input id="receiving_hours" type="text" class="block w-full mt-1" wire:model="state.receiving_hours" />
            --}}
            <input wire:model="state.receiving_hours" type="datetime-local" id="receiving_hours"
                class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
            <x-input-error for="receiving_hours" class="mt-2" />
        </div>

        <!-- Chain Stores (Yes/No) -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="chain_stores" value="{{ __('store.tiendas_cadenas') }}" />
            <select id="chain_stores" class="block w-full mt-1" wire:model="state.chain_stores">
                <option value="Yes">{{ __('Yes') }}</option>
                <option value="No">{{ __('No') }}</option>
            </select>
            <x-input-error for="chain_stores" class="mt-2" />
        </div>

        <!-- Zone -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="zone" value="{{ __('store.zona') }}" />
            <x-input id="zone" type="text" class="block w-full mt-1" wire:model="state.zone" />
            <x-input-error for="zone" class="mt-2" />
        </div>

        {{--
        <!-- Darte -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="darte" value="{{ __('Darte') }}" />
            <x-input id="darte" type="text" class="block w-full mt-1" wire:model="state.darte" />
            <x-input-error for="darte" class="mt-2" />
        </div>

        <!-- Broker No. -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="broker_no" value="{{ __('Broker No.') }}" />
            <x-input id="broker_no" type="text" class="block w-full mt-1" wire:model="state.broker_no" />
            <x-input-error for="broker_no" class="mt-2" />
        </div> --}}



    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3" on="saved">
            {{ __('store.guardado') }}
        </x-action-message>

        <x-button wire:loading.attr="disabled" wire:target="photo">
            {{ __('store.btn_guardar') }}
        </x-button>
    </x-slot>
</x-form-section>