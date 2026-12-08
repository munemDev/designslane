@php($selected = old('colors', $brief->colors ?? []))
<fieldset>
    <legend class="visually-hidden">Colour palettes</legend>
    <div class="choice-grid">
        @foreach (\App\Services\BriefWizard::PALETTES as $key => [$label, $swatches])
            <label class="choice">
                <input type="checkbox" name="colors[]" value="{{ $key }}" @checked(in_array($key, $selected))>
                <span class="choice__box">
                    @if ($swatches)
                        <span class="swatch-row" aria-hidden="true">@foreach ($swatches as $c)<span style="background: {{ $c }}"></span>@endforeach</span>
                    @else
                        <span class="swatch-row" aria-hidden="true" style="background: conic-gradient(from 90deg, #196bff, #ffb400, #e4572e, #08d9d6, #196bff)"></span>
                    @endif
                    <span class="choice__text"><strong>{{ $label }}</strong></span>
                </span>
                <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
            </label>
        @endforeach
    </div>
</fieldset>
<div class="row g-3 mt-3 align-items-end">
    <div class="col-md-8">
        <label class="form-label" for="custom_colors">Specific colours <span class="text-muted fw-normal">(optional)</span></label>
        <input class="form-control @error('custom_colors') is-invalid @enderror" id="custom_colors" name="custom_colors" value="{{ old('custom_colors', $brief->custom_colors) }}" maxlength="200" placeholder="e.g. navy, #FFB400, forest green">
        @error('custom_colors')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="color_picker">Add with picker</label>
        <input type="color" class="form-control form-control-color w-100" id="color_picker" value="#196bff" data-color-sync="#custom_colors" title="Pick a colour">
    </div>
</div>
