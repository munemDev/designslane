@php
    $links = [
        ['label' => 'Portfolio', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
        ['label' => 'Pricing', 'url' => route('pricing'), 'active' => request()->routeIs('pricing')],
        ['label' => 'Reviews', 'url' => route('reviews'), 'active' => request()->routeIs('reviews')],
        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Blog', 'url' => route('blog'), 'active' => false],
        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
    $servicesActive = request()->routeIs('services.show') || request()->routeIs('ai-agent');
    $phone = site('phone');
@endphp
<header class="site-header {{ $headerMode === 'overlay' ? 'is-overlay' : '' }}" data-header>
    <div class="container-wide d-flex align-items-center gap-3">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ site('brand_name') }} — home">
            <img class="brand-logo brand-logo--dark" src="{{ site_asset(site('logo')) }}" alt="{{ site('brand_name') }}" width="194" height="38">
            <img class="brand-logo brand-logo--light" src="{{ site_asset(site('logo_white')) }}" alt="" width="194" height="38">
        </a>

        <nav class="site-nav" aria-label="Main">
            <a class="site-nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <div class="nav-dropdown" data-mega>
                <button type="button" class="site-nav__link {{ $servicesActive ? 'is-active' : '' }}" aria-expanded="false" aria-controls="mega-services" data-mega-toggle>
                    Services <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="mega" id="mega-services">
                    @foreach ($navServices as $svc)
                        <a class="mega__item" href="{{ route('services.show', $svc->slug) }}" @if (request()->is($svc->slug)) aria-current="page" @endif>
                            <strong>{{ $svc->nav_label ?: $svc->title }}</strong>
                            <span>{{ \Illuminate\Support\Str::limit($svc->summary, 72) }}</span>
                        </a>
                    @endforeach
                    <a class="mega__item" href="{{ route('ai-agent') }}">
                        <strong>AI Agent Services</strong>
                        <span>AI agents for WhatsApp, Calendly, HubSpot and Shopify.</span>
                    </a>
                    <div class="mega__footer">
                        <span>Not sure where to start?</span>
                        <a href="{{ route('brief.start') }}">Start a logo brief <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @foreach ($links as $link)
                <a class="site-nav__link {{ $link['active'] ? 'is-active' : '' }}" href="{{ $link['url'] }}" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="header-actions">
            {{-- Phone hidden for now
            @if ($phone)
                <a class="header-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><i class="bi bi-telephone" aria-hidden="true"></i>{{ $phone }}</a>
            @endif
            --}}
            <a class="btn btn-brand btn-sm header-cta" href="{{ route('brief.start') }}">Get Started</a>
            <button class="nav-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-end mobile-menu" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header px-4">
        <img src="{{ site_asset(site('logo_white')) }}" alt="{{ site('brand_name') }}" height="32" width="163" id="mobileMenuLabel">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
    </div>
    <div class="offcanvas-body px-4 d-flex flex-column">
        <ul class="mobile-menu__list">
            <li><a class="mobile-menu__link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a></li>
            <li>
                <button class="mobile-menu__link {{ $servicesActive ? 'is-active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#mobileServices" aria-expanded="{{ $servicesActive ? 'true' : 'false' }}" aria-controls="mobileServices">
                    Services <i class="bi bi-plus" aria-hidden="true"></i>
                </button>
                <ul class="mobile-menu__sub collapse {{ $servicesActive ? 'show' : '' }}" id="mobileServices">
                    @foreach ($navServices as $svc)
                        <li><a href="{{ route('services.show', $svc->slug) }}" class="{{ request()->is($svc->slug) ? 'is-active' : '' }}">{{ $svc->nav_label ?: $svc->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('ai-agent') }}" class="{{ request()->routeIs('ai-agent') ? 'is-active' : '' }}">AI Agent Services</a></li>
                </ul>
            </li>
            @foreach ($links as $link)
                <li><a class="mobile-menu__link {{ $link['active'] ? 'is-active' : '' }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
            @endforeach
        </ul>
        <div class="mt-auto pt-4 mobile-menu__contact">
            <a class="btn btn-brand w-100 mb-4" href="{{ route('brief.start') }}">Get Started <i class="bi bi-arrow-right"></i></a>
            {{-- Phone hidden for now
            @if ($phone)<p class="mb-1"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></p>@endif
            --}}
            <p class="mb-0"><a href="mailto:{{ site('email') }}">{{ site('email') }}</a></p>
        </div>
    </div>
</div>
