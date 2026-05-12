@props(['listing'])

<div class="listing-card {{ $listing->is_featured ? 'listing-card--featured' : '' }}">
    {{-- Featured Badge --}}
    @if($listing->is_featured)
        <div class="listing-card__badge">
            <span><i class="fa fa-star"></i> Featured</span>
        </div>
    @endif

    {{-- Image --}}
    <div class="listing-card__img-wrap">
        @if($listing->photo)
            <img src="{{ asset('storage/business_listings/'.$listing->photo) }}" 
                 class="listing-card__img" 
                 alt="{{ $listing->business_name }}" 
                 loading="lazy">
        @else
            <div class="listing-card__img listing-card__img--placeholder">
                <i class="fa fa-building fa-3x"></i>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="listing-card__body">
        {{-- Category --}}
        <a href="{{ isset($listing->category) ? url('service-category/'.$listing->category->slug) : '#' }}" class="listing-card__cat {{ $listing->is_featured ? 'listing-card__cat--gold' : '' }}" style="text-decoration: none;">
            {{ $listing->category->name ?? 'Uncategorized' }}
        </a>

        {{-- Name --}}
        <a href="{{ url('business/'.$listing->slug) }}" class="listing-card__title-link">
            <h3 class="listing-card__title">{{ $listing->business_name }}</h3>
        </a>

        {{-- Location --}}
        <div class="listing-card__meta">
            <i class="fa fa-map-marker {{ $listing->is_featured ? 'text-warning' : 'text-primary' }}"></i>
            <span>{{ $listing->location->name ?? $listing->address }}</span>
        </div>

        {{-- Phone --}}
        <div class="listing-card__meta">
            <i class="fa fa-phone {{ $listing->is_featured ? 'text-warning' : 'text-primary' }}"></i>
            <span>{{ $listing->phone }}</span>
        </div>

        {{-- Description (stripped of HTML, clamped to 2 lines) --}}
        @if($listing->description)
            <p class="listing-card__desc">
                {{ Str::limit(strip_tags($listing->description), 120) }}
            </p>
        @endif

        {{-- Actions --}}
        <div class="listing-card__actions">
            <a href="tel:{{ $listing->phone }}" class="listing-card__btn listing-card__btn--call {{ $listing->is_featured ? 'listing-card__btn--gold' : '' }}">
                <i class="fa fa-phone"></i> Call Now
            </a>
            @if($listing->whatsapp)
                <a href="https://wa.me/{{ $listing->whatsapp }}" target="_blank" class="listing-card__btn listing-card__btn--whatsapp">
                    <i class="fa fa-whatsapp"></i> WhatsApp
                </a>
            @endif
            <a href="{{ url('business/'.$listing->slug) }}" class="listing-card__btn listing-card__btn--detail">
                View Details &rarr;
            </a>
        </div>
    </div>
</div>
