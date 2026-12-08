@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero :eyebrow="site('brand_name').' · '.$service->eyebrow" :title="e($service->headline)" :lead="$service->intro" :visual="$service->hero_image" :crumbs="['Services' => null, $service->title => null]">
    <div class="d-flex flex-wrap gap-2 mt-4">
        @if ($pricing->isNotEmpty())
            <a class="btn btn-brand btn-lg" href="#pricing">View packages <i class="bi bi-arrow-right"></i></a>
        @else
            <a class="btn btn-brand btn-lg" href="#contact">Request a quote <i class="bi bi-arrow-right"></i></a>
        @endif
        @if ($portfolio->isNotEmpty())<a class="btn btn-ghost btn-lg on-dark" href="{{ route('portfolio', ['category' => $service->portfolio_category]) }}">View portfolio</a>@endif
    </div>
    @if ($service->deliverables)
        <ul class="hero-points">@foreach (array_slice($service->deliverables, 0, 3) as $d)<li><i class="bi bi-check2-circle" aria-hidden="true"></i>{{ $d }}</li>@endforeach</ul>
    @endif
</x-page-hero>
@include('services._sections', ['flip' => $service->slug === 'web-design'])
@endsection
