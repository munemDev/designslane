@extends('layouts.brief')
@section('content')
@php
    $total = count($steps);
    // After a failed submit, open on the first question that has an error.
    $stepErrors = collect($steps)->map(fn ($s) => $errors->first($s['key']) ?: ($s['key'] === 'phone' ? $errors->first('phone_code') : null));
    $openStep = $stepErrors->filter()->keys()->first() ?? $startStep;
    $codeOld = old('phone_code', '+1');
    $codeCountry = array_search($codeOld, $dialCodes, true) ?: array_key_first($dialCodes);
@endphp
<div class="qb" data-qb data-start="{{ $openStep }}">
    <span class="qb-blob qb-blob--a" aria-hidden="true"></span>
    <span class="qb-blob qb-blob--b" aria-hidden="true"></span>

    <header class="qb-top">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ site('brand_name') }} home"><img class="brand-logo" src="{{ site_asset(site('logo')) }}" alt="{{ site('brand_name') }}" width="163" height="32"></a>
        <div class="qb-meter" data-qb-meter hidden>
            <span class="qb-meter__label" aria-live="polite">Step <strong data-qb-current>{{ $openStep }}</strong> of {{ $total }}</span>
            <span class="qb-meter__bar" aria-hidden="true"><span data-qb-bar></span></span>
        </div>
        <a class="qb-top__close" href="{{ route('home') }}" aria-label="Close the brief"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
    </header>

    <form class="qb-form" method="POST" action="{{ route('brief.create') }}" novalidate data-qb-form>
        @csrf
        <input type="hidden" name="utm" value="">
        <input type="hidden" name="business_stage" value="{{ old('business_stage', $stage) }}">
        <input type="hidden" name="_started" value="{{ encrypt(now()->timestamp) }}">
        <div class="visually-hidden" aria-hidden="true"><label for="qb-website">Website</label><input type="text" id="qb-website" name="website" tabindex="-1" autocomplete="off"></div>

        <button type="button" class="qb-arrow qb-arrow--prev" data-qb-prev aria-label="Previous question" hidden><i class="bi bi-arrow-left" aria-hidden="true"></i></button>

        <main class="qb-stage" id="brief-main">
            <h1 class="visually-hidden">Start your logo brief</h1>
            @foreach ($steps as $n => $s)
                <section class="qb-step" data-qb-step="{{ $n }}" aria-labelledby="qb-q-{{ $n }}">
                    <p class="qb-step__count"><span>{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</span> / {{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</p>
<<<<<<< HEAD
                    @php($tag = $loop->first ? 'h1' : 'h2')
                    <{{ $tag }} class="qb-step__q text-balance" id="qb-q-{{ $n }}">{!! $s['title'] !!}@if ($s['optional']) <span class="qb-step__opt">Optional</span>@endif</{{ $tag }}>
=======
                    <h2 class="qb-step__q text-balance" id="qb-q-{{ $n }}">{!! $s['title'] !!}@if ($s['optional']) <span class="qb-step__opt">Optional</span>@endif</h2>
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df

                    @switch($s['key'])
                        @case('business_name')
                            <label class="visually-hidden" for="business_name">Company or business name</label>
                            <input class="qb-field {{ $stepErrors[$n] ? 'is-invalid' : '' }}" id="business_name" name="business_name" type="text" maxlength="120" autocomplete="organization" placeholder="Company / business name" value="{{ old('business_name', $prefill) }}" required>
                            @break
                        @case('slogan')
                            <label class="visually-hidden" for="slogan">Slogan (optional)</label>
                            <input class="qb-field" id="slogan" name="slogan" type="text" maxlength="160" placeholder="Slogan (optional)" value="{{ old('slogan') }}">
                            @break
                        @case('industry')
                            <label class="visually-hidden" for="industry">Industry (optional)</label>
                            <div class="qb-select">
                                <select class="qb-field" id="industry" name="industry">
                                    <option value="">Select an industry (optional)</option>
                                    @foreach ($industries as $value => $label)
                                        <option value="{{ $value }}" @selected(old('industry') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </div>
                            @break
                        @case('keyword')
                            <label class="visually-hidden" for="keyword">Your business in five words</label>
                            <input class="qb-field {{ $stepErrors[$n] ? 'is-invalid' : '' }}" id="keyword" name="keyword" type="text" maxlength="120" placeholder="e.g. Fresh, local, friendly, organic bakery" value="{{ old('keyword') }}" required>
                            @break
                        @case('email')
                            <label class="visually-hidden" for="email">Email address</label>
                            <input class="qb-field {{ $stepErrors[$n] ? 'is-invalid' : '' }}" id="email" name="email" type="email" maxlength="190" autocomplete="email" inputmode="email" placeholder="you@company.com" value="{{ old('email') }}" required>
                            @break
                        @case('phone')
                            <div class="qb-phone {{ $stepErrors[$n] ? 'is-invalid' : '' }}">
                                <label class="visually-hidden" for="phone_code">Country code</label>
                                <select id="phone_code" name="phone_code" class="qb-phone__code">
                                    @foreach ($dialCodes as $country => $code)
                                        <option value="{{ $code }}" @selected($country === $codeCountry)>{{ $code }} {{ $country }}</option>
                                    @endforeach
                                </select>
                                <label class="visually-hidden" for="phone">Phone number (optional)</label>
                                <input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel-national" inputmode="tel" placeholder="Phone number (optional)" value="{{ old('phone') }}">
                            </div>
                            @break
                    @endswitch

                    <p class="qb-step__error" data-qb-error @if (! $stepErrors[$n]) hidden @endif role="alert">{{ $stepErrors[$n] }}</p>
                    <p class="qb-step__hint">
                        @if ($n === $total)
                            Last step. Press <kbd>Enter ↵</kbd> or the button to send your brief.
                        @else
                            Press <kbd>Enter ↵</kbd> to continue
                        @endif
                    </p>
                </section>
            @endforeach

            <button type="submit" class="btn btn-brand btn-lg qb-nojs-submit">Send my brief <i class="bi bi-send" aria-hidden="true"></i></button>
        </main>

        <button type="submit" class="qb-arrow qb-arrow--next" data-qb-next aria-label="Next question" hidden><i class="bi bi-arrow-right" aria-hidden="true"></i><span class="qb-arrow__text">Send brief</span></button>

        <ol class="qb-dots" data-qb-dots hidden aria-hidden="true">
            @foreach ($steps as $n => $s)<li></li>@endforeach
        </ol>
    </form>
</div>
@endsection
