@php($seo = app(\App\Services\Seo::class)->resolve())
@php($headerMode = trim($__env->yieldContent('header-mode')) ?: 'solid')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    @include('partials.seo-meta')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ site('color_ink') }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="{{ site_asset(site('favicon')) }}" type="image/png" sizes="512x512">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <script>document.documentElement.classList.add('js');if(location.hash)document.documentElement.classList.add('full-layout');</script>
    @stack('preload')
    @include('partials.font-preload')
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @include('partials.brand-vars')
    @foreach ($seo['schemas'] as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
    @include('partials.tracking-head')
</head>
<body class="@yield('body-class')">
    @include('partials.tracking-body')
    <a href="#main" class="skip-link">Skip to content</a>

    @include('partials.header', ['headerMode' => $headerMode])
    @if ($headerMode !== 'overlay')
        <div class="site-header-spacer" aria-hidden="true"></div>
    @endif

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.lightbox')
    @include('partials.float-actions')
    @unless (request()->routeIs('thank-you'))
        @include('partials.stage-modal')
    @endunless
    @stack('modals')
    @include('partials.chat')
    @stack('scripts')
</body>
</html>
