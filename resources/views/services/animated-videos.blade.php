@extends('layouts.app')
@section('header-mode', 'overlay')
@php($poster = asset('assets/images/hero/animation-poster.webp'))
@section('content')
<section class="hero" aria-labelledby="anim-title" style="min-height:max(600px, 88svh)">
    <div class="hero__media" aria-hidden="true">
        <video id="animVideo" data-bg-video muted loop playsinline preload="none" poster="{{ $poster }}">
            <source data-src="{{ asset('assets/videos/animation-hero.mp4') }}" type="video/mp4">
        </video>
    </div>
    <div class="hero__shade" aria-hidden="true"></div>
    <div class="container" data-hero>
        <nav aria-label="Breadcrumb"><ol class="crumbs" data-hero-item><li><a href="{{ route('home') }}">Home</a></li><li>Services</li><li><span aria-current="page">{{ $service->title }}</span></li></ol></nav>
        <p class="eyebrow hero__eyebrow" data-hero-item>{{ $service->eyebrow }}</p>
        <h1 class="hero__title text-balance" id="anim-title" data-hero-item style="max-width:10.64em">Animated videos that bring your story to <em>life.</em></h1>
        <p class="hero__lead" data-hero-item style="max-width:37.85em">{{ $service->intro }}</p>
        <div class="d-flex flex-wrap gap-2 mt-4" data-hero-item>
            <a class="btn btn-brand btn-lg" href="#pricing">View packages <i class="bi bi-arrow-right"></i></a>
            <a class="btn btn-ghost btn-lg on-dark" href="#types">Explore work</a>
        </div>
    </div>
    <button class="hero__video-toggle" type="button" data-video-toggle="animVideo" aria-label="Pause background video"><i class="bi bi-pause-fill"></i></button>
</section>

{{-- Service tabs (2D / 3D / Whiteboard / Explainer) --}}
<section class="section" id="types" aria-labelledby="types-title">
    <div class="container">
        <x-section-head eyebrow="Our services" title="Every style of <em>animation.</em>" id="types-title" />
        <div class="price-tabs nav mb-4" role="tablist" aria-label="Animation types">
            @foreach ($service->benefits as $i => $b)
                <button class="nav-link {{ $i === 0 ? 'active' : '' }}" id="type-tab-{{ $i }}" data-bs-toggle="tab" data-bs-target="#type-{{ $i }}" type="button" role="tab" aria-controls="type-{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $b['title'] }}</button>
            @endforeach
        </div>
        <div class="tab-content">
            @foreach ($service->benefits as $i => $b)
                <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="type-{{ $i }}" role="tabpanel" aria-labelledby="type-tab-{{ $i }}" tabindex="0">
                    <div class="split">
                        <div>
                            <h3 class="display-title">{{ $b['title'] }}</h3>
                            <p class="lead-text">{{ $b['text'] }}</p>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <a class="btn btn-ink" href="#pricing">View packages</a>
                                <a class="btn btn-ghost" href="#contact">Discuss your video</a>
                            </div>
                        </div>
                        @if (! empty($b['image']))
                            <div class="media-frame" style="aspect-ratio:16/10"><img src="{{ asset(ltrim($b['image'], '/')) }}" alt="{{ $b['title'] }} example" {!! img_dims($b['image']) !!} loading="lazy" decoding="async"></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Production process --}}
<section class="section section--dark" aria-labelledby="prod-title">
    <div class="container">
        <x-section-head eyebrow="Production" title="From script to <em>screen.</em>" id="prod-title" />
        <x-process :steps="$service->process" />
    </div>
</section>

{{-- Pricing: video + animated logo --}}
<section class="section section--paper2" id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <x-section-head eyebrow="Plans & pricing" title="Choose the animated video package that fits your <em>brand.</em>" :center="true" id="pricing-title" />
        <x-pricing-tabs :categories="$pricing" id="anim-pricing" />
    </div>
</section>

{{-- Animated logo showcase --}}
@if ($portfolio->isNotEmpty())
<section class="section" aria-labelledby="work-title" data-portfolio>
    <div class="container-wide">
        <x-section-head eyebrow="Featured work" title="Animated <em>logos.</em>" id="work-title">
            <a class="link-arrow" href="{{ route('portfolio', ['category' => 'animation']) }}">View all animated work <i class="bi bi-arrow-right"></i></a>
        </x-section-head>
        <div class="work-grid" data-portfolio-grid>
            @foreach ($portfolio->take(8) as $item)<x-work-card :item="$item" />@endforeach
        </div>
    </div>
</section>
@endif

<x-faq-section :faqs="$faqs" class="pt-0" />
<x-cta-band title="Ready to create your animated <em>video?</em>" text="Bring your ideas to the screen with {{ site('brand_name') }}’s expert animation team. We deliver visual content that engages, explains, and elevates your brand." :primary="'#contact'" primary-label="Get started today" />
<x-contact-section project-type="Animated video" class="pt-0" title="Tell us about your <em>video.</em>" />
@endsection
