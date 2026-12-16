{{-- Fonts used above the fold on every page, fetched with the CSS so text doesn't re-wrap late. --}}
@foreach ([
    'node_modules/@fontsource-variable/inter/files/inter-latin-wght-normal.woff2',
    'node_modules/@fontsource-variable/bricolage-grotesque/files/bricolage-grotesque-latin-wght-normal.woff2',
    'node_modules/@fontsource/instrument-serif/files/instrument-serif-latin-400-italic.woff2',
] as $font)
    @if ($url = rescue(fn () => Vite::asset($font), null, false))
    <link rel="preload" as="font" type="font/woff2" href="{{ $url }}" crossorigin>
    @endif
@endforeach
