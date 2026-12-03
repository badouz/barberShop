@props(['shop'])

<article @class(['compact-card shop-item', 'is-disabled' => !($shop['is_active'] ?? true)])
         data-shop-id="{{ $shop['id'] }}" 
         data-name="{{ strtolower($shop['name']) }}" 
         data-location="{{ strtolower($shop['location']) }}" 
         data-category="{{ implode(' ', $shop['categories']) }}"
         aria-labelledby="compact-title-{{ $shop['id'] }}"
         aria-disabled="{{ ($shop['is_active'] ?? true) ? 'false' : 'true' }}">
    @if($shop['is_active'] ?? true)
    <a href="{{ route('reservation.services', ['shop_id' => $shop['id']]) }}" class="compact-image-wrapper" style="display:block;">
        <img src="{{ $shop['image'] }}" 
             alt="{{ $shop['name'] }}" 
             class="compact-image" 
             loading="lazy" />
    </a>
    @else
    <div class="compact-image-wrapper">
        <img src="{{ $shop['image'] }}" alt="{{ $shop['name'] }}" class="compact-image" loading="lazy" />
    </div>
    @endif

    <div class="compact-content">
        <div class="compact-top">
            <h3 id="compact-title-{{ $shop['id'] }}" class="compact-title">
                @if($shop['is_active'] ?? true)
                    <a href="{{ route('reservation.services', ['shop_id' => $shop['id']]) }}" style="color:inherit; text-decoration:none;">{{ $shop['name'] }}</a>
                @else
                    {{ $shop['name'] }}
                @endif
            </h3>
            <div class="shop-rating" aria-label="Rating: {{ $shop['rating'] }} out of 5 stars">
                <span class="star-icon" aria-hidden="true" style="color:#f59e0b;">★</span>
                <span class="rating-value">{{ number_format($shop['rating'], 1) }}</span>
            </div>
        </div>

        <p class="compact-location">
            <svg class="icon-inline" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span>{{ $shop['location'] }}</span>
        </p>
        <p class="shop-barber-count" style="font-size:.82rem;color:#64748b;margin:4px 0 0">{{ $shop['barbers_cnt'] }} {{ __('barbers') }}</p>

        <div class="compact-bottom">
            <div class="compact-price">
                @if($shop['price_from'] !== null)
                    <span class="price-label">DÈS</span>
                    <strong>{{ $shop['price_from'] }} DH</strong>
                @else
                    <span class="price-label">SERVICES</span>
                    <strong style="font-size:0.8rem; color:var(--text-slate);">0 service</strong>
                @endif
            </div>

            @if($shop['is_active'] ?? true)
            <a href="{{ route('reservation.services', ['shop_id' => $shop['id']]) }}" 
               class="btn-book-secondary" 
               aria-label="{{ __('Book now at :shop', ['shop' => $shop['name']]) }}">
                {{ __('Book now') }}
            </a>
            @else
            <span class="disabled-shop-action" aria-disabled="true">{{ __('Unavailable') }}</span>
            @endif
        </div>
    </div>
</article>
