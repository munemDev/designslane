{{-- Standalone error page: no database, no Vite — safe to render when the app is broken or down. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') · {{ config('site.brand_name', config('app.name')) }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style>
        *{box-sizing:border-box}html,body{margin:0;height:100%}
        body{display:grid;place-items:center;padding:2rem;background:#0B1220;color:#fff;font:16px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;text-align:center}
        .code{font-size:clamp(5rem,18vw,11rem);font-weight:800;letter-spacing:-.06em;line-height:.9;color:transparent;-webkit-text-stroke:1px rgba(255,255,255,.4);margin:1.5rem 0 1rem}
        h1{font-size:clamp(1.4rem,4vw,2rem);margin:0 0 .5rem}p{color:rgba(255,255,255,.65);max-width:32rem;margin:0 auto 1.75rem}
        a.btn{display:inline-block;padding:.85rem 1.6rem;border-radius:999px;background:#196BFF;color:#fff;text-decoration:none;font-weight:600}
        a.btn:focus-visible{outline:3px solid #FFB400;outline-offset:3px}
    </style>
</head>
<body>
    <main>
        <img src="/assets/images/brand/logo-white.svg" alt="{{ config('site.brand_name', config('app.name')) }}" width="194" height="38">
        <div class="code" aria-hidden="true">@yield('code')</div>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <a class="btn" href="/">@yield('action', 'Back to home')</a>
    </main>
</body>
</html>
