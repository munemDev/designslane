@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="Portfolio" title="Logos, brands &amp; websites we’re <em>proud of.</em>" lead="Custom logo design, branding and website solutions — a selection of {{ $total }} projects created for startups and established businesses." :crumbs="['Portfolio' => null]" image="/assets/images/portfolio/branding/branding-02.webp" />

<section class="section" data-portfolio data-remote="{{ route('portfolio') }}" data-initial="{{ $current }}" aria-labelledby="portfolio-title">
    <div class="container-wide">
        <h2 class="visually-hidden" id="portfolio-title">All projects</h2>
        <div class="filter-bar" role="group" aria-label="Filter projects">
            <button type="button" class="filter-btn" data-filter="all" aria-pressed="{{ $current === 'all' ? 'true' : 'false' }}">All <span class="count">{{ $total }}</span></button>
            @foreach ($categories as $cat)
                <button type="button" class="filter-btn" data-filter="{{ $cat->slug }}" aria-pressed="{{ $current === $cat->slug ? 'true' : 'false' }}">{{ $cat->name }} <span class="count">{{ $cat->items_count }}</span></button>
            @endforeach
        </div>
        <p class="visually-hidden" aria-live="polite" data-portfolio-status></p>
        <div class="work-grid" data-portfolio-grid>
            @include('partials.portfolio-items', ['items' => $items])
        </div>
        <div class="portfolio-more">
            {{-- Works without JS as a normal "next page" link --}}
            <a class="btn btn-ink btn-lg" href="{{ $items->nextPageUrl() }}" data-portfolio-more data-next-page="{{ $items->hasMorePages() ? $items->currentPage() + 1 : '' }}" @if (! $items->hasMorePages()) hidden @endif>Load more work <i class="bi bi-arrow-down"></i></a>
        </div>
    </div>
</section>

<x-cta-band title="Like what you see? Let’s design <em>yours.</em>" text="Start a free logo brief in about three minutes, or pick a package and get going today." />
@endsection
