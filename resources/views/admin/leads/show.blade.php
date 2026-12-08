@extends('layouts.admin')
@section('title', 'Lead: '.$lead->name)
@section('content')
@component('admin.partials.page-head', ['heading' => $lead->name, 'sub' => (\App\Models\Lead::TYPES[$lead->type] ?? $lead->type).' · received '.$lead->created_at->format('j M Y, H:i')])
    @slot('actions')
        <a href="{{ route('admin.leads.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Leads</a>
        <a href="mailto:{{ $lead->email }}" class="btn btn-primary"><i class="bi bi-reply"></i> Reply by email</a>
    @endslot
@endcomponent

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-3 p-md-4">
            <dl class="admin-dl">
                <dt>Email</dt><dd><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></dd>
                <dt>Phone</dt><dd>@if ($lead->phone)<a href="tel:{{ preg_replace('/[^\d+]/', '', $lead->phone) }}">{{ $lead->phone }}</a>@else — @endif</dd>
                <dt>Project</dt><dd>{{ $lead->project_type ?? '—' }}</dd>
                <dt>Budget</dt><dd>{{ $lead->budget ?? '—' }}</dd>
                <dt>Package</dt><dd>{{ $lead->package_slug ?? '—' }}</dd>
                <dt>NDA requested</dt><dd>{{ $lead->nda ? 'Yes' : 'No' }}</dd>
                <dt>Message</dt><dd class="admin-prewrap">{{ $lead->message ?: '—' }}</dd>
            </dl>
        </div>
        <div class="admin-card p-3 p-md-4 mt-4">
            <h2 class="h6">Tracking</h2>
            <dl class="admin-dl small mb-0">
                <dt>Page</dt><dd class="text-break">{{ $lead->source_url ?? '—' }}</dd>
                <dt>UTM</dt><dd>@forelse ((array) $lead->utm as $k => $v)<span class="badge text-bg-light me-1">{{ $k }}={{ $v }}</span>@empty — @endforelse</dd>
                <dt>IP</dt><dd>{{ $lead->ip ?? '—' }}</dd>
                <dt>Browser</dt><dd class="text-break text-secondary">{{ $lead->user_agent ?? '—' }}</dd>
            </dl>
        </div>
        @if ($history->isNotEmpty())
            <div class="admin-card mt-4">
                <div class="admin-card-head"><h2 class="h6 mb-0">Other enquiries from this email</h2></div>
                <ul class="list-group list-group-flush">
                    @foreach ($history as $h)
                        <li class="list-group-item d-flex justify-content-between"><a href="{{ route('admin.leads.show', $h) }}">{{ $h->project_type ?? \App\Models\Lead::TYPES[$h->type] ?? $h->type }}</a><span class="small text-secondary">{{ $h->created_at->format('j M Y') }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    <div class="col-lg-4">
        <form method="post" action="{{ route('admin.leads.update', $lead) }}" class="admin-card p-3 p-md-4">
            @csrf @method('patch')
            <label class="form-label" for="status">Status</label>
            <select name="status" id="status" class="form-select mb-3">
                @foreach (\App\Models\Lead::STATUSES as $k => $v)<option value="{{ $k }}" @selected($lead->status === $k)>{{ $v }}</option>@endforeach
            </select>
            <label class="form-label" for="admin_notes">Internal notes</label>
            <textarea name="admin_notes" id="admin_notes" rows="6" class="form-control mb-3">{{ old('admin_notes', $lead->admin_notes) }}</textarea>
            <button class="btn btn-primary w-100">Save</button>
        </form>
        <form method="post" action="{{ route('admin.leads.destroy', $lead) }}" class="mt-3 text-end" data-confirm="Delete this lead permanently?">
            @csrf @method('delete')
            <button class="btn btn-link btn-sm text-danger"><i class="bi bi-trash"></i> Delete lead</button>
        </form>
    </div>
</div>
@endsection
