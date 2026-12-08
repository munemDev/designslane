@php($selected = array_map('intval', old('inspiration_items', $brief->inspiration_items ?? [])))
<fieldset data-max="6">
    <legend class="form-label">Pick up to 6 examples you like</legend>
    <div class="choice-grid choice-grid--sm">
        @foreach ($portfolio as $item)
            <label class="choice">
                <input type="checkbox" name="inspiration_items[]" value="{{ $item->id }}" @checked(in_array($item->id, $selected))>
                <span class="choice__box"><span class="choice__media" style="aspect-ratio:1"><img src="{{ $item->thumbUrl() }}" alt="{{ $item->altText() }}" loading="lazy"></span></span>
                <span class="choice__check" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
            </label>
        @endforeach
    </div>
</fieldset>
<p class="form-note mt-2" data-max-count aria-live="polite"></p>

<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <span class="form-label d-block">Upload references <span class="text-muted fw-normal">(optional · JPG, PNG, WebP, GIF or PDF · max 5 MB each)</span></span>
        @php($remaining = \App\Services\BriefWizard::MAX_ATTACHMENTS - $brief->attachments()->count())
        @if ($remaining > 0)
            <label class="upload-drop" data-upload>
                <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                <span class="d-block fw-semibold mt-2">Drop files here or click to browse</span>
                <span class="form-note">Up to {{ $remaining }} more file{{ $remaining === 1 ? '' : 's' }}</span>
                <input type="file" name="uploads[]" multiple accept=".jpg,.jpeg,.png,.webp,.gif,.pdf" class="visually-hidden">
            </label>
        @endif
        @error('uploads')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        @error('uploads.*')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        <ul class="upload-list" data-upload-list></ul>
        @if ($brief->attachments()->exists())
            <ul class="upload-list">
                @foreach ($brief->attachments as $att)
                    <li><i class="bi bi-paperclip" aria-hidden="true"></i><span>{{ $att->original_name }}</span>
                        <button type="submit" class="btn btn-sm btn-ghost ms-auto" formaction="{{ route('brief.attachments.destroy', [$brief, $att]) }}" formmethod="POST" formnovalidate name="_method" value="DELETE" aria-label="Remove {{ $att->original_name }}"><i class="bi bi-trash"></i></button>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="col-lg-6">
        <label class="form-label" for="reference_urls">Reference websites <span class="text-muted fw-normal">(one per line)</span></label>
        <textarea class="form-control mb-3" id="reference_urls" name="reference_urls" rows="3" maxlength="2000" placeholder="https://">{{ old('reference_urls', $brief->reference_urls) }}</textarea>
        <label class="form-label" for="notes">Anything else our designers should know?</label>
        <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="3000">{{ old('notes', $brief->notes) }}</textarea>
    </div>
</div>
