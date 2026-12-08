@extends('layouts.admin')
@section('title', 'Customers')
@section('content')
@include('admin.partials.page-head', ['heading' => 'Customers', 'sub' => 'People who contacted you or finished a brief, grouped by email. Orders and payments are managed in the CRM.'])

<form class="admin-filters" method="get" role="search">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, business or email" aria-label="Search customers">
    </div>
    <button class="btn btn-outline-secondary">Search</button>
</form>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th>Customer</th><th>Business</th><th>Leads</th><th>Briefs</th><th>First contact</th><th>Last activity</th></tr></thead>
            <tbody>
            @forelse ($customers as $c)
                <tr>
                    <td><span class="fw-semibold">{{ $c->name }}</span><div class="small"><a href="mailto:{{ $c->email }}">{{ $c->email }}</a>@if ($c->phone) · {{ $c->phone }}@endif</div></td>
                    <td class="small">{{ $c->business ?? '—' }}</td>
                    <td>@if ($c->leads)<a href="{{ route('admin.leads.index', ['q' => $c->email]) }}">{{ $c->leads }}</a>@else 0 @endif</td>
                    <td>@if ($c->briefs)<a href="{{ route('admin.briefs.index', ['q' => $c->email]) }}">{{ $c->briefs }}</a>@else 0 @endif</td>
                    <td class="small text-secondary">{{ \Illuminate\Support\Carbon::parse($c->first_at)->format('j M Y') }}</td>
                    <td class="small text-secondary">{{ \Illuminate\Support\Carbon::parse($c->last_at)->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary p-5">No customers yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection
