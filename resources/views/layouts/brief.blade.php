@php($seo = app(\App\Services\Seo::class)->resolve())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    @include('partials.seo-meta')
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="{{ site_asset(site('favicon')) }}" type="image/png" sizes="512x512">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @include('partials.font-preload')
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @include('partials.brand-vars')
    @foreach ($seo['schemas'] as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
    @include('partials.tracking-head')
</head>
<body class="brief-body">
    @include('partials.tracking-body')
    <a href="#brief-main" class="skip-link">Skip to question</a>
    @yield('content')
    @include('partials.chat')
</body>
</html>
