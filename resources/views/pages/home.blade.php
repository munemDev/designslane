@extends('layouts.app')
@section('header-mode', 'overlay')

@php($poster = file_exists(public_path('assets/images/hero/hero-poster.webp')) ? asset('assets/images/hero/hero-poster.webp') : null)
@if ($poster)
    @push('preload')<link rel="preload" as="image" href="{{ $poster }}" fetchpriority="high">@endpush
@endif

@section('content')
{{-- 02 — Cinematic hero --}}
<section class="hero hero--center" aria-labelledby="hero-title">
    <div class="hero__media" aria-hidden="true" data-hero-media>
        <video id="heroVideo" data-bg-video muted loop playsinline preload="none" @if ($poster) poster="{{ $poster }}" @endif>
            <source data-src="{{ asset('assets/videos/hero.mp4') }}" type="video/mp4">
        </video>
    </div>
    <div class="hero__shade" aria-hidden="true"></div>

    <div class="container-wide hero__inner" data-hero>
        <div class="hero__content">
            <p class="hero__kicker" data-hero-fade><span class="hero__kicker-dot" aria-hidden="true"></span>Is it logo design you’re looking for?</p>
            <h1 class="hero__title" id="hero-title">
                <span class="hero__line"><span data-hero-line>Online logo maker&nbsp;&amp;</span></span>
                <span class="hero__line"><span data-hero-line>custom design <span class="hero__accent">services<span class="hero__dot">.</span></span></span></span>
            </h1>
            <p class="hero__lead" data-hero-fade>Get a custom logo brief started in about 3 minutes — then our designers take it from there.</p>

            <form class="hero-form" method="GET" action="{{ route('brief.start') }}" data-hero-fade data-hero-form>
                <label for="business_name" class="visually-hidden">Your business name</label>
                <input type="hidden" name="business_stage" value="" data-stage-input disabled>
                <div class="hero-form__field">
                    <i class="bi bi-pencil hero-form__icon" aria-hidden="true"></i>
                    <input id="business_name" name="business_name" type="text" placeholder="Enter your business name" maxlength="120" autocomplete="organization" required data-autofocus>
                    <button class="btn btn-brand hero-form__btn" type="submit">Get Started <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </div>
                <ul class="hero-form__notes">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Free brief</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>No payment needed to start</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Takes about 3 minutes</li>
                </ul>
            </form>

            <div class="hero__links" data-hero-fade>
                <a class="hero__link" href="{{ route('portfolio') }}">See our work <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                <span class="hero__links-sep" aria-hidden="true"></span>
                <a class="hero__link" href="{{ route('pricing') }}">View packages <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>

        @if ($platforms->isNotEmpty())
            <div class="hero__trust" aria-label="Client ratings">
                @foreach ($platforms->take(4) as $p)
                    <a class="hero__badge" href="{{ $p->url }}" target="_blank" rel="noopener" data-hero-trust>
                        <span class="hero__stars" aria-hidden="true">★★★★★</span>
                        <strong>{{ $p->name }}</strong>
                        <span class="hero__badge-rating">{{ trim(str_ireplace('Rated', '', (string) $p->rating_label)) }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    <button class="hero__video-toggle" type="button" data-video-toggle="heroVideo" aria-label="Pause background video"><i class="bi bi-pause-fill"></i></button>
</section>

{{-- 03 — Agency introduction --}}
<section class="section" aria-labelledby="about-title">
    <div class="container">
        <div class="split">
            <div class="split__media" data-reveal>
                <div class="team-cutout"><img src="{{ asset('assets/images/generated/about-team.webp') }}?v=2" alt="The {{ site('brand_name') }} creative team smiling together behind a laptop" loading="lazy" decoding="async" width="1200" height="1055"></div>
                @if ($years = $stats->firstWhere('label', 'Years experience'))
                    <div class="split__badge"><strong>{{ $years->value }}{{ $years->suffix }}</strong>years shaping brands for startups &amp; established businesses</div>
                @endif
            </div>
            <div data-reveal data-reveal-delay="120">
                <p class="eyebrow"><span class="section-index">01</span>About the brand</p>
                <h2 class="display-title text-balance" id="about-title">We bring brands into the <em>digital world.</em></h2>
                <p class="lead-text">{{ site('brand_name') }} builds strong visual identities—combining logo design, brand systems and digital experiences—so you can show up online with clarity and consistency.</p>
                <p class="text-muted">We help startups and established businesses build unique brand identities that attract loyal customers and elevate digital presence. Every touchpoint is crafted with strategy, purpose and modern design.</p>
                <ul class="benefit-rows">
                    <li><span class="num">i.</span><span><strong>Dedicated project managers &amp; creative team</strong></span></li>
                    <li><span class="num">ii.</span><span><strong>Packages for logos, branding, websites &amp; social media</strong></span></li>
                    <li><span class="num">iii.</span><span><strong>Fast turnarounds with structured revision cycles</strong></span></li>
                </ul>
                <a class="btn btn-ink btn-lg" href="#contact">Discuss a project <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- 04 — Services --}}
{{-- Styled scene per service + a short promise line (homepage presentation only). --}}
@php($svcMedia = [
    'logo-design' => ['img' => 'svc-scene-logo', 'line' => 'A mark people remember at a glance'],
    'branding' => ['img' => 'svc-scene-branding', 'line' => 'One identity across every touchpoint'],
    'web-design' => ['img' => 'svc-scene-web', 'line' => 'Websites built to look sharp and load fast'],
    'animated-videos' => ['img' => 'svc-scene-motion', 'line' => 'Logos and stories brought to life'],
    'social-digital' => ['img' => 'svc-scene-social', 'line' => 'Scroll-stopping social creative'],
])
<section class="section section--paper2" aria-labelledby="services-title">
    <div class="container">
        <x-section-head eyebrow="What we offer" index="02" title="Services tailored for your <em>brand.</em>" lead="From concept sketches to launch-ready digital assets — logo design, brand identity, websites, animation and social creative under one roof." id="services-title" />
        <ul class="svc-grid">
            @foreach ($services as $i => $svc)
                @php($m = $svcMedia[$svc->slug] ?? null)
                <li class="svc-tile {{ $i > 2 ? 'svc-tile--wide' : '' }}" data-reveal data-reveal-delay="{{ ($i % 3) * 80 }}">
                    <a href="{{ $svc->url() }}">
                        @if ($m)
                            <span class="svc-tile__media" aria-hidden="true">
                                <img src="{{ asset('assets/images/generated/'.$m['img'].'.webp') }}" alt="" width="1200" height="711" loading="lazy" decoding="async">
                            </span>
                        @endif
                        <span class="svc-tile__body">
                            <span class="svc-tile__eyebrow">{{ $svc->title }}</span>
                            <span class="svc-tile__title">{{ $m['line'] ?? $svc->title }}</span>
                            <span class="svc-tile__text">{{ $svc->summary }}</span>
                            <span class="svc-tile__more">Explore <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 05 — Featured portfolio --}}
