@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="Reviews" title="See what people <em>love about us.</em>" lead="Verified reviews from real clients who trusted {{ site('brand_name') }} for logo design, website design, marketing and branding services." :crumbs="['Reviews' => null]">
    <div class="mt-4"><x-platforms :platforms="$platforms" /></div>
</x-page-hero>

@if ($videoTestimonials->isNotEmpty())
<section class="section section--tight pb-0" aria-labelledby="video-title">
    <div class="container">
        <h2 class="h3 mb-4" id="video-title">Client stories on video</h2>
        <div class="row g-3">
            @foreach ($videoTestimonials as $t)
                <div class="col-6 col-lg-3"><x-video-card :t="$t" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section" data-reviews aria-labelledby="written-title">
    <div class="container">
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-end mb-4">
            <h2 class="h3 mb-0" id="written-title">Written reviews <span class="text-muted fs-6 fw-normal">({{ $reviews->count() }})</span></h2>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <div role="group" aria-label="Filter by platform" class="d-flex flex-wrap gap-2">
                    <button type="button" class="filter-btn" data-reviews-platform="all" aria-pressed="true">All</button>
                    @foreach ($reviews->pluck('platform')->filter()->unique() as $p)
                        <button type="button" class="filter-btn" data-reviews-platform="{{ $p }}" aria-pressed="false">{{ \App\Models\Testimonial::PLATFORMS[$p] ?? ucfirst($p) }}</button>
                    @endforeach
                </div>
                <label class="visually-hidden" for="reviewSearch">Search reviews</label>
                <input id="reviewSearch" type="search" class="form-control" style="max-width:280px; min-width:0" placeholder="Search comments, names, keywords…" data-reviews-search>
            </div>
        </div>
        <p class="visually-hidden" aria-live="polite" data-reviews-status></p>
        <div class="reviews-masonry">
            @foreach ($reviews as $t)<x-quote-card :t="$t" />@endforeach
        </div>
        <p class="text-center text-muted py-5" data-reviews-empty hidden>No reviews match your search.</p>
    </div>
</section>
<x-cta-band title="Become our next <em>success story.</em>" />
@endsection
