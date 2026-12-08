@extends('layouts.app')
@section('header-mode', 'overlay')
@php($contact = route('contact', ['service' => 'AI Agent']).'#contact')
@section('content')
<x-page-hero eyebrow="AI Service Platform" title="Intelligent AI services that work <em>24/7.</em>" lead="Transform your business with AI solutions that automate workflows, enhance customer experiences, and drive measurable results around the clock." :crumbs="['AI Agent' => null]">
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a class="btn btn-brand btn-lg" href="{{ $contact }}">Get started with AI services <i class="bi bi-arrow-right"></i></a>
        <a class="btn btn-ghost btn-lg on-dark" href="#ai-features">Explore our solutions</a>
    </div>
</x-page-hero>

<section class="section" id="ai-features" aria-labelledby="ai-features-title">
    <div class="container">
        <x-section-head eyebrow="What our AI services do" title="AI that’s actually <em>operational.</em>" lead="Our AI services plug directly into your business — no-code, real-time, and trained on your systems. From handling customer support to qualifying leads or syncing bookings, our AI agents act like full-time staff across multiple platforms." id="ai-features-title" />
        @php($agents = [
            ['WhatsApp AI Agent', 'AI Assistant', 'Hello! How can I help?', 'I need support', 'Responds instantly using your live knowledge base, so your team isn’t stuck replying to repetitive queries. Identifies upgrade or cross-sell opportunities from ticket patterns.'],
            ['Calendly AI Agent', 'AI Scheduler', 'Schedule your appointment', 'Book meeting', 'Embeds Calendly booking links directly into AI conversations. Triggers after product inquiries, support needs, or sales interest. Syncs with CRMs to confirm meetings instantly.'],
            ['HubSpot AI Agent', 'AI Analytics', 'Your analytics report', 'Show insights', 'Captures and syncs lead data from chats directly into HubSpot. Automates follow-ups with workflows for sales and support teams.'],
            ['Shopify AI Agent', 'AI Shopping', 'Find products easily', 'Show products', 'Handles product, order, refund, and shipping queries instantly by pulling live data from your store. Detects drop-offs and friction points in the purchase journey.'],
        ])
        <div class="row g-3">
            @foreach ($agents as [$name, $label, $bot, $user, $text])
                <div class="col-md-6 col-xl-3" data-reveal data-reveal-delay="{{ $loop->index * 80 }}">
                    <article class="agent-card">
                        {{-- Illustrative conversation (static example, not a live chat) --}}
                        <div class="agent-card__demo" aria-hidden="true">
                            <span class="chat-bubble__label">{{ $label }} · example</span>
                            <span class="chat-bubble chat-bubble--bot">{{ $bot }}</span>
                            <span class="chat-bubble chat-bubble--user">{{ $user }}</span>
                        </div>
                        <div class="agent-card__body">
                            <h3 class="h4">{{ $name }}</h3>
                            <p>{{ $text }}</p>
                            <a class="link-arrow align-self-start" href="{{ $contact }}">Request access <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--paper2" aria-labelledby="benefits-title">
    <div class="container">
        <x-section-head eyebrow="Benefits" title="Our AI services come with <em>tremendous benefits.</em>" lead="Deploy AI services to streamline operations and amplify your business’s efficiency — optimizing processes, reducing delays and enhancing output." id="benefits-title" />
        <div class="row g-3">
            @foreach ([
                ['Customer Support AI Agent', 'Efficiency, cost savings, and service quality improvements.', ['35%', 'Reduces support costs'], ['60%', 'Resolve issues faster']],
                ['Lead Capture AI Agent', 'Conversion, qualification speed, and lead pipeline growth.', ['52%', 'Increase lead conversions'], ['3x', 'Faster quality leads']],
                ['Sales AI Agent', 'Revenue acceleration, efficiency, and buyer experience.', ['40%', 'Increase sales productivity'], ['3.5x', 'ROI delivered within a year']],
            ] as [$title, $text, $m1, $m2])
                <div class="col-lg-4" data-reveal>
                    <div class="process__step h-100" style="counter-increment: none">
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                        <div class="metric-pair">
                            <div><strong>{{ $m1[0] }}</strong><span>{{ $m1[1] }}</span></div>
                            <div><strong>{{ $m2[0] }}</strong><span>{{ $m2[1] }}</span></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="form-note mt-3">Figures as published on the original AI Agent page.</p>
    </div>
</section>

<section class="section" aria-labelledby="industry-title">
    <div class="container">
        <x-section-head eyebrow="Solutions" title="AI agents built for <em>every business need.</em>" lead="Our agents adapt to your industry and workflow — healthcare, customer service or education — and integrate into your operations." id="industry-title" />
        <div class="row g-3">
            @foreach ([
                ['Healthcare AI Agent', ['Manages patient inquiries and appointment scheduling.', 'Provides instant information from approved knowledge bases.', 'Reduces staff workload while improving patient experience.']],
                ['Customer Service AI Agent', ['Resolves FAQs instantly across multiple channels.', 'Escalates complex issues with full context.', 'Reduces ticket volume and boosts satisfaction.']],
                ['AI Agent for Education', ['Answers student questions and provides learning resources.', 'Assists with scheduling and exam reminders.', 'Supports teachers with grading and feedback automation.']],
            ] as [$title, $points])
                <div class="col-lg-4" data-reveal>
                    <div class="h-100 p-4 rounded-4 border bg-white">
                        <h3 class="h4 mb-3">{{ $title }}</h3>
                        <ul class="check-list mb-0">@foreach ($points as $pt)<li>{{ $pt }}</li>@endforeach</ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--dark text-center" aria-labelledby="mesh-title">
    <div class="container">
        <x-section-head eyebrow="Agent OS" title="Autonomous doesn’t mean <em>isolated.</em>" lead="Your AI agents share signals, escalate across channels, and optimize workflows together — a mesh network of AI tailored to your business." :center="true" id="mesh-title" />
        <div class="agent-mesh" data-reveal>
            @foreach (['Sales Operation', 'Customer Service', 'Human Resources', 'Healthcare', 'Finance & Banking', 'Transportation', 'Email Triage', 'Order Management'] as $a)
                <span>{{ $a }} AI Agent</span>
            @endforeach
        </div>
        <a class="btn btn-light-solid btn-lg mt-5" href="{{ $contact }}">Talk to us about AI agents <i class="bi bi-arrow-right"></i></a>
    </div>
</section>

<x-faq-section :faqs="$faqs" lead="Here are some common questions users ask about our AI automation agents." />
@endsection
