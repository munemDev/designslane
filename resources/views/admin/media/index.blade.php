@extends('layouts.admin')
@section('title', 'Media library')
@section('content')
@include('admin.partials.page-head', ['heading' => 'Media library', 'sub' => 'Upload images, videos or PDFs, then copy the path into any image field.'])

<form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="admin-card p-3 p-md-4 mb-4">
    @csrf
    <div class="row g-3 align-items-end">
        <div class="col-md-6">
            <label class="form-label" for="files">Files <span class="small text-secondary">(jpg, png, webp, gif, svg, mp4, webm, pdf · max 20 MB each)</span></label>
            <input type="file" name="files[]" id="files" multiple required class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="alt">Alt text (optional)</label>
            <input type="text" name="alt" id="alt" class="form-control" maxlength="200">
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-upload"></i> Upload</button></div>
    </div>
</form>

<form class="admin-filters" method="get" role="search">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search file name or alt" aria-label="Search media">
    </div>
</form>

<div class="admin-media-grid">
    @forelse ($items as $m)
        <figure class="admin-media">
            <div class="admin-media-thumb">
                @if (str_starts_with($m->mime, 'image/'))
                    <img src="{{ $m->path }}" alt="{{ $m->alt }}" loading="lazy">
                @else
                    <i class="bi {{ str_starts_with($m->mime, 'video/') ? 'bi-film' : 'bi-file-earmark-pdf' }}" aria-hidden="true"></i>
                @endif
            </div>
            <figcaption>
                <div class="small text-truncate" title="{{ $m->original_name }}">{{ $m->original_name }}</div>
                <input type="text" class="form-control form-control-sm mt-1" value="{{ $m->path }}" readonly aria-label="File path" onclick="this.select()">
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <span class="small text-secondary">{{ number_format($m->size / 1024) }} KB</span>
                    <form method="post" action="{{ route('admin.media.destroy', $m) }}" data-confirm="Delete this file? Pages using it will show a broken image.">
                        @csrf @method('delete')
                        <button class="btn btn-sm btn-link text-danger p-0" aria-label="Delete {{ $m->original_name }}"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </figcaption>
        </figure>
    @empty
        <p class="text-secondary">No uploads yet.</p>
    @endforelse
</div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
