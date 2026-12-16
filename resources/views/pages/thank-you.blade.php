@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="Brief received" :title="$brief ? 'Thank you, '.e($brief->name ?: $brief->business_name).'. <em>How would you like to proceed?</em>' : 'Thank you. <em>How would you like to proceed?</em>'" :lead="$brief ? 'Your brief for '.$brief->business_name.' is with our design team. We’ll be in touch'.($brief->preferred_contact ? ' by '.$brief->preferred_contact : '').' shortly. A confirmation has been sent to '.$brief->email.'.' : 'Our team will be in touch shortly.'" />

<section class="section">
    <div class="container">
        @if ($brief?->package)
            <div class="cta-band mb-5" data-reveal>
                <p class="eyebrow on-dark" style="color:rgba(255,255,255,.8)">Your selected package</p>
                <h2>{{ $brief->package->category?->name }} — {{ $brief->package->name }} <em>{{ $brief->package->formattedPrice() }}</em></h2>
                <p>Complete your order on our secure checkout. Your brief is already attached to your details.</p>
                <div class="d-flex flex-wrap gap-2 mt-3 position-relative" style="z-index:1">
                    <a class="btn btn-light-solid btn-lg" href="{{ $brief->package->orderUrl() }}" rel="nofollow">Continue to checkout <i class="bi bi-lock"></i></a>
                    <a class="btn btn-ghost btn-lg on-dark" href="{{ route('pricing') }}">Compare packages</a>
                </div>
            </div>
        @endif
        <div class="row g-3">
            @if (site('zopim_key'))
                <div class="col-md-4"><a class="next-card" href="javascript:void(0)" onclick="window.zE ? zE('webWidget','open') : (window.$zopim && $zopim.livechat.window.show())"><img src="{{ asset('assets/images/services/live-chat.webp') }}" alt="" {!! img_dims('assets/images/services/live-chat.webp') !!} loading="lazy" decoding="async"><div class="next-card__body"><h2 class="h4">Live chat support</h2><p>Let’s talk! Share your design requirements with one of our designers to get the logo you envisioned.</p><span class="link-arrow align-self-start">Chat with us <i class="bi bi-arrow-right"></i></span></div></a></div>
            @else
                <div class="col-md-4"><a class="next-card" href="{{ route('contact') }}"><img src="{{ asset('assets/images/services/live-chat.webp') }}" alt="" {!! img_dims('assets/images/services/live-chat.webp') !!} loading="lazy" decoding="async"><div class="next-card__body"><h2 class="h4">Talk to a designer</h2><p>Share any extra requirements with our team {{-- — call {{ site('phone') }} or --}}— send us a message.</p><span class="link-arrow align-self-start">Contact us <i class="bi bi-arrow-right"></i></span></div></a></div>
            @endif
            <div class="col-md-4"><a class="next-card" href="{{ route('pricing') }}"><img src="{{ asset('assets/images/services/pricing-packages.webp') }}" alt="" {!! img_dims('assets/images/services/pricing-packages.webp') !!} loading="lazy" decoding="async"><div class="next-card__body"><h2 class="h4">Pricing packages</h2><p>Check out our budget-friendly packages and pricing plans made for startups and growing businesses of all sizes.</p><span class="link-arrow align-self-start">View pricing <i class="bi bi-arrow-right"></i></span></div></a></div>
            <div class="col-md-4"><a class="next-card" href="{{ route('portfolio') }}"><img src="{{ asset('assets/images/services/creative-portfolio.webp') }}" alt="" {!! img_dims('assets/images/services/creative-portfolio.webp') !!} loading="lazy" decoding="async"><div class="next-card__body"><h2 class="h4">Creative portfolio</h2><p>See logo projects we have designed for recent customers to give their brand an identity.</p><span class="link-arrow align-self-start">Visit portfolio <i class="bi bi-arrow-right"></i></span></div></a></div>
        </div>
    </div>
</section>
@endsection
