@extends('layouts.admin')
@section('title', 'Logo briefs')
@section('content')
@include('admin.partials.page-head', ['heading' => 'Logo briefs', 'sub' => 'Submissions from the logo maker. “Skipped” means the customer used Skip Brief and only shared the basics.'])

<ul class="nav admin-tabs mb-3">
    <li class="nav-item"><a @class(['nav-link', 'active' => ! request('status')]) href="{{ route('admin.briefs.index') }}">Finished</a></li>
    @foreach (\App\Http\Controllers\Admin\BriefController::STATUSES as $key => $label)
        <li class="nav-item"><a @class(['nav-link', 'active' => request('status') === $key]) href="{{ route('admin.briefs.index', ['status' => $key]) }}">{{ $label }} <span class="badge rounded-pill text-bg-light">{{ $counts[$key] ?? 0 }}</span></a></li>
    @endforeach
</ul>

<form class="admin-filters" method="get" role="search">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Business, name or email" aria-label="Search briefs">
    </div>
    <select name="review" class="form-select" data-autosubmit aria-label="Review status">
        <option value="">Review: all</option>
        @foreach (\App\Models\Brief::REVIEW_STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('review') === $k)>{{ $v }}</option>@endforeach
    </select>
    <button class="btn btn-outline-secondary">Filter</button>
</form>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Business</th><th>Contact</th><th>Package</th><th>Brief</th><th>Review</th><th>Updated</th></tr></thead>
            <tbody>
            @forelse ($briefs as $brief)
                <tr>
                    <td><a href="{{ route('admin.briefs.show', $brief->id) }}" class="fw-semibold">{{ $brief->business_name ?: 'Untitled' }}</a>@if ($brief->attachments_count)<span class="small text-secondary ms-1"><i class="bi bi-paperclip"></i>{{ $brief->attachments_count }}</span>@endif</td>
                    <td class="small">{{ $brief->name ?? '—' }}<div class="text-secondary">{{ $brief->email }}</div></td>
                    <td class="small">{{ $brief->package_slug ?? '—' }}</td>
                    <td>
                        @include('admin.partials.status', ['status' => $brief->status, 'label' => \App\Http\Controllers\Admin\BriefController::STATUSES[$brief->status] ?? $brief->status])
                        @if ($brief->status === 'draft')<div class="small text-secondary">Step {{ $brief->furthest_step }} / 9</div>@endif
                    </td>
                    <td>@include('admin.partials.status', ['status' => $brief->review_status, 'label' => \App\Models\Brief::REVIEW_STATUSES[$brief->review_status] ?? $brief->review_status])</td>
                    <td class="small text-secondary text-nowrap">{{ $brief->updated_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary p-5">No briefs here yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $briefs->links() }}</div>
@endsection
