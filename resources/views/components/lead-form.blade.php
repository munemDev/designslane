@props(['projectType' => null, 'type' => 'contact', 'package' => null, 'submitLabel' => 'Send project brief', 'idPrefix' => 'lead'])
@php
    $types = \App\Models\Lead::PROJECT_TYPES;
    $budgets = \App\Models\Lead::BUDGETS;
    $selected = old('project_type', $projectType);
    $p = $idPrefix;
@endphp
<form method="POST" action="{{ route('leads.store') }}" class="needs-validation" novalidate data-ajax-form>
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="source_url" value="{{ url()->current() }}">
    <input type="hidden" name="utm" value="">
    <input type="hidden" name="_started" value="{{ encrypt(now()->timestamp) }}">
    @if ($package)<input type="hidden" name="package_slug" value="{{ $package }}">@endif
    <div class="hp-field" aria-hidden="true">
        <label for="{{ $p }}-website">Website</label>
        <input type="text" id="{{ $p }}-website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div data-form-alert role="status" aria-live="polite" tabindex="-1" @class(['alert-inline mb-3', 'alert-inline--success' => session('lead_success')]) @if (! session('lead_success')) hidden @endif>
        @if (session('lead_success'))<i class="bi bi-check-circle"></i><span>{{ session('lead_success') }}</span>@endif
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="{{ $p }}-name">Full name <span aria-hidden="true">*</span></label>
            <input class="form-control @error('name') is-invalid @enderror" id="{{ $p }}-name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" placeholder="Your name">
            <div class="invalid-feedback" data-error-for="name">@error('name'){{ $message }}@else Please enter your name.@enderror</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $p }}-email">Email <span aria-hidden="true">*</span></label>
            <input class="form-control @error('email') is-invalid @enderror" type="email" id="{{ $p }}-email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" placeholder="you@company.com">
            <div class="invalid-feedback" data-error-for="email">@error('email'){{ $message }}@else Please enter a valid email.@enderror</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $p }}-phone">Phone / WhatsApp <span aria-hidden="true">*</span></label>
            <input class="form-control @error('phone') is-invalid @enderror" type="tel" id="{{ $p }}-phone" name="phone" value="{{ old('phone') }}" required maxlength="40" autocomplete="tel" placeholder="+1 555 000 0000" pattern="[0-9+()\-.\s]{6,40}">
            <div class="invalid-feedback" data-error-for="phone">@error('phone'){{ $message }}@else Please enter a phone number.@enderror</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $p }}-type">Project type <span aria-hidden="true">*</span></label>
            <select class="form-select @error('project_type') is-invalid @enderror" id="{{ $p }}-type" name="project_type" required>
                <option value="">Select project type</option>
                @foreach ($types as $t)
                    <option value="{{ $t }}" @selected($selected === $t)>{{ $t }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="project_type">@error('project_type'){{ $message }}@else Please choose a project type.@enderror</div>
        </div>
        <div class="col-12">
            <label class="form-label" for="{{ $p }}-message">Project brief <span aria-hidden="true">*</span></label>
            <textarea class="form-control @error('message') is-invalid @enderror" id="{{ $p }}-message" name="message" required minlength="10" maxlength="5000" placeholder="Describe your business, style, timeline and any reference links.">{{ old('message') }}</textarea>
            <div class="invalid-feedback" data-error-for="message">@error('message'){{ $message }}@else Tell us a little about your project (at least 10 characters).@enderror</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $p }}-budget">Approx. budget (USD) <span aria-hidden="true">*</span></label>
            <select class="form-select @error('budget') is-invalid @enderror" id="{{ $p }}-budget" name="budget" required>
                <option value="">Select range</option>
                @foreach ($budgets as $b)
                    <option value="{{ $b }}" @selected(old('budget') === $b)>{{ $b }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="budget">@error('budget'){{ $message }}@else Please choose a budget range.@enderror</div>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check mb-md-3">
                <input class="form-check-input" type="checkbox" value="1" id="{{ $p }}-nda" name="nda" @checked(old('nda'))>
                <label class="form-check-label" for="{{ $p }}-nda">I’d like to sign an NDA before sharing details.</label>
            </div>
        </div>
        <div class="col-12 d-flex flex-wrap align-items-center gap-3 mt-2">
            <button type="submit" class="btn btn-brand btn-lg">{{ $submitLabel }} <i class="bi bi-arrow-right"></i></button>
            <p class="form-note mb-0">No spam, no newsletters – we only email you about this project. See our <a href="{{ route('legal', 'privacy-policy') }}">privacy policy</a>.</p>
        </div>
    </div>
</form>
