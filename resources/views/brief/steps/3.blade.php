@php($selected = old('styles', $brief->styles ?? []))
<fieldset data-max="3">
    <legend class="visually-hidden">Styles (choose up to three)</legend>
    <div class="choice-grid choice-grid--lg">
        @foreach (\App\Services\BriefWizard::STYLES as $key => [$label, $desc])
            @php($img = $previews[$key] ?? null)
            <label class="choice">
                <input type="checkbox" name="styles[]" value="{{ $key }}" @checked(in_array($key, $selected))>
                <span class="choice__box">
                    <span class="choice__media">@if ($img)<img src="{{ $img->thumbUrl() }}" alt="" loading="lazy">@endif</span>
                    <span class="choice__text"><strong>{{ $label }}</strong><small>{{ $desc }}</small></span>
                </span>
                <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
            </label>
        @endforeach
    </div>
</fieldset>
<p class="form-note mt-3" data-max-count aria-live="polite"></p>
<p class="form-note">Example images are real logos from our portfolio.</p>
