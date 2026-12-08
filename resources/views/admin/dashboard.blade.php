@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@include('admin.partials.page-head', ['heading' => 'Welcome back, '.explode(' ', auth()->user()->name)[0], 'sub' => now()->format('l, j F Y')])

<div class="row g-3 mb-4">
    @foreach ($cards as [$label, $count, $url, $icon])
        <div class="col-6 col-md-4 col-xl">
            <a href="{{ $url }}" class="admin-stat">
                <i class="bi {{ $icon }}" aria-hidden="true"></i>
                <span class="admin-stat-value">{{ number_format($count) }}</span>
                <span class="admin-stat-label">{{ $label }}</span>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="admin-card">
            <div class="admin-card-head"><h2 class="h6 mb-0">Latest leads</h2><a href="{{ route('admin.leads.index') }}" class="small">View all</a></div>
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <tbody>
                    @forelse ($leads as $lead)
                        <tr>
                            <td><a href="{{ route('admin.leads.show', $lead) }}" class="fw-semibold">{{ $lead->name }}</a><div class="small text-secondary">{{ $lead->email }}</div></td>
                            <td class="small">{{ $lead->project_type ?? \App\Models\Lead::TYPES[$lead->type] ?? $lead->type }}</td>
                            <td>@include('admin.partials.status', ['status' => $lead->status, 'label' => \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status])</td>
                            <td class="small text-secondary text-nowrap">{{ $lead->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-secondary small p-4">No leads yet. Form submissions appear here as soon as they arrive.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="admin-card">
            <div class="admin-card-head"><h2 class="h6 mb-0">Latest logo briefs</h2><a href="{{ route('admin.briefs.index') }}" class="small">View all</a></div>
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <tbody>
                    @forelse ($briefs as $brief)
                        <tr>
                            <td><a href="{{ route('admin.briefs.show', $brief->id) }}" class="fw-semibold">{{ $brief->business_name ?: 'Untitled' }}</a><div class="small text-secondary">{{ $brief->email }}</div></td>
                            <td>@include('admin.partials.status', ['status' => $brief->status, 'label' => \App\Http\Controllers\Admin\BriefController::STATUSES[$brief->status] ?? $brief->status])</td>
                            <td class="small text-secondary text-nowrap">{{ $brief->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-secondary small p-4">No finished briefs yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="admin-card mt-4">
            <div class="admin-card-head"><h2 class="h6 mb-0">Content</h2></div>
            <div class="d-flex flex-wrap gap-2 p-3">
                @foreach ($content as [$label, $count, $url])
                    <a href="{{ $url }}" class="btn btn-light btn-sm">{{ $label }} <span class="badge text-bg-secondary ms-1">{{ $count }}</span></a>
                @endforeach
                <a href="{{ route('admin.settings.edit') }}" class="btn btn-light btn-sm"><i class="bi bi-sliders"></i> Brand &amp; contact settings</a>
            </div>
        </div>
    </div>
</div>
@endsection
