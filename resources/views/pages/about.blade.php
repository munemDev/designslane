@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="About us" title="Custom logo design, branding &amp; website <em>solutions.</em>" lead="{{ site('brand_name') }} is essentially an institution where simple ideas are converted into brilliant and passionate products." :crumbs="['About' => null]" image="/assets/images/generated/studio-portfolio.webp" />

<section class="section" aria-labelledby="studio-title">
    <div class="container">
        <div class="split">
            <div data-reveal>
                <p class="eyebrow">About the studio</p>
                <h2 class="display-title text-balance" id="studio-title">We bring brands into the <em>digital world.</em></h2>
                <p class="lead-text">At {{ site('brand_name') }}, powered by RevoluSys Inc., we help startups and established businesses build strong visual identities – from logo and stationery to websites and digital campaigns – so they can show up consistently across every channel.</p>
                <p class="text-muted">Strategy, design, and development work together here. Every logo, landing page, and banner is crafted with your audience and market in mind.</p>
                <ul class="check-list my-4">
                    <li>Dedicated project managers &amp; creative team.</li>
                    <li>Packages for logos, branding, websites &amp; social media.</li>
                    <li>Fast turnarounds with structured revision cycles.</li>
                </ul>
                <a class="btn btn-ink btn-lg" href="{{ route('contact') }}">Discuss a project <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="split__media" data-reveal data-reveal-delay="120">
                <div class="media-frame"><img src="{{ asset('assets/images/portfolio/branding/branding-03.webp') }}" alt="Brand identity project by {{ site('brand_name') }}" loading="lazy" width="720" height="900"></div>
            </div>
        </div>
        <div class="mt-5 pt-lg-4"><x-stats :stats="$stats" /></div>
    </div>
</section>

<section class="section section--dark" aria-labelledby="services-title">
    <div class="container">
        <x-section-head eyebrow="What we offer" title="Services tailored for your <em>brand.</em>" id="services-title" />
        <ul class="service-index">
            @foreach ($services as $i => $svc)
                <li class="service-row" data-reveal>
                    <a href="{{ $svc->url() }}">
                        <span class="service-row__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="service-row__title">{{ $svc->title }}</span>
                        <p class="service-row__text">{{ $svc->summary }}</p>
                        <span class="service-row__arrow" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section" aria-labelledby="love-title">
    <div class="container">
        <x-section-head eyebrow="Client testimonials" title="What our clients <em>say.</em>" id="love-title"><x-platforms :platforms="$platforms" /></x-section-head>
        <div class="reviews-masonry">
            @foreach ($testimonials as $t)<div data-reveal><x-quote-card :t="$t" /></div>@endforeach
        </div>
        <p class="mt-3"><a class="link-arrow" href="{{ route('reviews') }}">Read all reviews <i class="bi bi-arrow-right"></i></a></p>
    </div>
</section>

<x-cta-band />
@endsection
