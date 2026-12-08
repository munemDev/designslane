@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="Legal" :title="e($page->title)" :lead="'Last updated '.$page->updated_at->format('F j, Y')" :crumbs="[$page->title => null]" />
<section class="section">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5">
            @if (count($toc) > 2)
                <aside class="col-lg-3 d-none d-lg-block">
                    <nav class="toc" aria-label="On this page">
                        <p class="eyebrow mb-3">On this page</p>
                        <ol>@foreach ($toc as $id => $label)<li><a href="#{{ $id }}">{{ $label }}</a></li>@endforeach</ol>
                    </nav>
                </aside>
            @endif
            <div class="{{ count($toc) > 2 ? 'col-lg-9' : 'col-lg-10 mx-auto' }}">
                {{-- Body is admin-managed HTML imported from the reference legal pages --}}
                <article class="prose">{!! $body !!}</article>
            </div>
        </div>
    </div>
</section>
@endsection
