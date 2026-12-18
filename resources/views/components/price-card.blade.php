@props(['package'])
@once
    @push('modals')
        @include('partials.order-modal')
    @endpush
@endonce
@php
    $features = $package->features;
    $long = $features->count() > 8;
    $listId = 'features-'.$package->slug;
    $tier = ['bronze', 'silver', 'gold', 'platinum'][max(0, (int) $package->sort - 1) % 4];
    $solo = $package->category && $package->category->activePackages->count() === 1;
    $dark = (int) ($package->category->sort ?? 0) % 2 === 0;
    preg_match('/^(\D*)(.*)$/', $package->formattedPrice(), $pm);
@endphp
@if ($solo)
<article class="price-card price-card--wide {{ $dark ? 'price-card--dark' : 'is-featured' }}" aria-labelledby="pkg-{{ $package->slug }}">
    <span class="price-card__badge"><i class="bi bi-star-fill" aria-hidden="true"></i> Best seller</span>
    <div class="price-card__aside">
        <h3 class="price-card__name" id="pkg-{{ $package->slug }}"><span class="price-card__dot" aria-hidden="true"></span>{{ $package->name }}</h3>
        <p class="price-card__price"><sup>{{ trim($pm[1] ?? '') }}</sup>{{ $pm[2] ?? $package->formattedPrice() }}<small>{{ $package->currency }}</small></p>
        @if ($package->tagline)<p class="price-card__tagline">{{ $package->tagline }}</p>@endif
        <a class="btn price-card__cta" href="{{ $package->orderUrl() }}" rel="nofollow" data-order="{{ $package->slug }}" data-order-name="{{ $package->label() }}" data-order-price="{{ $package->formattedPrice() }}" aria-label="Buy {{ $package->category?->name }} {{ $package->name }} for {{ $package->formattedPrice() }}">Start now <i class="bi bi-arrow-right"></i></a>
        <ul class="price-card__assure">
            <li><i class="bi bi-shield-check" aria-hidden="true"></i> 100% ownership</li>
            <li><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Unlimited revisions</li>
        </ul>
    </div>
    <div class="price-card__body">
        <p class="price-card__inc">What you get · {{ $features->count() }} items</p>
        <ul class="price-card__features price-card__features--cols">
            @foreach ($features as $f)
                <li class="{{ $f->is_heading ? 'is-heading' : '' }}">{{ $f->label }}</li>
            @endforeach
        </ul>
    </div>
</article>
@else
<article class="price-card {{ $package->is_featured ? 'is-featured' : '' }}" data-tier="{{ $tier }}" aria-labelledby="pkg-{{ $package->slug }}">
    @if ($package->is_featured)
        <span class="price-card__badge"><i class="bi bi-star-fill" aria-hidden="true"></i> {{ $solo ? 'Best seller' : 'Recommended' }}</span>
    @endif
    <div class="price-card__head">
        <h3 class="price-card__name" id="pkg-{{ $package->slug }}"><span class="price-card__dot" aria-hidden="true"></span>{{ $package->name }}</h3>
        <p class="price-card__price"><sup>{{ trim($pm[1] ?? '') }}</sup>{{ $pm[2] ?? $package->formattedPrice() }}<small>{{ $package->currency }}</small></p>
        @if ($package->tagline)<p class="price-card__tagline">{{ $package->tagline }}</p>@endif
    </div>
    <ul class="price-card__features {{ $long ? 'price-card__features--collapsible' : '' }}" id="{{ $listId }}">
        @foreach ($features as $f)
            @if ($f->url)
                <li class="is-link"><a href="{{ $f->url }}" target="_blank" rel="noopener">{{ $f->label }}</a></li>
            @else
                <li class="{{ $f->is_heading ? 'is-heading' : '' }}">{{ $f->label }}</li>
            @endif
        @endforeach
    </ul>
    @if ($long)
        <button type="button" class="price-card__more" data-features-toggle aria-controls="{{ $listId }}" aria-expanded="false" data-label="+ {{ $features->count() - 8 }} more {{ \Illuminate\Support\Str::plural('feature', $features->count() - 8) }}">+ {{ $features->count() - 8 }} more {{ \Illuminate\Support\Str::plural('feature', $features->count() - 8) }}</button>
    @endif
    <a class="btn price-card__cta" href="{{ $package->orderUrl() }}" rel="nofollow" data-order="{{ $package->slug }}" data-order-name="{{ $package->label() }}" data-order-price="{{ $package->formattedPrice() }}" aria-label="Buy {{ $package->category?->name }} {{ $package->name }} for {{ $package->formattedPrice() }}">Start now <i class="bi bi-arrow-right"></i></a>
</article>
@endif