<section class="section" aria-labelledby="work-title" data-portfolio>
    <div class="container-wide">
        <div class="showcase-head">
            <x-section-head eyebrow="Our work" index="03" title="Featured <em>portfolio.</em>" lead="A curated selection of logos, brand identities and websites created by {{ site('brand_name') }}." id="work-title" />
            <div class="filter-bar showcase-filters" role="group" aria-label="Filter projects" data-reveal>
                <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">All</button>
                @foreach ($showcase['filters'] as $slug => $label)
                    <button type="button" class="filter-btn" data-filter="{{ $slug }}" aria-pressed="false">{{ $label }}</button>
                @endforeach
            </div>
        </div>
        <p class="visually-hidden" aria-live="polite" data-portfolio-status></p>
        <div class="showcase" data-portfolio-grid>
            @foreach ($showcase['items'] as $item)
                @php($label = $showcase['filters'][$item['category']] ?? '')
                <figure class="work-card showcase__item {{ empty($item['featured']) ? 'is-hidden' : '' }} {{ $item['height'] > $item['width'] ? 'is-portrait' : '' }}"
                        data-category="{{ $item['category'] }}" @if (! empty($item['featured'])) data-in-all @endif>
                    <button type="button" data-lightbox data-full="{{ asset(ltrim($item['full'] ?? $item['image'], '/')) }}" data-title="{{ $item['title'] }}" @if (! empty($item['tall'])) data-tall="1" @endif aria-label="View {{ $item['title'] }}">
                        <img src="{{ asset(ltrim($item['thumb'], '/')) }}"
                             srcset="{{ asset(ltrim($item['thumb'], '/')) }} 760w, {{ asset(ltrim($item['image'], '/')) }} {{ $item['width'] }}w"
                             sizes="(min-width: 1200px) 30vw, (min-width: 768px) 45vw, 92vw"
                             alt="{{ $item['title'] }} by {{ site('brand_name') }}" width="{{ $item['width'] }}" height="{{ $item['height'] }}" loading="lazy" decoding="async">
                        <span class="showcase__overlay" aria-hidden="true">
                            <span class="showcase__tag">{{ $label }}</span>
                            <span class="showcase__view"><i class="bi {{ ! empty($item['tall']) ? 'bi-arrows-vertical' : 'bi-arrows-angle-expand' }}"></i>{{ ! empty($item['tall']) ? 'View full page' : 'View' }}</span>
                        </span>
                    </button>
                </figure>
            @endforeach
        </div>
        <div class="portfolio-more">
            <a class="btn btn-ghost btn-lg" href="{{ route('portfolio') }}">View all work <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- 06 — Statistics --}}
