<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · {{ site('brand_name') }} admin</title>
    <link rel="icon" href="{{ site_asset(site('favicon')) }}">
    @vite(['resources/scss/admin.scss', 'resources/js/admin.js'])
</head>
<body class="admin">
@auth
    @php
        $nav = [
            'Overview' => [
                ['admin.dashboard', 'Dashboard', 'bi-speedometer2', 'admin.dashboard'],
            ],
            'Inbox' => [
                ['admin.leads.index', 'Leads', 'bi-inbox', 'admin.leads.*'],
                ['admin.briefs.index', 'Logo briefs', 'bi-clipboard-check', 'admin.briefs.*'],
                ['admin.customers.index', 'Customers', 'bi-people', 'admin.customers.*'],
            ],
            'Content' => [
                ['admin.services.index', 'Services', 'bi-grid', 'admin.services.*'],
                ['admin.portfolio.index', 'Portfolio', 'bi-images', 'admin.portfolio.*'],
                ['admin.portfolio-categories.index', 'Portfolio categories', 'bi-folder2', 'admin.portfolio-categories.*'],
                ['admin.packages.index', 'Packages', 'bi-tags', 'admin.packages.*'],
                ['admin.package-categories.index', 'Package categories', 'bi-collection', 'admin.package-categories.*'],
                ['admin.testimonials.index', 'Testimonials', 'bi-chat-quote', 'admin.testimonials.*'],
                ['admin.review-platforms.index', 'Review platforms', 'bi-star', 'admin.review-platforms.*'],
                ['admin.faqs.index', 'FAQs', 'bi-question-circle', 'admin.faqs.*'],
                ['admin.stats.index', 'Stats', 'bi-bar-chart', 'admin.stats.*'],
                ['admin.pages.index', 'Legal pages', 'bi-file-text', 'admin.pages.*'],
                ['admin.media.index', 'Media library', 'bi-cloud-arrow-up', 'admin.media.*'],
            ],
            'Site' => [
                ['admin.settings.edit', 'Settings', 'bi-sliders', 'admin.settings.*'],
                ['admin.seo.index', 'SEO', 'bi-search', 'admin.seo.*'],
                ['admin.users.index', 'Admin users', 'bi-person-lock', 'admin.users.*'],
            ],
        ];
    @endphp
    <div class="admin-shell">
        <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminNav" aria-label="Admin navigation">
            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}"><img src="{{ site_asset(site('logo_white')) }}" alt="{{ site('brand_name') }}" width="143" height="28"></a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminNav" aria-label="Close"></button>
            </div>
            <nav class="admin-nav">
                @foreach ($nav as $group => $links)
                    <div class="admin-nav-group">{{ $group }}</div>
                    @foreach ($links as [$name, $label, $icon, $pattern])
                        <a href="{{ route($name) }}" @class(['active' => request()->routeIs($pattern)]) @if (request()->routeIs($pattern)) aria-current="page" @endif>
                            <i class="bi {{ $icon }}" aria-hidden="true"></i> {{ $label }}
                        </a>
                    @endforeach
                @endforeach
            </nav>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminNav" aria-controls="adminNav" aria-label="Open menu"><i class="bi bi-list"></i></button>
                <div class="fw-semibold text-truncate">@yield('title', 'Admin')</div>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-light" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> <span class="d-none d-sm-inline">View site</span></a>
                    <span class="small text-secondary d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Log out</button></form>
                </div>
            </header>
            <main class="admin-content" id="main">
                @if (session('status'))
                    <div class="alert alert-success d-flex align-items-center gap-2" role="status"><i class="bi bi-check-circle"></i> {{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Please fix the highlighted fields.</strong>
                        <ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
@else
    @yield('content')
@endauth
</body>
</html>
