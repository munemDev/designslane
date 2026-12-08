@props(['package'])
@php
    $features = $package->features;
    $long = $features->count() > 10;
    $listId = 'features-'.$package->slug;
    $tier = \Illuminate\Support\Str::slug($package->name);
    preg_match('/^(\D*)(.*)$/', $package->formattedPrice(), $pm);
@endphp
<article class="price-card {{ $package->is_featured ? 'is-featured' : '' }}" data-tier="{{ $tier }}" aria-labelledby="pkg-{{ $package->slug }}">
    @if ($package->is_featured)
        <span class="price-card__badge"><i class="bi bi-star-fill" aria-hidden="true"></i> Most popular</span>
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
        <button type="button" class="price-card__more" data-features-toggle aria-controls="{{ $listId }}" aria-expanded="false" data-label="Show all {{ $features->count() }} features">Show all {{ $features->count() }} features</button>
    @endif
    <a class="btn price-card__cta" href="{{ $package->orderUrl() }}" rel="nofollow" aria-label="Buy {{ $package->category?->name }} {{ $package->name }} for {{ $package->formattedPrice() }}">Buy Now <i class="bi bi-arrow-right"></i></a>
</article>
