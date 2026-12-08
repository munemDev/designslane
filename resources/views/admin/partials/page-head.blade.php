<div class="admin-page-head">
    <div>
        <h1 class="h3 mb-0">{{ $heading }}</h1>
        @isset($sub)<p class="text-secondary small mb-0 mt-1">{{ $sub }}</p>@endisset
    </div>
    <div class="d-flex gap-2 flex-wrap">{{ $actions ?? '' }}</div>
</div>
