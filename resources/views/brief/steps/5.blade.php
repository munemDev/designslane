@php($selected = old('typography', $brief->typography ?? []))
<fieldset>
    <legend class="visually-hidden">Typography</legend>
    <div class="choice-grid choice-grid--lg">
        @foreach (\App\Services\BriefWizard::TYPOGRAPHY as $key => [$label, $desc, $css])
            <label class="choice">
                <input type="checkbox" name="typography[]" value="{{ $key }}" @checked(in_array($key, $selected))>
                <span class="choice__box">
                    <span class="choice__media"><span class="choice__sample" aria-hidden="true" style="{{ $css }} font-size: 1.7rem">{{ \Illuminate\Support\Str::limit($brief->business_name ?: 'Your Brand', 16, '') }}</span></span>
                    <span class="choice__text"><strong>{{ $label }}</strong><small>{{ $desc }}</small></span>
                </span>
                <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
            </label>
        @endforeach
    </div>
</fieldset>
