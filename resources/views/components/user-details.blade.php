@props(['user'])

<div class="w-full max-w-sm mx-auto" x-data="{ open: false }">
    <!-- Botón para abrir el modal -->
    <button @click="open = true" class="px-4 py-2 font-semibold text-white bg-blue-600 rounded hover:bg-blue-700">
        {{ __('store.ver_detalles') }}
    </button>

    <!-- Modal con Alpine -->
    <div x-show="open" style="display: none;" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <!-- Contenedor del modal para centrar -->
        <div @click.away="open = false"
            class="w-full max-w-2xl max-h-full p-4 mx-4 overflow-y-auto bg-white rounded-lg shadow-xl sm:mx-6 md:mx-8 lg:mx-8">
            <!-- Encabezado -->
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-xl font-semibold text-gray-800">{{ __('store.usuario') }} {{ $user->name }}</h5>
                <button @click="open = false" class="text-gray-600 hover:text-gray-800">&times;</button>
            </div>

            <!-- Contenido -->
            <div class="space-y-4">
                {{-- Información de la orden --}}
                <div>

                    <p><strong>{{ __('store.name') }}:</strong> {{ $user->name }}</p>
                    <p><strong>{{ __('store.correo') }}:</strong> {{ $user->email }}</p>
                    <p><strong>{{ __('store.empresa') }}:</strong> {{ $user->business_name }}</p>
                    <p><strong>{{ __('store.phone') }}:</strong> {{ $user->phone }}</p>
                    <p><strong>{{ __('store.city') }}:</strong> {{ $user->city }}</p>
                    <p><strong>{{ __('store.state') }}:</strong> {{ $user->state }}</p>
                    <p><strong>{{ __('store.codigo_postal') }}:</strong> {{ $user->zip_code }}</p>
                    <p><strong>{{ __('store.tipo_negocio') }}:</strong> {{ $user->business_type }}</p>
                    <p><strong>{{ __('store.num_id_fis') }}:</strong> {{ $user->tax_id_no }}</p>
                    <p><strong>{{ __('store.horario_recep') }}:</strong> {{ $user->receiving_hours }}</p>
                    <p><strong>{{ __('store.tiendas_cadenas') }}:</strong> {{ $user->chain_stores }}</p>
                    <p><strong>{{ __('store.zona') }}:</strong> {{ $user->zone }}</p>
                    <p><strong>{{ __('store.fecha_creado') }}:</strong> {{ $user->created_at }}</p>


                </div>


            </div>

            <!-- Pie del modal -->
            <div class="flex justify-end mt-4">
                <button @click="open = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    {{ __('store.btn_cerrar') }}
                </button>
            </div>
        </div>
    </div>
</div>