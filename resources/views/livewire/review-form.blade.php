<div>
    <style>
        .rating-stars span {
            font-size: 24px;
            cursor: pointer;
        }

        .rating-stars span:hover {
            color: #ffc107;
        }
    </style>
    @if (session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if (session()->has('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <form wire:submit.prevent="submitReview">
        <div class="mb-3">
            <label for="rating" class="text-green-600 form-label">{{ __('store.calificacion') }}</label>
            <div class="rating-stars">
                @for ($i = 1; $i <= 5; $i++) <span wire:click="setRating({{ $i }})"
                    style="cursor: pointer; font-size: 24px;"
                    class="{{ $i <= $rating ? 'text-warning' : 'text-muted' }}">
                    ★
                    </span>
                    @endfor
            </div>
            @error('rating') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3 rounded border-bottom">
            <label for="title" class="form-label">{{ __('store.cali_titulo') }}</label>
            <input type="text" class="border-0 form-control" id="title" wire:model="title"
                placeholder="{{ __('store.cali_titulo_place') }}">
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3 rounded border-bottom">
            <label for="content" class="form-label">{{ __('store.cali_contenido') }}</label>
            <textarea class="border-0 form-control" id="content" wire:model="content" rows="4"
                placeholder="{{ __('store.cali_contenido_place') }}"></textarea>
            @error('content') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full px-4 py-3 mt-4 mb-4 btn border-secondary text-primary text-uppercase">{{
            __('store.btn_env_review') }}
        </button>
    </form>
</div>