<section class="section--tight pb-0" aria-label="Agency in numbers">
    <div class="container"><x-stats :stats="$stats" /></div>
</section>

{{-- 07 — Process --}}
@php($journey = [
    ['alt' => 'A business owner filling in the design brief on her laptop', 'meta' => 'About 3 minutes', 'title' => 'Share your requirements', 'text' => 'Start the logo brief or send us your project details — business name, industry and what makes you different.'],
    ['alt' => 'Two designers choosing brand colours from a swatch fan', 'meta' => 'Style · colour · references', 'title' => 'Select your design direction', 'text' => 'Pick logo type, style, colours and references so our designers start in exactly the right place.'],
    ['alt' => 'A designer sketching logo concepts on a pen display', 'meta' => '3–5 business days', 'title' => 'Receive initial concepts', 'text' => 'Real designers craft multiple custom concepts for you to compare side by side.'],
    ['alt' => 'A designer and client reviewing printed logo concepts', 'meta' => 'Revisions in your package', 'title' => 'Review and refine', 'text' => 'Tell us what you love and what to change — we refine your favourite until it feels right.'],
    ['alt' => 'The team celebrating a finished brand delivery', 'meta' => 'AI · EPS · SVG · PNG · PDF', 'title' => 'Receive final deliverables', 'text' => 'Every source and web file, ready for print and screen, with 100% ownership.'],
])
<section class="section" aria-labelledby="process-title">
    <div class="container">
        <x-section-head eyebrow="How it works" index="04" title="From brief to brand in <em>five steps.</em>" lead="A structured, transparent workflow — you always know what we’re designing, why, and when you’ll see each round." :center="true" id="process-title" />

        <ol class="zig">
            @foreach ($journey as $i => $step)
                <li class="zig__row {{ $i % 2 ? 'zig__row--flip' : '' }}">
                    <figure class="zig__media" data-reveal>
                        <img src="{{ asset('assets/images/process/step-'.($i + 1).'.webp') }}" alt="{{ $step['alt'] }}" width="1100" height="880" loading="lazy" decoding="async">
                    </figure>
                    <div class="zig__copy" data-reveal data-reveal-delay="120">
                        <span class="zig__num" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="zig__step">Step {{ $i + 1 }} of {{ count($journey) }}</p>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                        <span class="zig__meta"><i class="bi bi-clock" aria-hidden="true"></i>{{ $step['meta'] }}</span>
                    </div>
                    @unless ($loop->last)
                        <svg class="zig__path" viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true">
                            <path d="{{ $i % 2 ? 'M750 0 C750 110 250 90 250 200' : 'M250 0 C250 110 750 90 750 200' }}" />
                        </svg>
                    @endunless
                </li>
            @endforeach
        </ol>

        <div class="zig-cta" data-reveal>
            <span class="zig-cta__icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
            <div class="zig-cta__copy">
                <strong>Ready when you <em>are.</em></strong>
                <span>Most clients finish the brief in about three minutes.</span>
            </div>
            <div class="zig-cta__actions">
                <a class="btn btn-lg zig-cta__primary" href="{{ route('brief.start') }}">Start your brief <i class="bi bi-arrow-right"></i></a>
                <a class="btn btn-lg zig-cta__ghost" href="#pricing">View packages</a>
            </div>
        </div>
    </div>
