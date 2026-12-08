@props(['title' => 'Ready to build your <em>brand?</em>', 'text' => null, 'primary' => null, 'primaryLabel' => 'Start your logo brief', 'secondary' => null, 'secondaryLabel' => 'View pricing'])
<section class="section section--tight">
    <div class="container">
        <div class="cta-band" data-reveal>
            <h2 class="text-balance">{!! $title !!}</h2>
            @if ($text)<p class="lead-text">{{ $text }}</p>@endif
            <div class="d-flex flex-wrap gap-2 mt-4 position-relative" style="z-index:1">
                <a class="btn btn-light-solid btn-lg" href="{{ $primary ?? route('brief.start') }}">{{ $primaryLabel }} <i class="bi bi-arrow-right"></i></a>
                <a class="btn btn-ghost btn-lg on-dark" href="{{ $secondary ?? route('pricing') }}">{{ $secondaryLabel }}</a>
            </div>
        </div>
    </div>
</section>
