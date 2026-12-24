<div>
    <!-- Botón para abrir el modal -->
    <div class="flex justify-end mb-4">
        <button wire:click="openModal" class="px-4 py-2 font-semibold text-white bg-gray-500 rounded hover:bg-gray-700">
            {{ __('store.crear') }}
        </button>
    </div>

    <!-- Modal -->
    <div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak
        class="fixed inset-0 z-10 flex items-center justify-center w-screen overflow-y-auto bg-black bg-opacity-50"
        style="display: none;">
        <div class="w-full max-w-2xl p-6 space-y-4 overflow-y-auto bg-white rounded-lg "
            style="position: absolute; top: 70px" @click.away="open = false">
            <h2 class="mb-4 text-xl">{{ __('store.crear') }}</h2>
            <form wire:submit.prevent="createUser" class="grid grid-cols-1 gap-4 md:grid-cols-2">


                <div class="mt-4">
                    <x-label for="name" value="{{ __('store.name') }}" />
                    <x-input id="name" wire:model='name' class="block w-full mt-1" type="text" name="name" required
                        autofocus autocomplete="name" />
                    @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <x-label for="email" value="{{ __('store.correo') }}" />
                    <x-input id="email" wire:model='email' class="block w-full mt-1" type="email" name="email"
                        :value="old('email')" required autocomplete="username" />
                    @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <x-label for="password" value="{{ __('store.contrasena') }}" />
                    <x-input id="password" wire:model='password' class="block w-full mt-1" type="password"
                        name="password" required autocomplete="new-password" />
                    @error('password') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                {{-- <div class="mt-4">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                    <x-input id="password_confirmation" class="block w-full mt-1" type="password"
                        name="password_confirmation" required autocomplete="new-password" />
                    @error('password_confirmation') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div> --}}

                <!-- Business Name -->
                <div class="mt-4">
                    <x-label for="business_name" value="{{ __('store.business') }}" />
                    <x-input id="business_name" wire:model='business_name' class="block w-full mt-1" type="text"
                        name="business_name" required />
                    @error('business_name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Address -->
                <div class="mt-4">
                    <x-label for="address" value="{{ __('store.direccion') }}" />
                    <x-input id="address" wire:model='address' class="block w-full mt-1" type="text" name="address"
                        required />
                    @error('address') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Phone -->
                <div class="mt-4">
                    <x-label for="phone" value="{{ __('store.phone') }}" />
                    <x-input id="phone" wire:model='phone' class="block w-full mt-1" type="text" name="phone"
                        required />
                    @error('phone') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Ciudad -->
                <div class="mt-4">
                    <x-label for="city" value="{{ __('store.city') }}" />
                    <x-input id="city" wire:model='city' class="block w-full mt-1" type="text" name="city" />
                    @error('city') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Estado -->
                <div class="mt-4">
                    <x-label for="state" value="{{ __('store.state') }}" />
                    <x-input id="state" wire:model='state' class="block w-full mt-1" type="text" name="state" />
                    @error('state') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Código Postal -->
                <div class="mt-4">
                    <x-label for="zip_code" value="{{ __('store.codigo_postal') }}" />
                    <x-input id="zip_code" wire:model='zip_code' class="block w-full mt-1" type="text"
                        name="zip_code" />
                    @error('zip_code') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Tipo de negocio -->
                <div class="mt-4">
                    <x-label for="business_type" value="{{ __('store.tipo_negocio') }}" />
                    <select id="business_type" class="block w-full mt-1" wire:model="business_type">
                        <option value="0" hidden selected> {{ __('Seleccinar') }}</option>
                        <option value="Sole">{{ __('Sole') }}</option>
                        <option value="Owner">{{ __('Owner') }}</option>
                        <option value="Partnership">{{ __('Partnership') }}</option>
                        <option value="Corporation">{{ __('Corporation') }}</option>
                    </select>
                    @error('business_type') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- N° de ID fiscal -->
                <div class="mt-4">
                    <x-label for="tax_id_no" value="{{ __('store.num_id_fis') }}" />
                    <x-input id="tax_id_no" wire:model='tax_id_no' class="block w-full mt-1" type="text"
                        name="tax_id_no" />
                    @error('tax_id_no') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Horas de recepción -->
                <div class="mt-4">
                    <x-label for="receiving_hours" value="{{ __('store.horario_recep') }}" />
                    <input wire:model="receiving_hours" type="datetime-local" id="receiving_hours"
                        class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" />
                    @error('receiving_hours') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Tiendas en cadena -->
                <div class="mt-4">
                    <x-label for="chain_stores" value="{{ __('store.tiendas_cadenas') }}" />
                    <select id="chain_stores" class="block w-full mt-1" wire:model="chain_stores">
                        <option value="0" hidden selected> {{ __('Seleccinar') }}</option>
                        <option value="Yes">{{ __('Yes') }}</option>
                        <option value="No">{{ __('No') }}</option>
                    </select>
                    @error('chain_stores') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Zona -->
                <div class="mt-4">
                    <x-label for="zone" value="{{ __('store.zona') }}" />
                    <x-input id="zone" wire:model='zone' class="block w-full mt-1" type="text" name="zone" />
                    @error('zone') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end col-span-1 mt-4 space-x-2 md:col-span-2">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">{{ __('store.btn_cancelar') }}</button>
                    <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded gray:bg-green-700">{{
                        __('store.btn_guardar') }}

                    </button>
                </div>




            </form>
        </div>
    </div>
</div>