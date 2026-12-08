@extends('layouts.brief')
@section('content')
<div class="brief-shell">
    <header class="brief-top">
        <div class="container-wide">
            <div class="brief-top__bar">
                <a href="{{ route('home') }}" class="brand" aria-label="{{ site('brand_name') }} home"><img class="brand-logo" src="{{ site_asset(site('logo')) }}" alt="{{ site('brand_name') }}" width="163" height="32"></a>
                <span class="brief-top__step" aria-live="polite">Step <strong>{{ $step }}</strong> of {{ count($steps) }}<span class="d-none d-sm-inline"> · {{ $meta['label'] }}</span></span>
                <a class="brief-top__close" href="{{ route('home') }}" aria-label="Save and exit"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="brief-progress" role="progressbar" aria-label="Brief progress" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ max(4, $progress) }}%"></span></div>
        <div class="container-wide">
            <ol class="brief-steps">
                @foreach ($steps as $n => $s)
                    @php($reachable = $brief->exists && $n <= $brief->furthest_step && $n !== $step)
                    <li class="{{ $n < $step || ($brief->exists && $n < $brief->furthest_step && $n !== $step) ? 'is-done' : '' }} {{ $n === $step ? 'is-current' : '' }}">
                        @if ($reachable)
                            <a href="{{ route('brief.step', [$brief, $n]) }}"><span class="dot">{{ $n }}</span>{{ $s['label'] }}</a>
                        @else
                            <span @if ($n === $step) aria-current="step" @endif><span class="dot">{{ $n }}</span>{{ $s['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </header>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate data-brief-form id="brief-form">
        @csrf
        <input type="hidden" name="utm" value="">
        @if (request('return') === 'review')<input type="hidden" name="return" value="review">@endif

        <main class="brief-main" id="brief-main">
            <div class="container">
                <div class="brief-panel {{ in_array($step, [3, 7, 9]) ? 'brief-panel--wide' : '' }}">
                    <p class="eyebrow eyebrow--accent">{{ str_pad($step, 2, '0', STR_PAD_LEFT) }} — {{ $meta['label'] }}</p>
                    <h1 class="brief-q text-balance">{{ $meta['title'] }}</h1>
                    <p class="brief-help">{{ $meta['help'] }}</p>

                    @if (session('brief_saved'))
                        <div class="alert-inline alert-inline--success mb-4" role="status"><i class="bi bi-check-circle"></i><span>{{ session('brief_saved') }}</span></div>
                    @endif
                    @if ($errors->any())
                        <div class="alert-inline alert-inline--error mb-4" role="alert"><i class="bi bi-exclamation-circle"></i><span>{{ $errors->first() }}</span></div>
                    @endif

                    @include('brief.steps.'.$step)
                </div>
            </div>
        </main>

        <nav class="brief-nav" aria-label="Brief navigation">
            <div class="container">
                <div class="brief-nav__inner">
                    @if ($step > 1 && $brief->exists)
                        <button type="submit" name="nav" value="back" class="btn btn-ghost" formnovalidate><i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Back</span></button>
                        <a href="{{ route('brief.step', [$brief, $step - 1]) }}" data-brief-back hidden></a>
                    @endif

                    @if ($skippable)
                        <button type="submit" class="brief-nav__skip" formaction="{{ route('brief.skip', $brief) }}" formnovalidate name="from" value="{{ $step }}">Skip brief</button>
                    @else
                        <span class="brief-nav__spacer"></span>
                    @endif

                    <span class="kbd-hint"><kbd>Alt</kbd> + <kbd>→</kbd> next</span>
                    @if ($step === count($steps))
                        <button type="submit" class="btn btn-brand btn-lg" data-brief-next data-loading="Submitting…">Submit brief <i class="bi bi-send"></i></button>
                    @elseif (request('return') === 'review')
                        <button type="submit" class="btn btn-brand btn-lg" data-brief-next data-loading="Saving…">Save &amp; review <i class="bi bi-arrow-right"></i></button>
                    @else
                        <button type="submit" class="btn btn-brand btn-lg" data-brief-next data-loading="Saving…">{{ $step === 1 ? 'Get started' : 'Save & continue' }} <i class="bi bi-arrow-right"></i></button>
                    @endif
                </div>
            </div>
        </nav>
    </form>
</div>
@endsection
