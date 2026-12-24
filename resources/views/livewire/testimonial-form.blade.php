<div class="testimonial-form">
    <style>
        .rating-stars {
            display: flex;
            gap: 4px;
        }

        .rating-star {
            font-size: 28px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #d1d5db;
        }

        .rating-star:hover,
        .rating-star.active {
            color: #fbbf24;
            transform: scale(1.1);
        }

        .rating-star.active {
            color: #f59e0b;
        }

        .testimonial-modal {
            transition: all 0.3s ease;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f4f6;
            border-radius: 50%;
            border-top-color: #3b82f6;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <!-- Mensajes de éxito/error -->
    @if (session()->has('testimonial_success'))
    <div class="p-4 mb-6 text-green-800 bg-green-100 border border-green-200 rounded-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
            {{ session('testimonial_success') }}
        </div>
    </div>
    @endif

    @if (session()->has('testimonial_error'))
    <div class="p-4 mb-6 text-red-800 bg-red-100 border border-red-200 rounded-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                    clip-rule="evenodd" />
            </svg>
            {{ session('testimonial_error') }}
        </div>
    </div>
    @endif

    <!-- Modal para solicitar testimonio -->
    @if ($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div class="w-full max-w-md bg-white rounded-lg shadow-xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">{{ __('store.testimonial_modal_title') }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <p class="mb-6 text-gray-600">{{ __('store.testimonial_modal_message') }}</p>

                <div class="flex justify-end space-x-3">
                    <button wire:click="declineTestimonial"
                        class="px-4 py-2 text-gray-700 transition-colors bg-gray-100 rounded-lg hover:bg-gray-200">
                        {{ __('store.testimonial_modal_cancel') }}
                    </button>
                    <button wire:click="acceptTestimonial"
                        class="px-4 py-2 text-white transition-colors bg-green-600 rounded-lg hover:bg-green-700">
                        {{ __('store.testimonial_modal_accept') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Formulario de testimonio (solo se muestra si el usuario aceptó) -->
    @if ($showForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div class="w-full max-w-md bg-white rounded-lg shadow-xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">{{ __('store.testimonial_form_title') }}</h3>
                    <button wire:click="$set('showForm', false)" class="text-gray-400 hover:text-gray-600">
                        ✕
                    </button>
                </div>

                <form wire:submit.prevent="submitTestimonial" class="space-y-6">
                    <!-- Rating -->
                    <div>
                        <label class="block mb-3 text-sm font-medium text-gray-700">
                            {{ __('store.calificacion') }} <span class="text-red-500">*</span>
                        </label>
                        <div class="rating-stars">
                            @for ($i = 1; $i <= 5; $i++) <span wire:click="setRating({{ $i }})"
                                class="rating-star {{ $i <= $rating ? 'active' : '' }}"
                                title="{{ $i }} {{ __('store.stars') }}">
                                ★
                                </span>
                                @endfor
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            @error('rating')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                            @if($rating > 0)
                            <span class="text-sm text-gray-500">
                                {{ $rating }} {{ __('store.stars_selected') }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <!-- Título -->
                    <div>
                        <label for="title" class="block mb-2 text-sm font-medium text-gray-700">
                            {{ __('store.cali_titulo') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" wire:model.blur="title"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="{{ __('store.cali_titulo_place') }}" maxlength="255">
                        <div class="flex items-center justify-between mt-1">
                            @error('title')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                            @else
                            <span class="text-xs text-gray-500">
                                {{ strlen($title) }}/255 {{ __('store.characters') }}
                            </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div>
                        <label for="content" class="block mb-2 text-sm font-medium text-gray-700">
                            {{ __('store.cali_contenido') }} <span class="text-red-500">*</span>
                        </label>
                        <textarea id="content" wire:model.blur="content" rows="5"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="{{ __('store.cali_contenido_place') }}" maxlength="1000"></textarea>
                        <div class="flex items-center justify-between mt-1">
                            @error('content')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                            @else
                            <span class="text-xs text-gray-500">
                                {{ strlen($content) }}/1000 {{ __('store.characters') }}
                            </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Botón de envío -->
                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full px-6 py-3 font-medium text-white transition-colors bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span wire:loading.remove>
                            {{ __('store.btn_env_testimonial') }}
                        </span>
                        <span wire:loading wire:target="submitTestimonial">
                            <span class="loading-spinner"></span>
                            {{ __('store.sending') }}...
                        </span>


                        {{-- <span wire:loading.remove>{{ __('store.procede_orden') }}</span>
                        <span wire:loading wire:target="proceedToCheckout" class="spinner-border spinner-border-sm"
                            role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="proceedToCheckout" class="ms-2">{{ __('store.cargando')
                            }}</span> --}}


                    </button>
                </form>
            </div>
        </div>
    </div>

    @endif

    @push('js-livewire')
    <script>
        Livewire.on('show-testimonial-modal', () => {
                        console.log('Evento recibido: show-testimonial-modal');
                        setTimeout(() => {
                            @this.set('showModal', true); // Solo funciona en archivos Blade
                        }, 2000);
                    });


                    Livewire.on('swal', function(data) {

                        Swal.fire({
                        text: data[0].title,
                        icon: data[0].icon,
                        confirmButtonText: '{{ __('store.btn_aceptar') }}',
                        timer:data[0].timer, // en milisegundos // Tiempo en milisegundos (5 segundos)
                        timerProgressBar: true, // Muestra la barra de progreso del tiempo
                        });


                    });

    </script>
    @endpush


</div>