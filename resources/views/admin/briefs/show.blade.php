@extends('layouts.admin')
@section('title', 'Brief: '.($brief->business_name ?: 'Untitled'))
@section('content')
@component('admin.partials.page-head', ['heading' => $brief->business_name ?: 'Untitled brief', 'sub' => (\App\Http\Controllers\Admin\BriefController::STATUSES[$brief->status] ?? $brief->status).' · '.($brief->submitted_at ?? $brief->skipped_at ?? $brief->updated_at)->format('j M Y, H:i')])
    @slot('actions')
        <a href="{{ route('admin.briefs.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Briefs</a>
        @if ($brief->email)<a href="mailto:{{ $brief->email }}?subject={{ rawurlencode('Your logo brief – '.$brief->business_name) }}" class="btn btn-primary"><i class="bi bi-reply"></i> Email customer</a>@endif
    @endslot
@endcomponent

@if ($brief->wasSkipped())
    <div class="alert alert-warning small"><i class="bi bi-skip-forward"></i> The customer chose <strong>Skip Brief</strong>. Only the answers below were provided — follow up for the rest.</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        @foreach ($summary as $step => $rows)
            @php $rows = array_filter($rows, fn ($v) => filled($v)); @endphp
            <div class="admin-card p-3 p-md-4 mb-3">
                <h2 class="h6 mb-3"><span class="text-secondary me-1">{{ $step }}.</span> {{ $steps[$step] ?? 'Step '.$step }}</h2>
                @if ($rows)
                    <dl class="admin-dl mb-0">
                        @foreach ($rows as $label => $value)<dt>{{ $label }}</dt><dd class="admin-prewrap">{{ $value }}</dd>@endforeach
                    </dl>
                @else
                    <p class="small text-secondary mb-0">Not answered.</p>
                @endif
            </div>
        @endforeach

        @if ($brief->attachments->isNotEmpty())
            <div class="admin-card mb-3">
                <div class="admin-card-head"><h2 class="h6 mb-0">Uploaded files</h2></div>
                <ul class="list-group list-group-flush">
                    @foreach ($brief->attachments as $a)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-file-earmark"></i> {{ $a->original_name }} <span class="small text-secondary">{{ number_format($a->size / 1024) }} KB</span></span>
                            <a class="btn btn-sm btn-light" href="{{ route('admin.briefs.attachment', [$brief->id, $a->id]) }}"><i class="bi bi-download"></i> Download</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="admin-card p-3 p-md-4">
            <h2 class="h6">Tracking</h2>
            <dl class="admin-dl small mb-0">
                <dt>Started</dt><dd>{{ $brief->created_at->format('j M Y, H:i') }}</dd>
                <dt>Page</dt><dd class="text-break">{{ $brief->source_url ?? '—' }}</dd>
                <dt>UTM</dt><dd>@forelse ((array) $brief->utm as $k => $v)<span class="badge text-bg-light me-1">{{ $k }}={{ $v }}</span>@empty — @endforelse</dd>
                <dt>IP</dt><dd>{{ $brief->ip ?? '—' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-4">
        <form method="post" action="{{ route('admin.briefs.update', $brief->id) }}" class="admin-card p-3 p-md-4">
            @csrf @method('patch')
            <label class="form-label" for="review_status">Review status</label>
            <select name="review_status" id="review_status" class="form-select mb-3">
                @foreach (\App\Models\Brief::REVIEW_STATUSES as $k => $v)<option value="{{ $k }}" @selected($brief->review_status === $k)>{{ $v }}</option>@endforeach
            </select>
            <label class="form-label" for="admin_notes">Internal notes</label>
            <textarea name="admin_notes" id="admin_notes" rows="6" class="form-control mb-3">{{ old('admin_notes', $brief->admin_notes) }}</textarea>
            <button class="btn btn-primary w-100">Save</button>
        </form>
        <form method="post" action="{{ route('admin.briefs.destroy', $brief->id) }}" class="mt-3 text-end" data-confirm="Delete this brief and its uploaded files permanently?">
            @csrf @method('delete')
            <button class="btn btn-link btn-sm text-danger"><i class="bi bi-trash"></i> Delete brief</button>
        </form>
    </div>
</div>
@endsection
