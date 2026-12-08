@extends('layouts.admin')
@section('title', $title)
@section('content')
@component('admin.partials.page-head', ['heading' => $title, 'sub' => number_format($records->total()).' '.\Illuminate\Support\Str::plural('record', $records->total())])
    @slot('actions')
        <a href="{{ route("admin.$route.create") }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New {{ strtolower($singular) }}</a>
    @endslot
@endcomponent

<form class="admin-filters" method="get" role="search">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search…" aria-label="Search {{ strtolower($title) }}">
    </div>
    @foreach ($filters as $name => [$label, $options])
        <select name="{{ $name }}" class="form-select" data-autosubmit aria-label="{{ $label }}">
            <option value="">{{ $label }}: all</option>
            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
    @endforeach
    <button class="btn btn-outline-secondary">Filter</button>
    @if (request()->hasAny(array_merge(['q'], array_keys($filters))))
        <a href="{{ route("admin.$route.index") }}" class="btn btn-link">Reset</a>
    @endif
</form>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    @foreach ($columns as $label)<th scope="col">{{ $label }}</th>@endforeach
                    <th scope="col" class="text-end"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($records as $record)
                <tr>
                    @foreach ($columns as $key => $label)
                        <td>
                            @if ($loop->first && $key !== 'preview')
                                <a href="{{ route("admin.$route.edit", $record->getKey()) }}" class="fw-semibold">{!! $ctl->renderCell($record, $key) !!}</a>
                            @else
                                {!! $ctl->renderCell($record, $key) !!}
                            @endif
                        </td>
                    @endforeach
                    <td class="text-end text-nowrap">
                        <a href="{{ route("admin.$route.edit", $record->getKey()) }}" class="btn btn-sm btn-light" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="{{ route("admin.$route.destroy", $record->getKey()) }}" class="d-inline" data-confirm="Delete this {{ strtolower($singular) }}? This cannot be undone.">
                            @csrf @method('delete')
                            <button class="btn btn-sm btn-light text-danger" aria-label="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 }}" class="text-center text-secondary p-5">Nothing found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $records->links() }}</div>
@endsection
