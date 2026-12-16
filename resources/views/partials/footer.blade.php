@php
    $socials = collect(['instagram' => 'Instagram', 'behance' => 'Behance', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'x' => 'X (Twitter)', 'youtube' => 'YouTube'])
        ->mapWithKeys(fn ($label, $k) => [$k => ['url' => site('social_'.$k), 'label' => $label]])->filter(fn ($s) => $s['url']);
    $tel = fn ($p) => 'tel:'.preg_replace('/[^0-9+]/', '', $p);
@endphp
<footer class="site-footer">
    <svg class="footer-swirl" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
        <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M-60 220c180-160 420-150 470 10s-190 260-280 140 120-330 360-300 330 210 520 150 240-260 470-190 230 260 40 330"/>
            <path d="M-80 520c140-70 300-40 330 70s-110 170-170 90 60-230 260-230 240 160 420 170 300-200 470-120 160 280-40 300-180-170 30-250 260 0 330 80"/>
            <path d="M120 900c40-160 200-240 330-180s100 210-10 210-120-170 30-260 340-50 470 60 160 220 330 170 200-230 330-200"/>
            <path d="M980 -40c-40 130 40 250 160 240s160-140 70-190-200 60-140 190 260 160 420 100"/>
        </g>
    </svg>

    <div class="container footer-inner">
        <div class="footer-top">
            <p class="footer-hero__title"><span class="footer-hero__line">Okay, let’s make your brand</span> <em>unforgettable.</em></p>

            <div class="footer-cta">
                <a class="footer-talk" href="{{ route('brief.start') }}">
                    <span>Let’s talk</span>
                    <span class="footer-talk__icon"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                </a>
                <div class="footer-mail">
                    <span class="footer-label">Email us</span>
                    <a href="mailto:{{ site('email') }}">{{ site('email') }}</a>
                </div>
            </div>
        </div>

        <div class="footer-cols">
            <nav aria-label="Main menu">
                <h2 class="footer-label">Main Menu</h2>
                <ul>
                    <li><a href="{{ route('portfolio') }}">Work</a></li>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('reviews') }}">Reviews</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
            <nav aria-label="Services">
                <h2 class="footer-label">Services</h2>
                <ul>
                    @foreach ($navServices as $svc)
                        <li><a href="{{ route('services.show', $svc->slug) }}">{{ $svc->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('ai-agent') }}">AI Agent</a></li>
                </ul>
            </nav>
            @if ($socials->isNotEmpty())
                <nav aria-label="Social">
                    <h2 class="footer-label">Social</h2>
                    <ul>
                        @foreach ($socials as $s)
                            <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener">{{ $s['label'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
            {{-- Phone and address hidden for now
            <div>
                <h2 class="footer-label">Say hello</h2>
                <ul>
                    @if (site('phone'))<li><a href="{{ $tel(site('phone')) }}">{{ site('phone') }}</a></li>@endif
                    @if (site('phone_secondary'))<li><a href="{{ $tel(site('phone_secondary')) }}">{{ site('phone_secondary') }}</a></li>@endif
                    @if (site('address'))<li class="footer-addr">{{ site('address') }}</li>@endif
                    @if (site('address_secondary'))<li class="footer-addr">{{ site('address_secondary') }}</li>@endif
                </ul>
            </div>
            --}}
        </div>

        <div class="footer-bottom">
            <p class="mb-0">© {{ date('Y') }} {{ site('copyright') }}</p>
            <ul aria-label="Legal">
                <li><a href="{{ route('legal', 'terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                <li><a href="{{ route('legal', 'privacy-policy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('legal', 'refund-policy') }}">Refund Policy</a></li>
                <li><a href="{{ route('legal', 'cancellation-policy') }}">Cancellation Policy</a></li>
            </ul>
        </div>
    </div>

    <svg class="footer-wordmark" viewBox="0 0 1000 150" aria-hidden="true" focusable="false">
        <text x="500" y="128" text-anchor="middle" textLength="990" lengthAdjust="spacingAndGlyphs">{{ strtoupper(site('brand_name') ?: 'Designslane') }}</text>
    </svg>
</footer>
