@extends('layouts.app')
@section('header-mode', 'overlay')
@php(app(\App\Services\Seo::class)->set(['title' => 'Page not found', 'noindex' => true]))
@section('content')
<section class="error-page">
    <div>
        <p class="error-code" aria-hidden="true">404</p>
        <h1 class="h2 mt-3">This page took a different lane.</h1>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 34rem">The page you’re looking for doesn’t exist or has moved. Try one of these instead:</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Back to home</a>
            <a href="{{ route('portfolio') }}" class="btn btn-ghost btn-lg on-dark">See our work</a>
            <a href="{{ route('pricing') }}" class="btn btn-ghost btn-lg on-dark">View pricing</a>
        </div>
    </div>
</section>
@endsection
