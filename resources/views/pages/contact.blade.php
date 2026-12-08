@extends('layouts.app')
@section('header-mode', 'overlay')
@section('content')
<x-page-hero eyebrow="Contact" title="Let’s talk about your <em>project.</em>" lead="Tell us what you need — a logo, brand identity, website or full creative package — and receive a tailored proposal within 24 hours." :crumbs="['Contact' => null]" />
<x-contact-section :project-type="$projectType" title="Share your project brief. <em>We’ll take it from here.</em>" lead="Tell us if you need a logo, brand identity, website or a full bundle. We’ll reply with packages, timelines and next steps." />
<x-faq-section :faqs="$faqs" class="pt-0" />
@endsection
