@props(['eyebrow' => null, 'title', 'lead' => null, 'image' => null, 'visual' => null, 'crumbs' => []])
<section {{ $attributes->class(['page-hero', 'page-hero--split' => $visual]) }}>
    @if ($image)
        <div class="page-hero__media" aria-hidden="true"><img src="{{ asset(ltrim($image, '/')) }}" alt="" {!! img_dims($image) !!} fetchpriority="high"></div>
    @endif
    <div class="container">
        <div class="page-hero__grid">
            <div data-hero>
                @if ($crumbs)
                    <nav aria-label="Breadcrumb">
                        <ol class="crumbs" data-hero-item>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            @foreach ($crumbs as $label => $url)
                                <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
                            @endforeach
                        </ol>
                    </nav>
                @endif
                @if ($eyebrow)<p class="eyebrow on-dark" data-hero-item>{{ $eyebrow }}</p>@endif
                <h1 class="page-hero__title text-balance" data-hero-item>{!! $title !!}</h1>
                @if ($lead)<p class="page-hero__lead text-pretty" data-hero-item>{{ $lead }}</p>@endif
                @if ($slot->isNotEmpty())<div data-hero-item>{{ $slot }}</div>@endif
            </div>
            @if ($visual)
                <div class="page-hero__visual d-none d-lg-block" data-hero-item>
                    <img src="{{ asset(ltrim($visual, '/')) }}" alt="" width="640" height="480" fetchpriority="high">
                </div>
            @endif
        </div>
    </div>
</section>
