<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label" for="name">Full name <span aria-hidden="true">*</span></label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $brief->name) }}" required maxlength="120" autocomplete="name" autofocus>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="email">Email address <span aria-hidden="true">*</span></label>
        <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $brief->email) }}" required maxlength="190" autocomplete="email">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="phone">Phone number <span class="text-muted fw-normal">(optional)</span></label>
        <input class="form-control @error('phone') is-invalid @enderror" type="tel" id="phone" name="phone" value="{{ old('phone', $brief->phone) }}" maxlength="40" autocomplete="tel">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="country">Country</label>
        <input class="form-control" id="country" name="country" value="{{ old('country', $brief->country) }}" maxlength="80" autocomplete="country-name">
    </div>
    <div class="col-12">
        <fieldset>
            <legend class="form-label">Preferred contact method</legend>
            <div class="chip-group">
                @foreach (\App\Services\BriefWizard::CONTACT_METHODS as $key => $label)
                    <label class="chip"><input type="radio" name="preferred_contact" value="{{ $key }}" @checked(old('preferred_contact', $brief->preferred_contact ?? 'email') === $key)><span>{{ $label }}</span></label>
                @endforeach
            </div>
        </fieldset>
    </div>
</div>
