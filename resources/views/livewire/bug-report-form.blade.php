<div>
    <!-- Botón para abrir el modal -->
    <button wire:click="openModal" type="button" class="btn btn-danger">
        <i class="fas fa-bug me-1"></i>{{ __('store.report_bug') }}
    </button>

    <!-- Modal - controlado por Livewire -->
    @if($showModal)
    <div class="modal fade show d-block" tabindex="-1"
        style="background-color: rgba(0,0,0,0.5); position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="margin: 1.75rem auto;">
            <div class="modal-content" style="max-height: 90vh;">
                <div class="text-white modal-header bg-danger">
                    <h5 class="modal-title">
                        <i class="fas fa-bug me-2"></i>{{ __('store.report_bug_title') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <form wire:submit.prevent="submit" enctype="multipart/form-data"
                    style="overflow-y: auto; max-height: calc(90vh - 130px);">
                    <div class="modal-body">
                        <!-- Mensaje de éxito -->
                        @if($successMessage)
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ $successMessage }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>{{ __('store.title_label') }} *
                            </label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                wire:model="title" placeholder="{{ __('store.title_placeholder') }}">
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1"></i>{{ __('store.description_label') }} *
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                wire:model="description" rows="4"
                                placeholder="{{ __('store.description_placeholder') }}"></textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Campo de captura de imagen -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-camera me-1"></i>{{ __('store.screenshot_label') }}
                            </label>

                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center">
                                        @if($temporaryImageUrl)
                                        <div class="mb-3">
                                            <img src="{{ $temporaryImageUrl }}" alt="Vista previa"
                                                class="border rounded img-fluid" style="max-height: 200px;">
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    wire:click="removeImage">
                                                    <i class="fas fa-trash-alt"></i> {{ __('store.screenshot_remove') }}
                                                </button>
                                            </div>
                                        </div>
                                        @else
                                        <div class="p-4 border rounded upload-area bg-light">
                                            <i class="mb-3 fas fa-cloud-upload-alt fa-3x text-muted"></i>
                                            <p class="mb-2">{{ __('store.screenshot_drag') }}</p>
                                            <input type="file" wire:model="image" accept="image/*"
                                                class="form-control @error('image') is-invalid @enderror"
                                                style="display: inline-block; width: auto;">
                                            <small class="mt-2 text-muted d-block">
                                                {{ __('store.screenshot_formats') }}
                                            </small>
                                        </div>
                                        @endif

                                        @error('image')
                                        <div class="mt-2 text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link me-1"></i>{{ __('store.url_label') }}
                            </label>
                            <input type="url" class="form-control bg-light" id="url" wire:model="url" readonly>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> {{ __('store.url_captured') }}
                            </small>
                        </div>

                        <div class="alert alert-info">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    <strong>{{ __('store.tips_title') }}</strong>
                                    <ul class="mt-1 mb-0">
                                        <li>{{ __('store.tip_1') }}</li>
                                        <li>{{ __('store.tip_2') }}</li>
                                        <li>{{ __('store.tip_3') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">
                            <i class="fas fa-times me-1"></i>{{ __('store.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-danger" wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                <i class="fas fa-paper-plane me-1"></i>{{ __('store.send') }}
                            </span>
                            <span wire:loading>
                                <span class="spinner-border spinner-border-sm me-1"></span>{{ __('store.sending') }}
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('report-sent', () => {
            // Cerrar el modal después de 1 segundo
            setTimeout(() => {
                Livewire.dispatch('close-modal');
            }, 500);
        });

        Livewire.on('close-modal', () => {
            // Esto actualizará el componente para cerrar el modal
            const component = document.querySelector('[wire\\:id]');
            if (component && component.__livewire) {
                // Forzar el cierre del modal desde el componente
                Livewire.dispatchTo('bug-report-form', 'closeModal');
            }
        });
    });
</script>