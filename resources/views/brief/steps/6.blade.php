@php($selected = old('personality', $brief->personality ?? []))
<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label" for="target_audience">Target customers</label>
        <textarea class="form-control" id="target_audience" name="target_audience" rows="3" maxlength="2000" placeholder="Who buys from you? e.g. young families in Austin">{{ old('target_audience', $brief->target_audience) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="brand_values">Brand values</label>
        <textarea class="form-control" id="brand_values" name="brand_values" rows="3" maxlength="2000" placeholder="What do you stand for? e.g. honesty, craftsmanship">{{ old('brand_values', $brief->brand_values) }}</textarea>
    </div>
    <div class="col-12">
        <fieldset data-max="5">
            <legend class="form-label">Brand personality <span class="text-muted fw-normal">(up to 5)</span></legend>
            <div class="chip-group">
                @foreach (\App\Services\BriefWizard::PERSONALITY as $p)
                    <label class="chip"><input type="checkbox" name="personality[]" value="{{ $p }}" @checked(in_array($p, $selected))><span>{{ $p }}</span></label>
                @endforeach
            </div>
        </fieldset>
        <p class="form-note mt-2" data-max-count aria-live="polite"></p>
    </div>
    <div class="col-12">
        <label class="form-label" for="competitors">Competitors or brands you admire</label>
        <textarea class="form-control" id="competitors" name="competitors" rows="2" maxlength="2000" placeholder="Names or websites">{{ old('competitors', $brief->competitors) }}</textarea>
    </div>
</div>
