@php($selected = old('logo_types', $brief->logo_types ?? []))
<fieldset>
    <legend class="visually-hidden">Logo types</legend>
    <div class="choice-grid">
        @foreach (\App\Services\BriefWizard::LOGO_TYPES as $key => [$label, $desc, $sample])
            <label class="choice">
                <input type="checkbox" name="logo_types[]" value="{{ $key }}" @checked(in_array($key, $selected))>
                <span class="choice__box">
                    <span class="choice__media"><span class="choice__sample" aria-hidden="true" style="font-family: var(--f-display); font-weight: 700">{{ $key === 'wordmark' ? \Illuminate\Support\Str::limit($brief->business_name ?: 'Brand', 12, '') : ($key === 'lettermark' ? mb_strtoupper(collect(preg_split('/\s+/', $brief->business_name ?: 'Brand Co'))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('')) : $sample) }}</span></span>
                    <span class="choice__text"><strong>{{ $label }}</strong><small>{{ $desc }}</small></span>
                </span>
                <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
            </label>
        @endforeach
    </div>
</fieldset>
