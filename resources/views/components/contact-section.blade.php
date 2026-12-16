@props(['projectType' => null, 'type' => 'contact', 'title' => 'Share your project brief. <em>We’ll take it from here.</em>', 'lead' => 'Tell us if you need a logo, brand identity, website or full creative package. You’ll receive a tailored proposal within 24 hours.', 'class' => ''])
@php($tel = fn ($p) => 'tel:'.preg_replace('/[^0-9+]/', '', $p))
<section class="section {{ $class }}" id="contact" aria-labelledby="contact-title">
    <div class="container">
        <div class="contact-panel" data-reveal>
            <div class="contact-panel__info on-dark">
                <p class="eyebrow">Contact us</p>
                <h2 id="contact-title" class="text-balance">{!! $title !!}</h2>
                <p class="text-pretty" style="color: var(--c-muted-on-dark)">{{ $lead }}</p>
                <ul class="contact-list">
                    <li><span class="ic"><i class="bi bi-envelope" aria-hidden="true"></i></span><span><small>Email</small><a href="mailto:{{ site('email') }}">{{ site('email') }}</a></span></li>
                    {{-- Phone and address hidden for now
                    @if (site('phone'))
                        <li><span class="ic"><i class="bi bi-telephone" aria-hidden="true"></i></span><span><small>Phone</small><a href="{{ $tel(site('phone')) }}">{{ site('phone') }}</a>@if (site('phone_secondary'))<br><a href="{{ $tel(site('phone_secondary')) }}">{{ site('phone_secondary') }}</a>@endif</span></li>
                    @endif
                    @if (site('address'))
                        <li><span class="ic"><i class="bi bi-geo-alt" aria-hidden="true"></i></span><span><small>Mailing address</small><span>{{ site('address') }}</span>@if (site('address_secondary'))<br><span>{{ site('address_secondary') }}</span>@endif</span></li>
                    @endif
                    --}}
                </ul>
                <p class="mt-4 mb-0 small" style="color: var(--c-muted-on-dark)"><i class="bi bi-clock me-1" aria-hidden="true"></i>{{ site('response_time') }}</p>
            </div>
            <div class="contact-panel__form on-dark">
                <x-lead-form :project-type="$projectType" :type="$type" />
            </div>
        </div>
    </div>
</section>
