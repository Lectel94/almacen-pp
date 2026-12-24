<div>
    <style>
        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rating-stars {
            font-size: 20px;
            position: relative;
            display: inline-block;
        }

        .stars-container {
            position: relative;
            display: inline-flex;
        }

        .stars-background,
        .stars-filled {
            display: flex;
        }

        .stars-background {
            color: #6c757d;
            /* Color gris para estrellas inactivas */
        }

        .stars-filled {
            position: absolute;
            top: 0;
            left: 0;
            color: #ffc107;
            /* Color amarillo para estrellas activas */
            overflow: hidden;
            white-space: nowrap;
        }

        .star {
            margin-right: 2px;
        }

        .rating-value,
        .text-muted {
            font-size: 14px;
            color: #666;
        }
    </style>
    <div class="product-rating">

        <div class="rating-stars">
            @if ($averageRating > 0)
            @php
            $fullStars = floor($averageRating);
            $hasHalfStar = $averageRating - $fullStars >= 0.5;
            $percentage = ($averageRating / 5) * 100;
            @endphp

            <div class="stars-container">
                <!-- Estrellas de fondo (grises) -->
                <div class="stars-background">
                    @for ($i = 1; $i <= 5; $i++) <span class="star">★</span>
                        @endfor
                </div>
                <!-- Estrellas delanteras (amarillas) con ancho basado en el rating -->
                <div class="stars-filled" style="width: {{ $percentage }}%">
                    @for ($i = 1; $i <= 5; $i++) <span class="star">★</span>
                        @endfor
                </div>
            </div>
            @else
            {{-- Muestra 5 estrellas grises si no hay reseñas --}}
            <div class="stars-background">
                @for ($i = 1; $i <= 5; $i++) <span class="star">★</span>
                    @endfor
            </div>
            @endif
        </div>

        @if($text)
        @if ($averageRating > 0 )
        <span class="rating-value">
            {{ number_format($averageRating, 1) }} ({{ $totalReviews }} {{ __('store.reviews') }})
        </span>
        @else
        <span class="text-muted">{{ __('store.noreviews') }}</span>
        @endif
        @endif
    </div>
</div>