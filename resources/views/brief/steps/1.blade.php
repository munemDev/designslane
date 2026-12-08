<div class="row g-4">
    <div class="col-12">
        <label class="form-label" for="business_name">Company name <span aria-hidden="true">*</span></label>
        <input class="form-control brief-field-lg @error('business_name') is-invalid @enderror" id="business_name" name="business_name" value="{{ old('business_name', $prefillName ?? $brief->business_name) }}" required maxlength="120" placeholder="Company name" autocomplete="organization" autofocus>
        @error('business_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="slogan">Slogan <span class="text-muted fw-normal">(optional)</span></label>
        <input class="form-control @error('slogan') is-invalid @enderror" id="slogan" name="slogan" value="{{ old('slogan', $brief->slogan) }}" maxlength="160" placeholder="e.g. Built to last">
        @error('slogan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="industry">Industry <span class="text-muted fw-normal">(optional)</span></label>
        <select class="form-select @error('industry') is-invalid @enderror" id="industry" name="industry">
            <option value="">Select industry</option>
            @foreach ($industries as $value => $label)
                <option value="{{ $value }}" @selected(old('industry', $brief->industry) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="keyword">Keyword <span class="text-muted fw-normal">(optional)</span></label>
        <input class="form-control @error('keyword') is-invalid @enderror" id="keyword" name="keyword" value="{{ old('keyword', $brief->keyword) }}" maxlength="120" placeholder="A word that describes your brand">
        <div class="form-note mt-1">e.g. “speed”, “nature”, “trust”.</div>
    </div>
    <div class="col-12">
        <label class="form-label" for="description">What does your business do? <span class="text-muted fw-normal">(optional)</span></label>
        <textarea class="form-control" id="description" name="description" maxlength="2000" rows="3" placeholder="A short description of your products or services">{{ old('description', $brief->description) }}</textarea>
    </div>
</div>
