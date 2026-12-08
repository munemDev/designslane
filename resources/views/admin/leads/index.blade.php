@extends('layouts.admin')
@section('title', 'Leads')
@section('content')
@component('admin.partials.page-head', ['heading' => 'Leads', 'sub' => 'Contact, quote and AI Agent enquiries. Every submission is stored before any email is sent.'])
    @slot('actions')
        <a href="{{ route('admin.leads.export', request()->query()) }}" class="btn btn-light"><i class="bi bi-download"></i> Export CSV</a>
    @endslot
@endcomponent

<ul class="nav admin-tabs mb-3">
    <li class="nav-item"><a @class(['nav-link', 'active' => ! request('status')]) href="{{ route('admin.leads.index') }}">All</a></li>
    @foreach (\App\Models\Lead::STATUSES as $key => $label)
        <li class="nav-item"><a @class(['nav-link', 'active' => request('status') === $key]) href="{{ route('admin.leads.index', ['status' => $key]) }}">{{ $label }} <span class="badge rounded-pill text-bg-light">{{ $counts[$key] ?? 0 }}</span></a></li>
    @endforeach
</ul>

<form class="admin-filters" method="get" role="search">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, email, phone or message" aria-label="Search leads">
    </div>
    <select name="type" class="form-select" data-autosubmit aria-label="Type">
        <option value="">Type: all</option>
        @foreach (\App\Models\Lead::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach
    </select>
    <button class="btn btn-outline-secondary">Filter</button>
</form>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Name</th><th>Project</th><th>Type</th><th>Source</th><th>Status</th><th>Received</th></tr></thead>
            <tbody>
            @forelse ($leads as $lead)
                <tr>
                    <td><a href="{{ route('admin.leads.show', $lead) }}" class="fw-semibold">{{ $lead->name }}</a><div class="small text-secondary">{{ $lead->email }}</div></td>
                    <td class="small">{{ $lead->project_type ?? '—' }}@if ($lead->package_slug)<div class="text-secondary">Package: {{ $lead->package_slug }}</div>@endif</td>
                    <td class="small">{{ \App\Models\Lead::TYPES[$lead->type] ?? $lead->type }}</td>
                    <td class="small text-secondary text-truncate" style="max-width:220px">{{ $lead->utm['utm_source'] ?? (parse_url((string) $lead->source_url, PHP_URL_PATH) ?: '—') }}</td>
                    <td>@include('admin.partials.status', ['status' => $lead->status, 'label' => \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status])</td>
                    <td class="small text-secondary text-nowrap" title="{{ $lead->created_at }}">{{ $lead->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary p-5">No leads match.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $leads->links() }}</div>
@endsection