</section>

{{-- 08 — Pricing --}}
<section class="section section--paper2" id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <x-section-head eyebrow="Pricing" index="05" title="Plans &amp; <em>pricing.</em>" lead="High-quality design and development services at fair prices, built to increase your business value." :center="true" id="pricing-title" />
        <x-pricing-tabs :categories="$pricing" id="home-pricing" />
        <p class="text-center mt-4 mb-0"><a class="link-arrow" href="{{ route('pricing') }}">Compare all packages, bundles &amp; animated logos <i class="bi bi-arrow-right"></i></a></p>
    </div>
</section>

{{-- 09 — Testimonials --}}
<section class="section section--paper2 reviews-home" aria-labelledby="reviews-title">
    <div class="container">
        <x-section-head eyebrow="Testimonials" index="06" title="Client <em>feedback.</em>" lead="What founders and teams we have designed for say about working with us." id="reviews-title" />

        @if ($platforms->isNotEmpty())
            <ul class="rating-strip" aria-label="Ratings on review platforms" data-reveal>
                @foreach ($platforms as $p)
                    <li>
                        <a href="{{ $p->url }}" target="_blank" rel="noopener">
                            <span class="rating-strip__icon" aria-hidden="true">{{ mb_substr($p->name, 0, 1) }}</span>
                            <span class="rating-strip__text">
                                <strong>{{ $p->name }}</strong>
                                <span><span class="rating-strip__stars" aria-hidden="true">★★★★★</span> {{ \Illuminate\Support\Str::match('/\d(?:\.\d)?/', (string) $p->rating_label) ?: $p->rating_label }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if (config('features.video_reviews', false) && $videoTestimonials->isNotEmpty())
            <div class="row g-3 g-lg-4 reviews-home__videos">
                @foreach ($videoTestimonials as $t)
                    <div class="col-6 col-lg-3" data-reveal data-reveal-delay="{{ $loop->index * 80 }}"><x-video-card :t="$t" /></div>
                @endforeach
            </div>
        @endif

        @if ($testimonials->isNotEmpty())
            <div class="reviews-home__bar">
                <h3 class="reviews-home__subtitle">What clients write about us</h3>
                <div class="swiper-controls">
                    <button class="swiper-btn" type="button" data-swiper-prev="home-reviews" aria-label="Previous reviews"><i class="bi bi-arrow-left"></i></button>
                    <button class="swiper-btn" type="button" data-swiper-next="home-reviews" aria-label="Next reviews"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
            <div class="swiper" data-swiper="home-reviews" data-per-view="3">
                <div class="swiper-wrapper">
                    @foreach ($testimonials as $t)
                        <div class="swiper-slide h-auto"><x-quote-card :t="$t" /></div>
                    @endforeach
                </div>
            </div>
            <p class="mt-4 mb-0 text-center"><a class="link-arrow" href="{{ route('reviews') }}">Read all reviews <i class="bi bi-arrow-right"></i></a></p>
        @endif
    </div>
</section>

{{-- 10 — FAQ --}}
<x-faq-section :faqs="$faqs" />

{{-- 11 — Contact --}}
<x-contact-section class="pt-0" />

{{-- Asked after the hero form is sent: new or existing business. Without JS the form goes straight to the brief. --}}
<div class="modal fade stage-modal" id="stageModal" tabindex="-1" aria-labelledby="stageModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="stage-modal__close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
            <p class="eyebrow mb-2">One quick question</p>
            <h2 class="stage-modal__title" id="stageModalTitle">Is <span data-stage-name>your business</span> a <em>new</em> or an <em>existing</em> business?</h2>
            <p class="stage-modal__lead">It helps our designers know whether to create a first logo or refresh the one you have.</p>
            <div class="stage-modal__options">
                @foreach ([
                    'new' => ['bi-rocket-takeoff', 'New business', 'Just starting out and need a first logo.'],
                    'existing' => ['bi-shop', 'Existing business', 'Already trading and want a new or refreshed logo.'],
                ] as $value => [$icon, $label, $hint])
                    <button type="button" class="stage-option" data-stage="{{ $value }}">
                        <span class="stage-option__icon" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                        <span class="stage-option__text"><strong>{{ $label }}</strong><small>{{ $hint }}</small></span>
                        <i class="bi bi-arrow-right stage-option__go" aria-hidden="true"></i>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
