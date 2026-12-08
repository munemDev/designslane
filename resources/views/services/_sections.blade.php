{{-- Shared service-page sections. Expects $service, $portfolio, $pricing, $faqs, $testimonials, $others --}}
@php($hasPricing = $pricing->isNotEmpty())

{{-- Overview + benefits --}}
<section class="section" aria-labelledby="overview-title">
    <div class="container">
        <div class="split {{ $flip ?? false ? 'split--reverse' : '' }}">
            <div class="split__media" data-reveal>
                <div class="media-frame"><img src="{{ asset(ltrim($service->side_image, '/')) }}" alt="{{ $service->title }} by {{ site('brand_name') }}" loading="lazy" width="720" height="900"></div>
            </div>
            <div data-reveal data-reveal-delay="120">
                <p class="eyebrow">About our {{ strtolower($service->title) }} services</p>
                <h2 class="display-title text-balance" id="overview-title">{{ $service->about_title }}</h2>
                <p class="lead-text">{{ $service->about_body }}</p>
                @if ($service->benefits)
                    <ul class="benefit-rows">
                        @foreach ($service->benefits as $i => $b)
                            <li><span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><span><strong>{{ $b['title'] }}</strong><span>{{ $b['text'] }}</span></span></li>
                        @endforeach
                    </ul>
                @endif
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-ink btn-lg" href="{{ $hasPricing ? '#pricing' : '#contact' }}">{{ $hasPricing ? 'View packages' : 'Request a quote' }} <i class="bi bi-arrow-right"></i></a>
                    <a class="btn btn-ghost btn-lg" href="{{ route('brief.start') }}">Start a brief</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Portfolio --}}
@if ($portfolio->isNotEmpty())
<section class="section section--dark" aria-labelledby="work-title" data-portfolio>
    <div class="container-wide">
        <x-section-head eyebrow="Selected work" :title="e($service->title).' <em>portfolio.</em>'" id="work-title">
            <a class="link-arrow" href="{{ route('portfolio', ['category' => $service->portfolio_category]) }}">View all {{ strtolower($service->title) }} work <i class="bi bi-arrow-right"></i></a>
        </x-section-head>
        <div class="work-grid" data-portfolio-grid>
            @foreach ($portfolio->take(8) as $i => $item)
                <x-work-card :item="$item" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Deliverables + process --}}
<section class="section" aria-labelledby="process-title">
    <div class="container">
        <x-section-head eyebrow="How it works" title="A clear, collaborative <em>process.</em>" lead="{{ site('brand_name') }} follows a structured workflow so every stage of your project is transparent. You always know what we are designing, why, and when you will see each round." id="process-title" />
        <x-process :steps="$service->process ?? []" />
        @if ($service->deliverables)
            <div class="row g-4 align-items-center mt-5 pt-lg-3">
                <div class="col-lg-4"><h3 class="h3 mb-0">What you <em>receive</em></h3></div>
                <div class="col-lg-8">
                    <ul class="check-list row row-cols-1 row-cols-md-2 g-0 mb-0">
                        @foreach ($service->deliverables as $d)<li class="col pe-3">{{ $d }}</li>@endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Pricing --}}
@if ($hasPricing)
<section class="section section--paper2" id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <x-section-head eyebrow="Packages" :title="$pricing->first()->title ? strip_tags($pricing->first()->title, '<em>') : e($service->title.' packages')" :lead="$pricing->first()->subtitle" :center="true" id="pricing-title" />
        @if ($pricing->count() > 1)
            <x-pricing-tabs :categories="$pricing" :id="'svc-'.$service->slug" />
        @else
            <div class="price-grid">@foreach ($pricing->first()->activePackages as $package)<x-price-card :package="$package" />@endforeach</div>
        @endif
        <p class="text-center mt-4 mb-0"><a class="link-arrow" href="{{ route('pricing') }}">See all packages &amp; bundles <i class="bi bi-arrow-right"></i></a></p>
    </div>
</section>
@endif

{{-- Testimonials --}}
@if ($testimonials->isNotEmpty())
<section class="section" aria-labelledby="t-title">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h2 class="display-title mb-0" id="t-title">Clients <em>talk.</em></h2>
            <div class="swiper-controls">
                <button class="swiper-btn" type="button" data-swiper-prev="svc-reviews" aria-label="Previous reviews"><i class="bi bi-arrow-left"></i></button>
                <button class="swiper-btn" type="button" data-swiper-next="svc-reviews" aria-label="Next reviews"><i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
        <div class="swiper" data-swiper="svc-reviews" data-per-view="3">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $t)<div class="swiper-slide h-auto"><x-quote-card :t="$t" /></div>@endforeach
            </div>
        </div>
    </div>
</section>
@endif

<x-faq-section :faqs="$faqs" class="pt-0" />

<x-contact-section :project-type="$service->project_type" class="pt-0" :title="'Share your '.e(strtolower($service->title)).' brief. <em>We’ll take it from here.</em>'" />

{{-- Other services --}}
<section class="section section--tight pt-0" aria-label="Other services">
    <div class="container">
        <p class="eyebrow">Explore more services</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($others as $o)<a class="btn btn-ghost" href="{{ $o->url() }}">{{ $o->title }} <i class="bi bi-arrow-up-right"></i></a>@endforeach
            <a class="btn btn-ghost" href="{{ route('ai-agent') }}">AI Agent <i class="bi bi-arrow-up-right"></i></a>
        </div>
    </div>
</section>
