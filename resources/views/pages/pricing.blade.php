@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="Pricing" title="Plans &amp; <em>pricing.</em>" lead="High-quality design and development services at fair prices, built to increase your business value. Every package includes 100% ownership." :crumbs="['Pricing' => null]" image="/assets/images/services/pricing-packages.webp" />

<nav class="pricing-nav" aria-label="Package categories" data-pricing-nav>
    <div class="container">
        <ul>
            @foreach ($groups as $g)
                <li><a href="#{{ $g->anchor ?: $g->slug }}">{{ $g->name }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>

@if (session('pricing_notice'))
    <div class="container pt-4"><div class="alert-inline alert-inline--error" role="alert"><i class="bi bi-info-circle"></i><span>{{ session('pricing_notice') }}</span></div></div>
@endif

@foreach ($groups as $g)
    <section class="pricing-group {{ $loop->even ? 'section--paper2' : '' }}" id="{{ $g->anchor ?: $g->slug }}" aria-labelledby="group-{{ $g->slug }}">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="eyebrow">{{ $g->eyebrow ?: $g->name }}</p>
                    <h2 class="display-title display-title--wide text-balance" id="group-{{ $g->slug }}">{{ $g->title ?: $g->name }}</h2>
                </div>
                @if ($g->subtitle)<p class="lead-text">{{ $g->subtitle }}</p>@endif
            </div>
            <div class="price-grid {{ $g->activePackages->count() === 1 ? 'price-grid--single' : '' }}">
                @foreach ($g->activePackages as $package)
                    <x-price-card :package="$package" />
                @endforeach
            </div>
        </div>
    </section>
@endforeach

<x-faq-section :faqs="$faqs" />
<x-cta-band title="Not sure which package fits?" text="Tell us about your project and we’ll recommend the right package — or build a custom quote." :primary="route('contact')" primary-label="Get a custom quote" :secondary="route('brief.start')" secondary-label="Start a logo brief" />
@endsection
