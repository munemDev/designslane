@php($selectedPkg = old('package_slug', $brief->package_slug))
<div class="row g-4">
    <div class="col-lg-7">
        @if ($brief->skipped_at)
            <div class="alert-inline alert-inline--success mb-3" role="note"><i class="bi bi-info-circle"></i><span>You skipped some creative questions — that’s fine. Our team will ask for anything else they need. <a href="{{ route('brief.step', [$brief, 2]) }}?return=review">Answer them now</a></span></div>
        @endif
        @foreach ($summary as $n => $rows)
            <section class="review-block">
                <div class="review-block__head">
                    <h2>{{ $steps[$n]['label'] }}</h2>
                    <a href="{{ route('brief.step', [$brief, $n]) }}?return=review">Edit <span class="visually-hidden">{{ $steps[$n]['label'] }}</span></a>
                </div>
                <dl>
                    @foreach ($rows as $label => $value)
                        <dt>{{ $label }}</dt><dd>@if (filled($value)){{ $value }}@else<span class="empty">Not answered</span>@endif</dd>
                    @endforeach
                </dl>
            </section>
        @endforeach
    </div>
    <div class="col-lg-5">
        <div class="position-sticky" style="top: 140px">
            <fieldset>
                <legend class="h4 mb-1">Choose a package <span class="text-muted fs-6 fw-normal">(optional)</span></legend>
                <p class="form-note mb-3">You can also decide after talking to our team.</p>
                <div class="d-grid gap-2">
                    <label class="choice package-option">
                        <input type="radio" name="package_slug" value="" @checked(! $selectedPkg)>
                        <span class="choice__box"><span><strong>Not sure yet</strong><small class="d-block text-muted">We’ll recommend one</small></span></span>
                        <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                    </label>
                    @foreach ($packages->groupBy(fn ($p) => $p->category->name) as $group => $items)
                        <p class="eyebrow mt-3 mb-1">{{ $group }}</p>
                        @foreach ($items as $p)
                            <label class="choice package-option">
                                <input type="radio" name="package_slug" value="{{ $p->slug }}" @checked($selectedPkg === $p->slug)>
                                <span class="choice__box"><span><strong>{{ $p->name }}</strong><small class="d-block text-muted">{{ $p->features->first()?->label }}</small></span><span class="price">{{ $p->formattedPrice() }}</span></span>
                                <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                            </label>
                        @endforeach
                    @endforeach
                </div>
                @error('package_slug')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            </fieldset>
            <div class="form-check mt-4">
                <input class="form-check-input @error('terms_accepted') is-invalid @enderror" type="checkbox" value="1" id="terms_accepted" name="terms_accepted" required @checked(old('terms_accepted', $brief->terms_accepted))>
                <label class="form-check-label" for="terms_accepted">I agree to the <a href="{{ route('legal', 'terms-and-conditions') }}" target="_blank">Terms &amp; Conditions</a> and <a href="{{ route('legal', 'privacy-policy') }}" target="_blank">Privacy Policy</a>. <span aria-hidden="true">*</span></label>
                @error('terms_accepted')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <p class="form-note mt-3">Submitting sends your brief to our designers. Payment, if you choose a package, happens on our secure checkout afterwards.</p>
        </div>
    </div>
</div>
